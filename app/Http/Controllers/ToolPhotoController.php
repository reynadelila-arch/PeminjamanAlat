<?php

namespace App\Http\Controllers;

use App\Models\ToolPhoto;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ToolPhotoController extends Controller
{
    /**
     * =========================
     * INDEX - MENAMPILKAN SEMUA FOTO
     * =========================
     */
    public function index()
    {
        // Ambil semua rental yang sudah approved
        $rentals = Rental::with(['tool', 'user', 'toolPhotos'])
            ->where('approval_status', 'approved')
            ->latest()
            ->get();

        // Ambil semua foto untuk ditampilkan di carousel
        $allPhotos = ToolPhoto::with(['rental', 'rental.tool', 'rental.user'])
            ->latest()
            ->get();

        return view('tool_photo.index', compact('rentals', 'allPhotos'));
    }

    /**
     * =========================
     * CREATE - LANGSUNG UNTUK RENTAL TERTENTU
     * =========================
     */
    public function create(Request $request)
    {
        // Ambil rental_id dari parameter
        $rental_id = $request->get('rental_id');
        
        if (!$rental_id) {
            return redirect()
                ->route('rentals.index')
                ->with('error', 'Pilih peminjaman terlebih dahulu');
        }

        // Cari rental berdasarkan ID
        $rental = Rental::with('tool', 'user')
            ->where('id', $rental_id)
            ->first();

        // Cek akses
        if (!$rental) {
            return redirect()
                ->route('rentals.index')
                ->with('error', 'Peminjaman tidak ditemukan');
        }

        if (Auth::user()->role !== 'admin' && $rental->user_id !== Auth::id()) {
            return redirect()
                ->route('rentals.index')
                ->with('error', 'Anda tidak memiliki akses ke peminjaman ini');
        }

        // Tentukan tipe foto berdasarkan status
        $beforePhotos = $rental->toolPhotos()->where('type', 'before')->count();
        $afterPhotos = $rental->toolPhotos()->where('type', 'after')->count();
        
        // Default type: jika belum ada foto before, maka upload before
        // Jika sudah ada before tapi belum ada after, maka upload after
        $defaultType = 'before';
        if ($beforePhotos > 0 && $afterPhotos === 0) {
            $defaultType = 'after';
        }

        $type = $request->get('type', $defaultType);

        return view('tool_photo.create', compact('rental', 'type'));
    }

    /**
     * =========================
     * STORE - SIMPAN BANYAK FOTO
     * =========================
     */
    public function store(Request $request)
    {
        $request->validate([
            'rental_id'   => 'required|exists:rentals,id',
            'type'        => 'required|in:before,after',
            'photo'       => 'required|array',
            'photo.*'     => 'image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        $rental = Rental::findOrFail($request->rental_id);

        // Cek akses
        if (Auth::user()->role !== 'admin' && $rental->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        // Proses upload semua foto
        foreach ($request->file('photo') as $file) {
            $path = $file->store('tool_photos', 'public');

            ToolPhoto::create([
                'rental_id'   => $rental->id,
                'type'        => $request->type,
                'photo'       => $path,
                'description' => $request->description,
            ]);
        }

        // Update status rental jika upload foto sesudah
        if ($request->type === 'after') {
            if (Auth::user()->role !== 'admin') {
                $rental->update([
                    'status'      => 'waiting_return_approval',
                    'return_date' => now(),
                ]);
            }
        }

        return redirect()
            ->route('tool_photo.index')
            ->with('success', count($request->file('photo')) . ' foto berhasil disimpan.');
    }

    /**
     * =========================
     * SHOW - DETAIL FOTO UNTUK RENTAL
     * =========================
     */
    public function show($rentalId)
    {
        $rental = Rental::with(['tool', 'user', 'toolPhotos'])
            ->findOrFail($rentalId);

        // Cek akses
        if (Auth::user()->role !== 'admin' && $rental->user_id !== Auth::id()) {
            return redirect()
                ->route('rentals.index')
                ->with('error', 'Anda tidak memiliki akses.');
        }

        // Pisahkan foto sebelum dan sesudah
        $beforePhotos = $rental->toolPhotos()->where('type', 'before')->get();
        $afterPhotos = $rental->toolPhotos()->where('type', 'after')->get();

        return view('tool_photo.show', compact('rental', 'beforePhotos', 'afterPhotos'));
    }

    /**
     * =========================
     * DESTROY - HAPUS SATU FOTO
     * =========================
     */
    public function destroy(ToolPhoto $toolPhoto)
    {
        // Cek akses
        if (Auth::user()->role !== 'admin' && $toolPhoto->rental->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        Storage::disk('public')->delete($toolPhoto->photo);
        $toolPhoto->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    /**
     * =========================
     * DESTROY PER RENTAL
     * =========================
     */
    public function destroyByRental(Rental $rental)
    {
        // Cek akses
        if (Auth::user()->role !== 'admin' && $rental->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        foreach ($rental->toolPhotos as $photo) {
            Storage::disk('public')->delete($photo->photo);
            $photo->delete();
        }

        return back()->with('success', 'Semua foto berhasil dihapus.');
    }
}