<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Tool;
use App\Models\User;
use App\Models\Category;
use App\Models\ToolPhoto;
use App\Models\AdminRequest; // TAMBAHKAN INI
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $this->superAdminDashboard();
        }

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    public function superAdminDashboard()
    {
        // ========== STATISTIK UTAMA ==========
        // User statistics dengan breakdown role
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalSuperAdmins = User::where('role', 'superadmin')->count();
        
        // Tool statistics
        $totalTools = Tool::count();
        $availableTools = Tool::where('stock_available', '>', 0)->count();
        
        // Category statistics
        $totalCategories = Category::count();
        $categoriesWithTools = Category::has('tools')->count();

        // Rental statistics
        $totalRentals = Rental::count();
        $pendingRentals = Rental::where('approval_status', 'pending')->count();
        $activeRentals = Rental::where('status', 'active')->count();
        $lateRentals = Rental::where('status', 'late')->count();
        $completedRentals = Rental::where('status', 'returned')->count();
        $waitingReturn = Rental::where('status', 'waiting_return_approval')->count();

        // ========== SYSTEM HEALTH METRICS ==========
        // Utilization rate
        $borrowedTools = $totalTools - $availableTools;
        $utilizationRate = $totalTools > 0 ? round(($borrowedTools / $totalTools) * 100, 1) : 0;

        // Active users in last 30 days
        $activeUsersLast30Days = Rental::where('created_at', '>=', Carbon::now()->subDays(30))
            ->distinct('user_id')
            ->count('user_id');

        // On-time return rate
        $completedCount = Rental::where('status', 'returned')->count();
        $lateCompletedCount = Rental::where('status', 'returned')
            ->whereRaw('end_date < return_date')
            ->count();
        $onTimeReturnRate = $completedCount > 0 
            ? round((($completedCount - $lateCompletedCount) / $completedCount) * 100, 1) 
            : 100;

        // Average rental duration
        $avgDuration = Rental::where('status', 'returned')
            ->select(DB::raw('AVG(DATEDIFF(return_date, start_date)) as avg_duration'))
            ->first();
        $avgRentalDuration = $avgDuration ? round($avgDuration->avg_duration, 1) : 0;

        // ========== TOP LISTS ==========
        // Top 3 most active users
        $topUsers = User::withCount('rentals')
            ->orderBy('rentals_count', 'desc')
            ->limit(3)
            ->get();

        // Top 3 most borrowed tools
        $topTools = Tool::withCount('rentals')
            ->orderBy('rentals_count', 'desc')
            ->limit(3)
            ->get();

        // Top categories by tool count
        $topCategories = Category::withCount('tools')
            ->orderBy('tools_count', 'desc')
            ->limit(3)
            ->get();

        // Most borrowed tool overall
        $mostBorrowedTool = Tool::withCount('rentals')
            ->orderBy('rentals_count', 'desc')
            ->first();

        // ========== PENDING REQUESTS ==========
        // Pending approvals
        $pendingApprovals = Rental::with(['user', 'tool'])
            ->where('approval_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Return approvals
        $returnApprovals = Rental::with(['user', 'tool'])
            ->where('status', 'waiting_return_approval')
            ->where('approval_status', 'approved')
            ->orderBy('return_date', 'desc')
            ->limit(10)
            ->get();

        // Recent late rentals
        $recentLateRentals = Rental::with(['user', 'tool'])
            ->where('status', 'late')
            ->orderBy('end_date', 'desc')
            ->limit(5)
            ->get();

        // ========== RECENT ACTIVITIES ==========
        // Recent rentals
        $recentRentals = Rental::with(['user', 'tool'])
            ->latest()
            ->limit(10)
            ->get();

        // Recent users
        $recentUsers = User::latest()
            ->limit(5)
            ->get();

        // ========== CHART DATA ==========
        // Monthly rentals for last 6 months
        $monthlyRentals = [];
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $count = Rental::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $monthlyRentals[] = $count;
            $months[] = $date->format('M Y');
        }

        // ========== SYSTEM INFO ==========
        // Database size (approximate)
        $databaseSize = $this->getDatabaseSize();

        return view('superadmin.dashboard', compact(
            // User stats
            'totalUsers', 'totalAdmins', 'totalSuperAdmins',
            
            // Tool stats
            'totalTools', 'availableTools',
            
            // Category stats
            'totalCategories', 'categoriesWithTools',
            
            // Rental stats
            'totalRentals', 'pendingRentals', 'activeRentals', 
            'lateRentals', 'completedRentals', 'waitingReturn',
            
            // System health
            'utilizationRate', 'activeUsersLast30Days', 'onTimeReturnRate',
            'avgRentalDuration', 'mostBorrowedTool',
            
            // Top lists
            'topUsers', 'topTools', 'topCategories',
            
            // Pending requests
            'pendingApprovals', 'returnApprovals', 'recentLateRentals',
            
            // Recent activities
            'recentRentals', 'recentUsers',
            
            // Chart data
            'monthlyRentals', 'months',
            
            // System info
            'databaseSize'
        ));
    }

    public function adminDashboard()
    {
        // STATISTIK UTAMA SISTEM
        $totalUsers      = User::where('role', 'user')->count();
        $totalTools      = Tool::count();
        $totalCategories = Category::count();
        $totalRentals    = Rental::count();

        // Statistik foto alat
        $allPhotos         = ToolPhoto::count();
        $beforePhotos      = ToolPhoto::where('type', 'before')->count();
        $afterPhotos       = ToolPhoto::where('type', 'after')->count();
        $rentalsWithPhotos = Rental::has('toolPhotos')->count();

        // STATISTIK PEMINJAMAN
        $pendingRentals   = Rental::where('approval_status', 'pending')->count();
        $activeRentals    = Rental::where('status', 'active')->count();
        $overdueRentals   = Rental::where('status', 'late')->count();
        $completedRentals = Rental::where('status', 'returned')->count();
        $waitingReturn    = Rental::where('status', 'waiting_return_approval')->count();

        // Peminjaman aktif hari ini
        $activeRentalsToday = Rental::whereDate('start_date', '<=', Carbon::today())
            ->whereDate('end_date', '>=', Carbon::today())
            ->where('approval_status', 'approved')
            ->whereNotIn('status', ['returned'])
            ->count();

        // Peminjaman mulai besok
        $rentalsTomorrow = Rental::whereDate('start_date', Carbon::tomorrow())
            ->where('approval_status', 'approved')
            ->count();

        // DATA LIST
        $recentRentals = Rental::with(['user', 'tool'])
            ->latest()->limit(10)->get();

        $recentUsers = User::latest()->limit(5)->get();

        // PENGEMBALIAN MENUNGGU ACC
        $returnApprovals = Rental::with(['user', 'tool'])
            ->where('status', 'waiting_return_approval')
            ->where('approval_status', 'approved')
            ->orderByDesc('return_date')
            ->get();

        // CHART BULANAN - Data untuk 6 bulan terakhir
        $monthlyRentals = [];
        $months         = [];
        for ($i = 5; $i >= 0; $i--) {
            $date             = Carbon::now()->subMonths($i);
            $monthlyRentals[] = Rental::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)->count();
            $months[]         = $date->format('M Y');
        }

        // STATISTIK STATUS
        $statusStats = [
            'pending'                 => $pendingRentals,
            'active'                  => $activeRentals,
            'late'                    => $overdueRentals,
            'waiting_return_approval' => $waitingReturn,
            'returned'                => $completedRentals,
        ];

        return view('dashboard.admin', compact(
            'totalUsers', 'totalTools', 'totalCategories', 'totalRentals',
            'allPhotos', 'beforePhotos', 'afterPhotos', 'rentalsWithPhotos',
            'pendingRentals', 'activeRentals', 'overdueRentals', 'completedRentals', 'waitingReturn',
            'activeRentalsToday', 'rentalsTomorrow',
            'recentRentals', 'recentUsers', 'returnApprovals',
            'monthlyRentals', 'months', 'statusStats'
        ));
    }

    public function userDashboard()
    {
        $user = Auth::user();

        // TOTAL PEMINJAMAN USER
        $userRentals = Rental::where('user_id', $user->id)->count();

        // PEMINJAMAN AKTIF
        $activeRentals = Rental::where('user_id', $user->id)
            ->where('approval_status', 'approved')
            ->whereIn('status', ['active', 'late'])
            ->count();

        // MENUNGGU APPROVAL
        $pendingRentals = Rental::where('user_id', $user->id)
            ->where('approval_status', 'pending')
            ->count();

        // KETERLAMBATAN
        $overdueRentals = Rental::where('user_id', $user->id)
            ->where('status', 'late')
            ->count();

        // SELESAI
        $completedRentals = Rental::where('user_id', $user->id)
            ->where('status', 'returned')
            ->count();

        // CEK STATUS REQUEST ADMIN (TAMBAHAN)
        $pendingRequest = AdminRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        $rejectedRequest = AdminRequest::where('user_id', $user->id)
            ->where('status', 'rejected')
            ->first();

        $approvedRequest = AdminRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->first();

        // PEMINJAMAN AKTIF (untuk table)
        $currentRentals = Rental::with('tool')
            ->where('user_id', $user->id)
            ->where('approval_status', 'approved')
            ->whereIn('status', ['active', 'late', 'waiting_return_approval'])
            ->orderBy('end_date', 'asc')
            ->limit(10)
            ->get();

        // ALAT TERSEDIA
        $availableTools = Tool::with('category')
            ->where('stock_available', '>', 0)
            ->orderBy('name')
            ->limit(10)
            ->get();

        // PENGEMBALIAN MENDEKAT (3 hari ke depan)
        $upcomingReturns = Rental::with('tool')
            ->where('user_id', $user->id)
            ->where('approval_status', 'approved')
            ->whereIn('status', ['active', 'late'])
            ->where('end_date', '>=', Carbon::today())
            ->where('end_date', '<=', Carbon::today()->addDays(3))
            ->orderBy('end_date', 'asc')
            ->get();

        // RIWAYAT TERBARU
        $recentHistory = Rental::with('tool')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.user', compact(
            'userRentals', 'activeRentals', 'pendingRentals', 'overdueRentals', 'completedRentals',
            'currentRentals', 'availableTools', 'upcomingReturns', 'recentHistory',
            'pendingRequest', 'rejectedRequest', 'approvedRequest' // TAMBAHKAN INI
        ));
    }

    /**
     * Get approximate database size
     */
    private function getDatabaseSize()
    {
        try {
            $database = config('database.connections.mysql.database');
            $result = DB::select("
                SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM information_schema.tables
                WHERE table_schema = ?
            ", [$database]);
            
            return ($result[0]->size_mb ?? 0) . ' MB';
        } catch (\Exception $e) {
            return '~10 MB'; // Default fallback
        }
    }
}