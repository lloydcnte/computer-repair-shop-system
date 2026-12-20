
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\RepairmanController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountRequestController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\RepairRequestController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ReportController;

// Display login page
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Process login form
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Registration
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Logout staff
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (temporary placeholder)
// Admin portal (admin only): user management
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::patch('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset');
    Route::get('activity', [ActivityLogController::class, 'index'])->name('admin.activity');

    Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('admin.users.toggle');

    Route::resource('users', UserController::class)
        ->except('show')
        ->names('admin.users');
});

// Repairman portal (repairman only)
Route::middleware(['auth', 'role:repairman'])->group(function () {
    Route::get('/repairman', [RepairmanController::class, 'index'])->name('repairman.jobs');
    Route::get('/repairman/repairs/{id}', [RepairmanController::class, 'show'])->name('repairman.job');
    Route::put('/repairman/repairs/{id}/status', [RepairmanController::class, 'updateStatus'])->name('repairman.status');
    Route::post('/repairman/repairs/{id}/materials', [RepairmanController::class, 'addMaterial'])->name('repairman.materials.add');
    Route::delete('/repairman/repairs/{id}/materials/{partId}', [RepairmanController::class, 'removeMaterial'])->name('repairman.materials.remove');
    Route::post('/repairman/repairs/{id}/labor', [RepairmanController::class, 'addLabor'])->name('repairman.labor.add');
    Route::delete('/repairman/repairs/{id}/labor/{serviceId}', [RepairmanController::class, 'removeLabor'])->name('repairman.labor.remove');
});

// Customer portal (customers only)
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/my-repairs', [CustomerPortalController::class, 'index'])->name('my-repairs');
    Route::get('/my-repairs/details', [CustomerPortalController::class, 'profile'])->name('my-repairs.profile');
    Route::post('/my-repairs/details', [CustomerPortalController::class, 'saveProfile'])->name('my-repairs.profile.save');
    Route::get('/my-repairs/request', [CustomerPortalController::class, 'requestForm'])->name('my-repairs.request');
    Route::post('/my-repairs/request', [CustomerPortalController::class, 'submitRequest'])->name('my-repairs.request.submit');
});

    // Admin, staff and repairman pages
    Route::middleware(['auth', 'role:staff'])->group(function () {

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');

    // Customer repair requests
    Route::get('/requests', [RepairRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/accounts/{id}/approve', [AccountRequestController::class, 'approve'])->name('requests.accounts.approve');
    Route::post('/requests/accounts/{id}/reject', [AccountRequestController::class, 'reject'])->name('requests.accounts.reject');
    Route::post('/requests/{id}/assign', [RepairRequestController::class, 'assign'])->name('requests.assign');
    Route::post('/requests/{id}/approve', [RepairRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{id}/reject', [RepairRequestController::class, 'reject'])->name('requests.reject');



    Route::get('/dashboard', function () {
        $totalCustomers = \App\Models\Customer::count();

        $totalRepairs = \App\Models\Repair::count();

        $pendingRepairs = \App\Models\Repair::where('status', 'Pending')->count();

        $inProgressRepairs = \App\Models\Repair::where('status', 'In Progress')->count();

        $completedRepairs = \App\Models\Repair::where('status', 'Completed')->count();

        $totalRevenue = \App\Models\Billing::sum('amount_paid');

        return view('dashboard', compact(
            'totalCustomers',
            'totalRepairs',
            'pendingRepairs',
            'inProgressRepairs',
            'completedRepairs',
            'totalRevenue'
        ));
    })->name('dashboard');


    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/customers/create', [CustomerController::class, 'create'])
    ->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');

    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])
    ->name('customers.edit');

    Route::put('/customers/{id}', [CustomerController::class, 'update'])
        ->name('customers.update');

    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])
    ->name('customers.destroy');

    // Repair Management
    Route::get('/repairs', [RepairController::class, 'index'])
        ->name('repairs.index');

    Route::get('/repairs/customer/{id}', [RepairController::class, 'customer'])->name('repairs.customer');

    Route::get('/repairs/create', [RepairController::class, 'create'])
        ->name('repairs.create');

    Route::post('/repairs', [RepairController::class, 'store'])
        ->name('repairs.store');

    Route::get('/repairs/{id}/edit', [RepairController::class, 'edit'])->name('repairs.edit');
    Route::put('/repairs/{id}', [RepairController::class, 'update'])->name('repairs.update');
    Route::post('/repairs/{id}/pickup', [RepairController::class, 'pickup'])->name('repairs.pickup');
    Route::delete('/repairs/{id}', [RepairController::class, 'destroy'])->name('repairs.destroy');

    // Service routes
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Part routes
    Route::get('/parts', [PartController::class, 'index'])->name('parts.index');
    Route::get('/parts/create', [PartController::class, 'create'])->name('parts.create');
    Route::post('/parts', [PartController::class, 'store'])->name('parts.store');
    Route::get('/parts/{id}/edit', [PartController::class, 'edit'])->name('parts.edit');
    Route::put('/parts/{id}', [PartController::class, 'update'])->name('parts.update');
    Route::delete('/parts/{id}', [PartController::class, 'destroy'])->name('parts.destroy');

    // Billing routes
    Route::get('/billings', [BillingController::class, 'index'])->name('billings.index');
    Route::get('/billings/create/{repairId}', [BillingController::class, 'create'])->name('billings.create');
    Route::get('/billings/{id}/edit', [BillingController::class, 'edit'])->name('billings.edit');
    Route::put('/billings/{id}', [BillingController::class, 'update'])->name('billings.update');

    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

});

