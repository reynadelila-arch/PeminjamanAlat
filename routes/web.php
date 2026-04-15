<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RentalAdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MaintenanceLogController;
use App\Http\Controllers\ToolPhotoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\VoucherController;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;
use Laravolt\Indonesia\Models\Province;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminRequestController; // TAMBAHKAN INI


/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');


/*
|--------------------------------------------------------------------------
| API Routes untuk Register
|--------------------------------------------------------------------------
*/

Route::middleware('web')->group(function () {

    Route::get('/api/cities', function (Request $r) {
        return City::where('province_code', $r->province_code)->get();
    })->name('api.cities');

    Route::get('/api/districts', function (Request $r) {
        return District::where('city_code', $r->city_code)->get();
    })->name('api.districts');

    Route::get('/api/villages', function (Request $r) {
        return Village::where('district_code', $r->district_code)->get();
    })->name('api.villages');

});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard'])
        ->name('dashboard.admin');

    Route::get('/dashboard/user', [DashboardController::class, 'userDashboard'])
        ->name('dashboard.user');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    | Profile
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    | Resources
    */
    Route::resource('categories', CategoryController::class);
    Route::resource('tools', ToolController::class);
    Route::resource('rentals', RentalController::class);
    Route::resource('tool_photo', ToolPhotoController::class);
    Route::resource('users', UserController::class);
    Route::resource('maintenance', MaintenanceLogController::class);


    /*
    | Tool Routes Additional
    */
    Route::get('/tools/{tool}/tambah-stok', [ToolController::class, 'tambahStok'])
        ->name('tools.tambah-stok');

    Route::post('/tools/{tool}/update-stok', [ToolController::class, 'prosesTambahStok'])
        ->name('tools.update-stok');


    /*
    | Tool Photo by Rental
    */
    Route::delete('tool_photo/rental/{rental}',
        [ToolPhotoController::class, 'destroyByRental']
    )->name('tool_photo.destroyByRental');


    /*
    | Notifications
    */
    Route::get('/notifications',
        [NotificationController::class, 'index']
    )->name('notifications.index');

    Route::post('/notifications/{notification}/read',
        [NotificationController::class, 'markAsRead']
    )->name('notifications.read');


    /*
    | User Rental Flow
    */
    Route::prefix('rentals')->group(function () {

        Route::delete('/{rental}/cancel',
            [RentalController::class, 'cancel']
        )->name('rentals.cancel');

        Route::get('/{rental}/return',
            [RentalController::class, 'return']
        )->name('rentals.return');

        Route::post('/{rental}/return',
            [RentalController::class, 'processReturn']
        )->name('rentals.processReturn');

        Route::get('/{rental}/return-detail',
            [RentalController::class, 'returnDetail']
        )->name('rentals.returnDetail');

        Route::patch('/{rental}/request-return',
            [RentalController::class, 'requestReturn']
        )->name('rentals.requestReturn');

        Route::get('/status/{status}',
            [RentalController::class, 'byStatus']
        )->name('rentals.byStatus');

        Route::get('/history',
            [RentalController::class, 'history']
        )->name('rentals.history');

        Route::get('/active',
            [RentalController::class, 'active']
        )->name('rentals.active');
    });

    Route::get('/vouchers/check', [VoucherController::class, 'check'])->name('vouchers.check');
    
    // Manajemen voucher (admin)
    Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
    Route::patch('/vouchers/{voucher}/toggle', [VoucherController::class, 'toggle'])->name('vouchers.toggle');
    Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('vouchers.destroy');


    /*
    |--------------------------------------------------------------------------
    | PAYMENT ROUTES (Midtrans)
    |--------------------------------------------------------------------------
    */
    Route::prefix('payments')->name('payments.')->group(function () {

        Route::get('/my', [PaymentController::class, 'myPayments'])
            ->name('myPayments');

        Route::get('/finish', [PaymentController::class, 'finish'])
            ->name('finish');

        Route::get('/rental/{rental}/pay', [PaymentController::class, 'createForRental'])
            ->name('createForRental');

        Route::get('/{payment}/check-status', [PaymentController::class, 'checkStatus'])
            ->name('checkStatus');

        Route::delete('/{payment}', [PaymentController::class, 'destroy'])
            ->name('destroy');

        Route::get('/', [PaymentController::class, 'index'])
            ->name('index');
    });


    /*
    |--------------------------------------------------------------------------
    | ADMIN RENTAL ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/rentals')->group(function () {

        Route::get('/',
            [RentalAdminController::class, 'index']
        )->name('admin.rentals.index');

        Route::post('/{rental}/approve',
            [RentalAdminController::class, 'approve']
        )->name('admin.rentals.approve');

        Route::post('/{rental}/reject',
            [RentalAdminController::class, 'reject']
        )->name('admin.rentals.reject');

        Route::post('/{rental}/approve-return',
            [RentalAdminController::class, 'approveReturn']
        )->name('admin.rentals.approveReturn');
    });


    /*
    |--------------------------------------------------------------------------
    | RENTAL ADMIN ACTIONS — approve, reject, completeReturn
    | Dipakai dari dashboard admin & halaman rentals.index
    |--------------------------------------------------------------------------
    */
    Route::prefix('rentals')->name('rentals.')->group(function () {

        Route::patch('/{rental}/approve',
            [RentalController::class, 'approve']
        )->name('approve');

        Route::patch('/{rental}/reject',
            [RentalController::class, 'reject']
        )->name('reject');

        Route::patch('/{rental}/complete-return',
            [RentalController::class, 'completeReturn']
        )->name('completeReturn');
    });


    /*
    |--------------------------------------------------------------------------
    | EXPORT ROUTES (Admin & SuperAdmin)
    |--------------------------------------------------------------------------
    */
    Route::prefix('export')->name('export.')->group(function () {

        Route::get('/rentals/excel',
            [ExportController::class, 'exportRentalsExcel']
        )->name('rentals.excel');

        Route::get('/rentals/pdf',
            [ExportController::class, 'exportRentalsPdf']
        )->name('rentals.pdf');

        Route::get('/users/excel',
            [ExportController::class, 'exportUsersExcel']
        )->name('users.excel');

        Route::get('/tools/excel',
            [ExportController::class, 'exportToolsExcel']
        )->name('tools.excel');
    });


    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('superadmin')->name('superadmin.')->group(function () {

        // Dashboard
        Route::get('/dashboard',
            [SuperAdminController::class, 'dashboard']
        )->name('dashboard');

        // Users Management
        Route::get('/users',
            [SuperAdminController::class, 'users']
        )->name('users');

        Route::get('/admins',
            [SuperAdminController::class, 'admins']
        )->name('admins');

        // Items Management
        Route::get('/items',
            [SuperAdminController::class, 'items']
        )->name('items');

        Route::delete('/items/{id}',
            [SuperAdminController::class, 'destroyItem']
        )->name('items.destroy');

        // Rentals Management
        Route::get('/rentals',
            [SuperAdminController::class, 'rentals']
        )->name('rentals');

        // Rental Actions
        Route::patch('/rentals/{id}/approve',
            [SuperAdminController::class, 'approveRental']
        )->name('rentals.approve');

        Route::patch('/rentals/{id}/reject',
            [SuperAdminController::class, 'rejectRental']
        )->name('rentals.reject');

        Route::patch('/rentals/{id}/complete-return',
            [SuperAdminController::class, 'completeReturn']
        )->name('rentals.completeReturn');

        // Categories Management
        Route::get('/categories',
            [SuperAdminController::class, 'categories']
        )->name('categories');

        // Role Management
        Route::patch('/users/{id}/make-admin',
            [SuperAdminController::class, 'makeAdmin']
        )->name('makeAdmin');

        Route::patch('/users/{id}/make-user',
            [SuperAdminController::class, 'makeUser']
        )->name('makeUser');

        Route::delete('/users/{id}',
            [SuperAdminController::class, 'deleteUser']
        )->name('deleteUser');

        // Statistics
        Route::get('/statistics',
            [SuperAdminController::class, 'statistics']
        )->name('statistics');

        // Export SuperAdmin
        Route::prefix('export')->name('export.')->group(function () {

            Route::get('/rentals/excel',
                [ExportController::class, 'exportRentalsExcel']
            )->name('rentals.excel');

            Route::get('/rentals/pdf',
                [ExportController::class, 'exportRentalsPdf']
            )->name('rentals.pdf');

            Route::get('/users/excel',
                [ExportController::class, 'exportUsersExcel']
            )->name('users.excel');

            Route::get('/tools/excel',
                [ExportController::class, 'exportToolsExcel']
            )->name('tools.excel');
        });

        // ========== ADMIN REQUEST ROUTES (TAMBAHAN) ==========
        Route::get('/admin-requests', [AdminRequestController::class, 'index'])
            ->name('admin-requests.index');
        
        Route::patch('/admin-requests/{id}/approve', [AdminRequestController::class, 'approve'])
            ->name('admin-requests.approve');
        
        Route::patch('/admin-requests/{id}/reject', [AdminRequestController::class, 'reject'])
            ->name('admin-requests.reject');
    });

    // ============================================================
    // CART ROUTES
    // ============================================================
    Route::prefix('cart')->name('cart.')->group(function () {
 
        // Lihat isi keranjang
        Route::get('/',          [CartController::class, 'index'])    ->name('index');
     
        // Tambah alat ke keranjang (POST dari halaman detail alat)
        Route::post('/add',      [CartController::class, 'add'])      ->name('add');
     
        // Update jumlah
        Route::patch('/{cart}',  [CartController::class, 'update'])   ->name('update');
     
        // Hapus satu item
        Route::delete('/{cart}', [CartController::class, 'remove'])   ->name('remove');
     
        // Kosongkan semua
        Route::delete('/',       [CartController::class, 'clear'])    ->name('clear');
     
        // Halaman checkout
        Route::get('/checkout',  [CartController::class, 'checkout']) ->name('checkout');
     
    });

    // ========== ADMIN REQUEST STORE ROUTE (TAMBAHAN) ==========
    Route::post('/admin-requests', [AdminRequestController::class, 'store'])
        ->name('admin-requests.store');

});


require __DIR__.'/auth.php';