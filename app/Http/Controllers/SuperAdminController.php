<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rental;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuperAdminController extends Controller
{
    private function authorizeSuperAdmin()
    {
        if (!Auth::user() || !Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak');
        }
    }

    // ============================================================
    // DASHBOARD
    // ============================================================
    public function dashboard()
    {
        $this->authorizeSuperAdmin();

        // Stats users
        $totalUsers       = User::where('role', 'user')->count();
        $totalAdmins      = User::where('role', 'admin')->count();
        $totalSuperAdmins = User::where('role', 'super_admin')->count();

        // Stats tools
        $totalTools     = Tool::count();
        $availableTools = Tool::where('status', 'available')->count();
        $totalCategories = Category::count();

        // Stats rentals
        $totalRentals     = Rental::count();
        $pendingRentals   = Rental::where('approval_status', 'pending')->count();
        $activeRentals    = Rental::where('status', 'active')->count();
        $lateRentals      = Rental::where('status', 'late')->count();
        $completedRentals = Rental::where('status', 'returned')->count();
        $waitingReturn    = Rental::where('status', 'waiting_return_approval')->count();

        // Utilization rate
        $utilizationRate = $totalTools > 0
            ? round((($totalTools - $availableTools) / $totalTools) * 100)
            : 0;

        // Chart 6 bulan terakhir
        $months         = [];
        $monthlyRentals = [];
        for ($i = 5; $i >= 0; $i--) {
            $date             = Carbon::now()->subMonths($i);
            $months[]         = $date->format('M Y');
            $monthlyRentals[] = Rental::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        // Recent peminjaman (lengkap dengan relasi)
        $recentRentals = Rental::with(['user', 'tool', 'tool.category'])
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        // Pending approval list (untuk tabel aksi langsung)
        $pendingApprovals = Rental::with(['user', 'tool'])
            ->where('approval_status', 'pending')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Waiting return list (untuk konfirmasi langsung)
        $waitingReturnList = Rental::with(['user', 'tool'])
            ->where('status', 'waiting_return_approval')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // User terbaru
        $recentUsers = User::orderByDesc('created_at')->take(6)->get();

        return view('superadmin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'totalSuperAdmins',
            'totalTools', 'availableTools', 'totalCategories',
            'totalRentals', 'pendingRentals', 'activeRentals',
            'lateRentals', 'completedRentals', 'waitingReturn',
            'utilizationRate', 'months', 'monthlyRentals',
            'recentRentals', 'pendingApprovals', 'waitingReturnList',
            'recentUsers'
        ));
    }

    // ============================================================
    // USERS
    // ============================================================
    public function users(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = User::where('role', 'user')->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users      = $query->paginate(15)->withQueryString();
        $totalUsers = User::where('role', 'user')->count();

        return view('superadmin.users', compact('users', 'totalUsers'));
    }

    // ============================================================
    // ADMINS
    // ============================================================
    public function admins(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = User::whereIn('role', ['admin', 'super_admin'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $admins     = $query->paginate(15)->withQueryString();
        $totalUsers = User::where('role', 'user')->count();

        return view('superadmin.admins', compact('admins', 'totalUsers'));
    }

    // ============================================================
    // ITEMS (TOOLS)
    // ============================================================
    public function items(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = Tool::with(['user', 'category'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $items      = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $totalItems = Tool::count();
        $totalStock = Tool::sum('stock_available');
        $totalAdmins = Tool::distinct('user_id')->count('user_id');
        $avgStock   = round(Tool::avg('stock_available') ?? 0, 1);

        return view('superadmin.items', compact(
            'items', 'categories',
            'totalItems', 'totalStock', 'totalAdmins', 'avgStock'
        ));
    }

    public function destroyItem($id)
    {
        $this->authorizeSuperAdmin();

        $item = Tool::findOrFail($id);

        // Cek apakah masih ada peminjaman aktif
        $activeRental = Rental::where('tool_id', $id)
            ->whereIn('status', ['active', 'waiting_return_approval'])
            ->exists();

        if ($activeRental) {
            return back()->with('error', "Alat '{$item->name}' masih dalam peminjaman aktif, tidak bisa dihapus");
        }

        if ($item->photo && Storage::exists('public/' . $item->photo)) {
            Storage::delete('public/' . $item->photo);
        }

        $itemName  = $item->name;
        $ownerName = $item->user->name ?? 'Unknown';
        $item->delete();

        return back()->with('success', "Alat '{$itemName}' milik {$ownerName} berhasil dihapus");
    }

    // ============================================================
    // RENTALS
    // ============================================================
    public function rentals(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = Rental::with(['user', 'tool', 'tool.category'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            })->orWhereHas('tool', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $rentals = $query->paginate(15)->withQueryString();

        // Stats untuk halaman rentals
        $totalRentals     = Rental::count();
        $pendingRentals   = Rental::where('approval_status', 'pending')->count();
        $activeRentals    = Rental::where('status', 'active')->count();
        $lateRentals      = Rental::where('status', 'late')->count();
        $completedRentals = Rental::where('status', 'returned')->count();
        $waitingReturn    = Rental::where('status', 'waiting_return_approval')->count();

        return view('superadmin.rentals', compact(
            'rentals',
            'totalRentals', 'pendingRentals', 'activeRentals',
            'lateRentals', 'completedRentals', 'waitingReturn'
        ));
    }

    // ============================================================
    // APPROVE / REJECT / COMPLETE RETURN RENTAL
    // ============================================================
    public function approveRental($id)
    {
        $this->authorizeSuperAdmin();

        $rental = Rental::with('tool')->findOrFail($id);

        if ($rental->approval_status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya');
        }

        DB::beginTransaction();
        try {
            if ($rental->tool->stock_available < $rental->quantity) {
                throw new \Exception("Stok {$rental->tool->name} tidak mencukupi");
            }

            $rental->tool->decrement('stock_available', $rental->quantity);
            $rental->update(['approval_status' => 'approved']);

            DB::commit();
            return back()->with('success', 'Peminjaman berhasil disetujui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectRental($id)
    {
        $this->authorizeSuperAdmin();

        $rental = Rental::findOrFail($id);

        if ($rental->approval_status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya');
        }

        $rental->update([
            'approval_status' => 'rejected',
            'status'          => 'canceled',
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak');
    }

    public function completeReturn($id)
    {
        $this->authorizeSuperAdmin();

        $rental = Rental::with('tool')->findOrFail($id);

        if ($rental->status !== 'waiting_return_approval') {
            return back()->with('error', 'Status pengembalian tidak valid');
        }

        DB::beginTransaction();
        try {
            $fine       = 0;
            $endDate    = Carbon::parse($rental->end_date);
            $returnDate = Carbon::parse($rental->return_date ?? now());

            if ($returnDate->gt($endDate)) {
                $lateDays = $endDate->diffInDays($returnDate);
                $fine     = $lateDays * ($rental->tool->fine_per_day ?? 0) * $rental->quantity;
            }

            $rental->tool->increment('stock_available', $rental->quantity);
            $rental->update([
                'status' => 'returned',
                'fine'   => $fine,
            ]);

            DB::commit();

            $msg = 'Pengembalian berhasil dikonfirmasi';
            if ($fine > 0) {
                $msg .= ', denda: Rp ' . number_format($fine, 0, ',', '.');
            }

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // ============================================================
    // USER MANAGEMENT
    // ============================================================
    public function makeAdmin($id)
    {
        $this->authorizeSuperAdmin();

        $user = User::findOrFail($id);

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Super Admin tidak bisa diubah rolenya');
        }

        $user->update(['role' => 'admin']);
        return back()->with('success', "{$user->name} berhasil dijadikan Admin");
    }

    public function makeUser($id)
    {
        $this->authorizeSuperAdmin();

        $user = User::findOrFail($id);

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Super Admin tidak dapat diturunkan');
        }

        $user->update(['role' => 'user']);
        return back()->with('success', "{$user->name} berhasil diturunkan menjadi User");
    }

    public function deleteUser($id)
    {
        $this->authorizeSuperAdmin();

        $user = User::findOrFail($id);

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Super Admin tidak bisa dihapus');
        }

        // Cek apakah punya peminjaman aktif
        $hasActiveRental = Rental::where('user_id', $id)
            ->whereIn('status', ['active', 'waiting_return_approval'])
            ->exists();

        if ($hasActiveRental) {
            return back()->with('error', "User '{$user->name}' masih memiliki peminjaman aktif");
        }

        $userName = $user->name;
        $user->delete();

        return back()->with('success', "User '{$userName}' berhasil dihapus");
    }

    // ============================================================
    // CATEGORIES
    // ============================================================
    public function categories(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = Category::withCount('tools')->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories    = $query->paginate(15)->withQueryString();
        $totalCategories = Category::count();

        return view('superadmin.categories', compact('categories', 'totalCategories'));
    }
}