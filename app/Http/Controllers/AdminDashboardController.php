<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Tool;
use App\Models\User;
use App\Models\Payment;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function index()
    {
        $stats = [
            'total_tools' => Tool::count(),
            'available_tools' => Tool::where('status', 'available')->count(),
            'total_rentals' => Rental::count(),
            'pending_rentals' => Rental::where('approval_status', 'pending')->count(),
            'active_rentals' => Rental::where('status', 'active')->count(),
            'late_rentals' => Rental::where('status', 'late')->count(),
            'total_users' => User::count(),
            'total_categories' => Category::count(),
        ];

        // Recent rentals (pending for approval)
        $recentRentals = Rental::with(['user', 'tool'])
            ->where('approval_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Recent payments
        $recentPayments = Payment::with(['rental.user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Tools with low stock
        $lowStockTools = Tool::where('stock_available', '<', 5)
            ->orderBy('stock_available', 'asc')
            ->take(10)
            ->get();

        // Chart data (rentals per month)
        $monthlyRentals = Rental::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month');

        return view('admin.dashboard', compact(
            'stats', 
            'recentRentals', 
            'recentPayments', 
            'lowStockTools',
            'monthlyRentals'
        ));
    }

    /**
     * Manajemen User
     */
    public function users()
    {
        $users = User::withCount(['rentals'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Detail User
     */
    public function userDetail(User $user)
    {
        $user->loadCount(['rentals']);
        $rentals = $user->rentals()->with('tool')->orderBy('created_at', 'desc')->paginate(10);
        $payments = Payment::whereHas('rental', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.show', compact('user', 'rentals', 'payments'));
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleUserStatus(User $user)
    {
        $user->update([
            'is_active' => !$user->is_active
        ]);

        return back()->with('success', 'Status user berhasil diubah');
    }

    /**
     * Laporan
     */
    public function reports()
    {
        return view('admin.reports.index');
    }

    /**
     * Laporan Peminjaman
     */
    public function rentalReport(Request $request)
    {
        $query = Rental::with(['user', 'tool']);

        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }

        $rentals = $query->orderBy('created_at', 'desc')->get();

        $summary = [
            'total' => $rentals->count(),
            'pending' => $rentals->where('approval_status', 'pending')->count(),
            'approved' => $rentals->where('approval_status', 'approved')->count(),
            'rejected' => $rentals->where('approval_status', 'rejected')->count(),
            'active' => $rentals->where('status', 'active')->count(),
            'returned' => $rentals->where('status', 'returned')->count(),
            'late' => $rentals->where('status', 'late')->count(),
            'total_income' => $rentals->sum('total_cost'),
            'total_fine' => $rentals->sum('fine'),
        ];

        return view('admin.reports.rentals', compact('rentals', 'summary'));
    }

    /**
     * Laporan Alat
     */
    public function toolReport(Request $request)
    {
        $tools = Tool::with(['category', 'rentals'])
            ->withCount(['rentals'])
            ->orderBy('name')
            ->get();

        $categories = Category::withCount(['tools'])->get();

        return view('admin.reports.tools', compact('tools', 'categories'));
    }

    /**
     * Laporan Keuangan
     */
    public function financialReport(Request $request)
    {
        $query = Payment::with(['rental.user', 'rental.tool']);

        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $payments = $query->orderBy('created_at', 'desc')->get();

        $summary = [
            'total_amount' => $payments->sum('amount'),
            'total_payments' => $payments->count(),
            'pending_payments' => $payments->where('status', 'pending')->count(),
            'completed_payments' => $payments->where('status', 'completed')->count(),
            'failed_payments' => $payments->where('status', 'failed')->count(),
        ];

        // Monthly income
        $monthlyIncome = Payment::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereYear('created_at', date('Y'))
            ->where('status', 'completed')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month');

        return view('admin.reports.financial', compact('payments', 'summary', 'monthlyIncome'));
    }
}