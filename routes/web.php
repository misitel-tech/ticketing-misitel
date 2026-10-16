<?php

use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\AssetAssignmentController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetImportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReplacementRequestController;
use App\Http\Controllers\ReplacementSignerController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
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

Route::get('/', fn() => redirect()->route('login'));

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
        // Removed: Procurement no longer updates vendor process

        // Vendor Management - Procurement only (Manual Routes)
        Route::get('/vendors', [\App\Http\Controllers\VendorController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/create', [\App\Http\Controllers\VendorController::class, 'create'])->name('vendors.create');
        Route::post('/vendors', [\App\Http\Controllers\VendorController::class, 'store'])->name('vendors.store');
        Route::get('/vendors/{vendor}', [\App\Http\Controllers\VendorController::class, 'show'])->name('vendors.show');
        Route::get('/vendors/{vendor}/edit', [\App\Http\Controllers\VendorController::class, 'edit'])->name('vendors.edit');
        Route::put('/vendors/{vendor}', [\App\Http\Controllers\VendorController::class, 'update'])->name('vendors.update');
        Route::delete('/vendors/{vendor}', [\App\Http\Controllers\VendorController::class, 'destroy'])->name('vendors.destroy');
        Route::get('/vendors/search/json', [\App\Http\Controllers\VendorController::class, 'search'])->name('vendors.search.json');
    });

    // Location & vendor lookup API - dipakai komponen vendor-selector, dibutuhkan IT (buat rekomendasi) & Procurement (buat kirim vendor)
    Route::middleware('role:it,procurement')->group(function () {
        Route::get('/api/locations/provinsi', [LocationController::class, 'getProvinsi'])->name('api.locations.provinsi');
        Route::get('/api/locations/kota', [LocationController::class, 'getKota'])->name('api.locations.kota');
        Route::get('/api/vendors/by-location', [LocationController::class, 'getVendorsByLocation'])->name('api.vendors.by-location');
    });

    // Vendor process - IT actions for approve/cancel vendor
    Route::middleware('role:it')->group(function () {
        Route::get('/tickets/{ticket}/vendor/approve', [VendorProcessController::class, 'approve'])->name('vendor.approve');
        Route::post('/tickets/{ticket}/vendor/confirm', [VendorProcessController::class, 'confirmApproval'])->name('vendor.confirm');
        Route::post('/tickets/{ticket}/vendor/cancel', [VendorProcessController::class, 'cancelVendor'])->name('vendor.cancel');
        Route::post('/tickets/{ticket}/vendor/returned', [VendorProcessController::class, 'markReturned'])->name('vendor.returned');
    });


    // Asset Code GA checking - available to all authenticated users
    Route::get('/api/check-code-ga', [AssetController::class, 'checkCodeGa'])->name('api.assets.check-code-ga');


    // asset IT/PROCUREMENT JUST ONLY READ
    Route::middleware('role:it,procurement')->group(function () {
        Route::resource('assets', AssetController::class)->only(['index', 'show']);
    });

    // Assets - IT only manage, but viewable when creating tickets
    Route::middleware('role:it')->group(function () {
        Route::get('/assets-import', [AssetImportController::class, 'show'])->name('assets.import');
        Route::post('/assets-import', [AssetImportController::class, 'store'])->name('assets.import.store');
        Route::get('/assets-import/template', [AssetImportController::class, 'template'])->name('assets.import.template');
        Route::resource('assets', AssetController::class)->except(['index', 'show']);
        Route::post('/assets/{asset}/assign', [AssetAssignmentController::class, 'store'])->name('assets.assign');
        Route::post('/assets/{asset}/return', [AssetAssignmentController::class, 'return'])->name('assets.return');
        Route::post('/assets/{asset}/dispose', [AssetController::class, 'dispose'])->name('assets.dispose');
        Route::post('/assets/{asset}/restore', [AssetController::class, 'restore'])->name('assets.restore');
    });

    // Replacement requests
    // - Formal form: any authenticated user can reach it (ownership enforced in controller)
    // - Review/approval: IT only now — Procurement's digital stage was removed;
    //   the approved PDF form is the official document for physical purchasing.
    Route::get('/tickets/{ticket}/replacement-request/create', [ReplacementRequestController::class, 'create'])->name('replacement-requests.create');
    Route::post('/tickets/{ticket}/replacement-request', [ReplacementRequestController::class, 'store'])->name('replacement-requests.store');
    Route::get('/replacement-requests/{replacementRequest}/edit', [ReplacementRequestController::class, 'edit'])->name('replacement-requests.edit');
    Route::put('/replacement-requests/{replacementRequest}', [ReplacementRequestController::class, 'update'])->name('replacement-requests.update');
    Route::patch('/replacement-requests/{replacementRequest}/update-detail', [ReplacementRequestController::class, 'updateDetail'])->name('replacement-requests.update-detail');
    Route::patch('/replacement-request-items/{item}', [ReplacementRequestController::class, 'updateItem'])->name('replacement-request-items.update');
    Route::get('/replacement-requests/{replacementRequest}/pdf/preview', [ReplacementRequestController::class, 'previewPdf'])->name('replacement-requests.pdf.preview');
    Route::get('/settings/replacement-signers', [ReplacementSignerController::class, 'edit'])->name('settings.replacement-signers.edit');
    Route::patch('/settings/replacement-signers', [ReplacementSignerController::class, 'update'])->name('settings.replacement-signers.update');
    Route::get('/replacement-requests/{replacementRequest}/pdf/download', [ReplacementRequestController::class, 'downloadPdf'])->name('replacement-requests.pdf.download');
    Route::get('/replacement-requests/{replacementRequest}/ba-kerusakan/preview', [ReplacementRequestController::class, 'previewBaKerusakanPdf'])->name('replacement-requests.ba-kerusakan.preview');
    Route::get('/replacement-requests/{replacementRequest}/ba-kerusakan/download', [ReplacementRequestController::class, 'downloadBaKerusakanPdf'])->name('replacement-requests.ba-kerusakan.download');

    Route::middleware('role:it,procurement')->prefix('replacement-requests')->name('replacement-requests.')->group(function () {
        Route::get('/', [ReplacementRequestController::class, 'index'])->name('index');
        Route::get('/{replacementRequest}', [ReplacementRequestController::class, 'show'])->name('show');
        Route::patch('/{replacementRequest}/approve', [ReplacementRequestController::class, 'approve'])->name('approve');
        Route::patch('/{replacementRequest}/request-revision', [ReplacementRequestController::class, 'requestRevision'])->name('request-revision');
        Route::patch('/{replacementRequest}/detail', [ReplacementRequestController::class, 'updateDetail'])->name('update-detail');
        Route::patch('/{replacementRequest}/it-signer', [ReplacementRequestController::class, 'updateItSigner'])->name('update-it-signer');
        Route::patch('/{replacementRequest}/confirm-received', [ReplacementRequestController::class, 'confirmReceived'])->name('confirm-received');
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
