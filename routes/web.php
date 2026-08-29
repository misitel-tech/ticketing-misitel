<?php

use App\Http\Controllers\AssetAssignmentController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetImportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReplacementRequestController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorProcessController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Forced password-change page (reachable even while must_change_password = true;
    // ForcePasswordChange middleware whitelists these route names to avoid a redirect loop)
    Route::get('/force-password', [ProfileController::class, 'forceEdit'])->name('profile.password.force');
    Route::put('/force-password', [ProfileController::class, 'forceUpdate'])->name('profile.password.force.update');

    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    // Role-specific dashboards
    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->middleware('role:user')
        ->name('dashboard.user');

    Route::get('/dashboard/it', [DashboardController::class, 'it'])
        ->middleware('role:it')
        ->name('dashboard.it');

    Route::get('/dashboard/procurement', [DashboardController::class, 'procurement'])
        ->middleware('role:procurement')
        ->name('dashboard.procurement');

    // Tickets - available to all authenticated roles (scoped inside controller)
    Route::resource('tickets', TicketController::class)->except(['destroy']);
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->middleware('role:it,procurement')
        ->name('tickets.status');
    Route::post('/tickets/{ticket}/close', [TicketController::class, 'close'])
        ->middleware('role:user')
        ->name('tickets.close');

    // Vendor process - Procurement only
    Route::middleware('role:procurement')->group(function () {
        Route::post('/tickets/{ticket}/vendor', [VendorProcessController::class, 'store'])->name('vendor.store');
        Route::get('/tickets/{ticket}/vendor/edit', [VendorProcessController::class, 'edit'])->name('vendor.edit');
        Route::patch('/tickets/{ticket}/vendor', [VendorProcessController::class, 'update'])->name('vendor.update');
    });

    // Assets - IT only manage, but viewable when creating tickets
    Route::middleware('role:it')->group(function () {
        Route::get('/assets-import', [AssetImportController::class, 'show'])->name('assets.import');
        Route::post('/assets-import', [AssetImportController::class, 'store'])->name('assets.import.store');
        Route::get('/assets-import/template', [AssetImportController::class, 'template'])->name('assets.import.template');
        Route::resource('assets', AssetController::class);
        Route::post('/assets/{asset}/assign', [AssetAssignmentController::class, 'store'])->name('assets.assign');
        Route::post('/assets/{asset}/return', [AssetAssignmentController::class, 'return'])->name('assets.return');
    });

    // Replacement requests - filed by IT/Procurement from a ticket, approved by IT/Procurement
    Route::middleware('role:it,procurement')->prefix('replacement-requests')->name('replacement-requests.')->group(function () {
        Route::get('/', [ReplacementRequestController::class, 'index'])->name('index');
        Route::get('/{replacementRequest}', [ReplacementRequestController::class, 'show'])->name('show');
        Route::patch('/{replacementRequest}/approve', [ReplacementRequestController::class, 'approve'])->name('approve');
        Route::patch('/{replacementRequest}/reject', [ReplacementRequestController::class, 'reject'])->name('reject');
        Route::patch('/{replacementRequest}/purchased', [ReplacementRequestController::class, 'markPurchased'])->name('purchased');
    });
    Route::middleware('role:it,procurement')->group(function () {
        Route::get('/tickets/{ticket}/replacement-request/create', [ReplacementRequestController::class, 'create'])->name('replacement-requests.create');
        Route::post('/tickets/{ticket}/replacement-request', [ReplacementRequestController::class, 'store'])->name('replacement-requests.store');
    });

    // User management - IT only (Opsi 1 + Opsi 2: bulk import & manual CRUD)
    Route::middleware('role:it')->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('toggle-active');
        Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');

        Route::get('/import/form', [UserController::class, 'importForm'])->name('import.form');
        Route::get('/import/template', [UserController::class, 'importTemplate'])->name('import.template');
        Route::post('/import', [UserController::class, 'import'])->name('import');
    });

    // Exports - IT and Procurement
    Route::middleware('role:it,procurement')->group(function () {
        Route::get('/export/tickets', [ExportController::class, 'tickets'])->name('export.tickets');
        Route::get('/export/vendors', [ExportController::class, 'vendors'])->name('export.vendors');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
