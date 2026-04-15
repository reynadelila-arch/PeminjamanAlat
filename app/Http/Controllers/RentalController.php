<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Rental;
use App\Models\Tool;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RentalController extends Controller
{
    // =====================================================================
    // INDEX — Daftar semua peminjaman (admin lihat semua, user lihat milik sendiri)
    // =====================================================================
    public function index(Request $request)
    {
        $query = Auth::user()->isAdmin()
            ? Rental::with(['tool', 'tool.category', 'user'])->orderByDesc('created_at')
            : Rental::with(['tool', 'tool.category'])->where('user_id', Auth::id())->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('rentals.index', ['rentals' => $query->get()]);
    }

    // =====================================================================
    // CREATE — Form peminjaman manual (tanpa keranjang)
    // =====================================================================
    public function create()
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->hasCompleteProfile()) {
            return redirect()->route('profile.edit')
                ->with('incomplete_profile',
                    'Lengkapi data diri Anda terlebih dahulu (KTP/Kartu Pelajar & Foto Diri) sebelum membuat peminjaman.');
        }

        $tools = Tool::where('status', 'available')
            ->where('stock_available', '>', 0)
            ->orderBy('name')
            ->get();

        return view('rentals.create', compact('tools'));
    }

    // =====================================================================
    // STORE — Simpan peminjaman baru
    //         Bisa dari form manual (rentals.create) MAUPUN dari checkout keranjang
    // =====================================================================
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->hasCompleteProfile()) {
            return redirect()->route('profile.edit')
                ->with('incomplete_profile', 'Lengkapi data diri Anda terlebih dahulu.');
        }

        $request->validate([
            'tools'            => 'required|array|min:1',
            'tools.*.tool_id'  => 'required|exists:tools,id',
            'tools.*.quantity' => 'required|integer|min:1',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'reason'           => 'required|string|max:1000',
            'voucher_code'     => 'nullable|string|max:100',
        ]);

        // Validasi & cek voucher
        $rentType = 'sewa';
        $voucher  = null;

        if ($request->filled('voucher_code')) {
            $voucher = Voucher::findByCode($request->voucher_code);

            if (!$voucher || !$voucher->isValid()) {
                return back()->withInput()
                    ->with('voucher_error', 'Kode voucher tidak valid atau sudah tidak bisa digunakan.');
            }

            $rentType = 'gratis';
        }

        DB::beginTransaction();

        try {
            $start = Carbon::parse($request->start_date);
            $end   = Carbon::parse($request->end_date);

            if ($start->lt(Carbon::today())) {
                throw new \Exception('Tanggal mulai tidak boleh sebelum hari ini.');
            }

            $days = $start->diffInDays($end) + 1;

            foreach ($request->tools as $item) {
                $tool = Tool::findOrFail($item['tool_id']);

                if ($tool->stock_available < $item['quantity']) {
                    throw new \Exception("Stok {$tool->name} tidak mencukupi. Tersedia: {$tool->stock_available} unit.");
                }

                Rental::create([
                    'user_id'         => Auth::id(),
                    'tool_id'         => $tool->id,
                    'quantity'        => $item['quantity'],
                    'rent_type'       => $rentType,
                    'start_date'      => $start->toDateString(),
                    'end_date'        => $end->toDateString(),
                    'return_date'     => null,
                    'reason'          => $request->reason,
                    'approval_status' => 'pending',
                    'status'          => 'active',
                    'total_cost'      => $rentType === 'sewa'
                        ? $tool->rental_price * $item['quantity'] * $days
                        : 0,
                    'fine'            => 0,
                    'identity_file'   => $user->identity_file,
                    'self_photo'      => $user->self_photo,
                ]);
            }

            // Tandai voucher sudah dipakai
            if ($voucher) {
                $voucher->markAsUsed();
            }

            // ✅ Kosongkan keranjang setelah checkout berhasil
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            $toolCount = count($request->tools);
            $suffix    = $rentType === 'gratis' ? ' (Voucher Gratis ✅)' : '';

            return redirect()->route('rentals.index')
                ->with('success', "{$toolCount} peminjaman berhasil diajukan, menunggu persetujuan admin{$suffix}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // =====================================================================
    // SHOW — Detail satu peminjaman
    // =====================================================================
    public function show(Rental $rental)
    {
        if (!Auth::user()->isAdmin() && $rental->user_id !== Auth::id()) {
            abort(403);
        }

        $rental->load(['tool', 'tool.category', 'user', 'payments']);

        return view('rentals.show', compact('rental'));
    }

    // =====================================================================
    // CANCEL — User membatalkan peminjaman yang masih pending
    // =====================================================================
    public function cancel(Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        if ($rental->approval_status !== 'pending') {
            return back()->with('error', 'Peminjaman yang sudah disetujui tidak bisa dibatalkan.');
        }

        $rental->delete();

        return back()->with('success', 'Peminjaman berhasil dibatalkan.');
    }

    public function destroy(Rental $rental)
    {
        return $this->cancel($rental);
    }

    // =====================================================================
    // REQUEST RETURN — User mengajukan pengembalian
    // =====================================================================
    public function requestReturn(Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        if ($rental->approval_status !== 'approved' || $rental->status !== 'active') {
            return back()->with('error', 'Belum bisa mengajukan pengembalian. Status harus aktif dan sudah disetujui.');
        }

        $rental->update([
            'status'      => 'waiting_return_approval',
            'return_date' => Carbon::now(),
        ]);

        return back()->with('success', 'Pengembalian berhasil diajukan. Menunggu konfirmasi admin.');
    }

    // =====================================================================
    // APPROVE — Admin menyetujui peminjaman
    // =====================================================================
    public function approve(Rental $rental)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($rental->approval_status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        DB::beginTransaction();

        try {
            $tool = $rental->tool;

            if ($tool->stock_available < $rental->quantity) {
                throw new \Exception("Stok {$tool->name} tidak mencukupi.");
            }

            $tool->decrement('stock_available', $rental->quantity);

            // Jika stok habis, ubah status alat
            if ($tool->fresh()->stock_available <= 0) {
                $tool->update(['status' => 'borrowed']);
            }

            $rental->update([
                'approval_status' => 'approved',
                'approved_by'     => Auth::id(),
            ]);

            DB::commit();

            return back()->with('success', 'Peminjaman berhasil disetujui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // =====================================================================
    // REJECT — Admin menolak peminjaman
    // =====================================================================
    public function reject(Rental $rental)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($rental->approval_status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        $rental->update([
            'approval_status' => 'rejected',
            'status'          => 'canceled',
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    // =====================================================================
    // COMPLETE RETURN — Admin mengkonfirmasi pengembalian alat
    // =====================================================================
    public function completeReturn(Rental $rental)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($rental->status !== 'waiting_return_approval') {
            return back()->with('error', 'Status pengembalian tidak valid.');
        }

        DB::beginTransaction();

        try {
            $fine       = 0;
            $endDate    = Carbon::parse($rental->end_date);
            $returnDate = Carbon::parse($rental->return_date);

            // Hitung denda jika terlambat
            if ($returnDate->gt($endDate)) {
                $lateDays = $endDate->diffInDays($returnDate);
                $fine     = $lateDays * ($rental->tool->fine_per_day ?? 0) * $rental->quantity;
            }

            // Kembalikan stok
            $tool = $rental->tool;
            $tool->increment('stock_available', $rental->quantity);

            // Jika stok ada lagi, set status available
            if ($tool->fresh()->stock_available > 0 && $tool->status === 'borrowed') {
                $tool->update(['status' => 'available']);
            }

            $rental->update([
                'status' => 'returned',
                'fine'   => $fine,
            ]);

            DB::commit();

            $msg = 'Pengembalian berhasil dikonfirmasi.';
            if ($fine > 0) {
                $msg .= ' Denda: Rp ' . number_format($fine, 0, ',', '.');
            }

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // =====================================================================
    // RETURN (form) — Tampilkan form konfirmasi pengembalian (opsional jika dipakai)
    // =====================================================================
    public function return(Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        return view('rentals.return', compact('rental'));
    }

    // =====================================================================
    // PROCESS RETURN — Proses form pengembalian dengan foto (opsional jika dipakai)
    // =====================================================================
    public function processReturn(Request $request, Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'return_photo'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'condition_note' => 'nullable|string|max:500',
        ]);

        // Upload foto pengembalian
        $photoPath = $request->file('return_photo')->store('return_photos', 'public');

        // Simpan sebagai ToolPhoto tipe 'after'
        \App\Models\ToolPhoto::create([
            'rental_id'   => $rental->id,
            'type'        => 'after',
            'photo'       => $photoPath,
            'description' => $request->condition_note,
        ]);

        // Update status rental ke waiting_return_approval
        $rental->update([
            'status'      => 'waiting_return_approval',
            'return_date' => Carbon::now(),
        ]);

        return redirect()->route('rentals.show', $rental)
            ->with('success', 'Pengembalian berhasil diajukan. Menunggu konfirmasi admin.');
    }

    // =====================================================================
    // BY STATUS — Filter peminjaman berdasarkan status (helper route opsional)
    // =====================================================================
    public function byStatus(string $status)
    {
        $rentals = Rental::with(['tool', 'tool.category'])
            ->where('user_id', Auth::id())
            ->where('status', $status)
            ->orderByDesc('created_at')
            ->get();

        return view('rentals.index', compact('rentals'));
    }

    // =====================================================================
    // HISTORY — Riwayat peminjaman yang sudah selesai / ditolak
    // =====================================================================
    public function history()
    {
        $rentals = Rental::with(['tool', 'tool.category'])
            ->where('user_id', Auth::id())
            ->whereIn('status', ['returned', 'canceled'])
            ->orWhere(function ($q) {
                $q->where('user_id', Auth::id())
                  ->where('approval_status', 'rejected');
            })
            ->orderByDesc('created_at')
            ->get();

        return view('rentals.index', compact('rentals'));
    }

    // =====================================================================
    // ACTIVE — Peminjaman yang sedang aktif
    // =====================================================================
    public function active()
    {
        $rentals = Rental::with(['tool', 'tool.category'])
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->get();

        return view('rentals.index', compact('rentals'));
    }

    // =====================================================================
    // RETURN DETAIL — Tampilkan detail pengembalian (admin)
    // =====================================================================
    public function returnDetail(Rental $rental)
    {
        if (!Auth::user()->isAdmin() && $rental->user_id !== Auth::id()) {
            abort(403);
        }

        $rental->load(['tool', 'user', 'toolPhotos']);

        return view('rentals.return-detail', compact('rental'));
    }
}