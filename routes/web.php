<?php

use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\AssetAssignmentController;
use App\Http\Controllers\AssetCodeRequestController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDataRequestController;
use App\Http\Controllers\AssetDisposalController;
use App\Http\Controllers\AssetImportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BastController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\GaDashboardController;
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

    Route::get('/dashboard/ga', [GaDashboardController::class, 'index'])
        ->middleware('role:ga')
        ->name('dashboard.ga');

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


    // asset IT/PROCUREMENT/GA read-only access
    Route::middleware('role:it,procurement,ga')->group(function () {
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
        
        // IT can request disposal
        Route::get('/assets/{asset}/disposal/create', [AssetDisposalController::class, 'create'])->name('assets.disposal.create');
        Route::post('/assets/{asset}/disposal', [AssetDisposalController::class, 'store'])->name('assets.disposal.store');
    });

    // GA - Disposal Management
    Route::middleware('role:ga')->prefix('ga')->name('ga.')->group(function () {
        Route::get('/disposals', [AssetDisposalController::class, 'index'])->name('disposals.index');
        Route::get('/disposals/{asset}', [AssetDisposalController::class, 'show'])->name('disposals.show');
        Route::patch('/disposals/{asset}/approve', [AssetDisposalController::class, 'approve'])->name('disposals.approve');
        Route::patch('/disposals/{asset}/reject', [AssetDisposalController::class, 'reject'])->name('disposals.reject');
    });

    // Replacement requests
    // - Formal form: any authenticated user can reach it (ownership enforced in controller)
    // - Review/approval: IT only now — Procurement's digital stage was removed;
    //   the approved PDF form is the official document for physical purchasing.
    Route::get('/tickets/{ticket}/replacement-request/create', [ReplacementRequestController::class, 'create'])->name('replacement-requests.create');
    Route::post('/tickets/{ticket}/replacement-request', [ReplacementRequestController::class, 'store'])->name('replacement-requests.store');
    Route::get('/replacement-requests/{replacementRequest}/edit', [ReplacementRequestController::class, 'edit'])->name('replacement-requests.edit');
    Route::put('/replacement-requests/{replacementRequest}', [ReplacementRequestController::class, 'update'])->name('replacement-requests.update');
    Route::patch('/replacement-requests/{replacementRequest}/user-deduction-decision', [ReplacementRequestController::class, 'userDeductionDecision'])->name('replacement-requests.user-deduction-decision');
    Route::patch('/replacement-request-items/{item}', [ReplacementRequestController::class, 'updateItem'])->name('replacement-request-items.update');
    Route::get('/replacement-requests/{replacementRequest}/pdf/preview', [ReplacementRequestController::class, 'previewPdf'])->name('replacement-requests.pdf.preview');
    Route::get('/settings/replacement-signers', [ReplacementSignerController::class, 'edit'])->name('settings.replacement-signers.edit');
    Route::patch('/settings/replacement-signers', [ReplacementSignerController::class, 'update'])->name('settings.replacement-signers.update');
    Route::get('/replacement-requests/{replacementRequest}/pdf/download', [ReplacementRequestController::class, 'downloadPdf'])->name('replacement-requests.pdf.download');
    Route::get('/replacement-requests/{replacementRequest}/ba-kerusakan/preview', [ReplacementRequestController::class, 'previewBaKerusakanPdf'])->name('replacement-requests.ba-kerusakan.preview');
    Route::get('/replacement-requests/{replacementRequest}/ba-kerusakan/download', [ReplacementRequestController::class, 'downloadBaKerusakanPdf'])->name('replacement-requests.ba-kerusakan.download');

    Route::middleware('role:it,procurement,ga,hr')->prefix('replacement-requests')->name('replacement-requests.')->group(function () {
        Route::get('/', [ReplacementRequestController::class, 'index'])->name('index');
        Route::get('/{replacementRequest}', [ReplacementRequestController::class, 'show'])->name('show');
        Route::patch('/{replacementRequest}/approve', [ReplacementRequestController::class, 'approve'])->name('approve');
        Route::patch('/{replacementRequest}/request-revision', [ReplacementRequestController::class, 'requestRevision'])->name('request-revision');
        Route::patch('/{replacementRequest}/detail', [ReplacementRequestController::class, 'updateDetail'])->name('update-detail');
        Route::patch('/{replacementRequest}/it-signer', [ReplacementRequestController::class, 'updateItSigner'])->name('update-it-signer');
        Route::patch('/{replacementRequest}/confirm-received', [ReplacementRequestController::class, 'confirmReceived'])->name('confirm-received');
        Route::patch('/{replacementRequest}/ga-decision', [ReplacementRequestController::class, 'gaDecision'])->name('ga-decision');
        Route::patch('/{replacementRequest}/hr-approve', [ReplacementRequestController::class, 'hrApprove'])->name('hr-approve');
        Route::patch('/{replacementRequest}/procurement-approve', [ReplacementRequestController::class, 'procurementApprove'])->name('procurement-approve');
        Route::patch('/{replacementRequest}/procurement-reject', [ReplacementRequestController::class, 'procurementReject'])->name('procurement-reject');
        Route::patch('/{replacementRequest}/resubmit', [ReplacementRequestController::class, 'resubmit'])->name('resubmit');
        Route::patch('/{replacementRequest}/resolve-declined', [ReplacementRequestController::class, 'resolveDeclined'])->name('resolve-declined');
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

    // User BAST History - see all their BAST records (all authenticated users)
    Route::get('/my-basts', [BastController::class, 'userHistory'])->name('bast.history');

    // BAST Tracking - IT/GA only, see all BAST records in system
    Route::middleware('role:it,ga')->get('/bast/tracking', [BastController::class, 'tracking'])->name('bast.tracking');

    // Asset Code Request & BAST Workflow - IT request, GA approval, signing
    Route::middleware('role:it')->prefix('asset-code-requests')->name('asset-code-requests.')->group(function () {
        Route::get('/', [AssetCodeRequestController::class, 'index'])->name('index');
        Route::get('/create', [AssetCodeRequestController::class, 'create'])->name('create');
        Route::post('/', [AssetCodeRequestController::class, 'store'])->name('store');
        Route::delete('/{codeRequest}', [AssetCodeRequestController::class, 'cancel'])->name('cancel');
    });

    // Shared routes - IT and GA can both access
    Route::middleware('auth')->prefix('asset-code-requests')->name('asset-code-requests.')->group(function () {
        Route::get('/{codeRequest}', [AssetCodeRequestController::class, 'show'])->name('show');
    });

    // GA: Pending code requests (direct code generation - no approval step)
    Route::middleware('role:ga')->prefix('asset-code-requests')->name('asset-code-requests.')->group(function () {
        Route::get('/pending/approvals', [AssetCodeRequestController::class, 'pendingApprovals'])->name('pending-approvals');
        Route::put('/{codeRequest}/generate-code', [AssetCodeRequestController::class, 'generateCode'])->name('generate-code');
    });

    // BAST Workflow - Create, edit, sign by IT, sign by recipient
    Route::prefix('bast')->name('bast.')->group(function () {
        // IT: Create BAST after code is generated
        Route::middleware('role:it')->group(function () {
            Route::get('/create/{codeRequest}', [BastController::class, 'create'])->name('create');
            Route::post('/store/{codeRequest}', [BastController::class, 'store'])->name('store');
            Route::get('/{bast}/edit', [BastController::class, 'edit'])->name('edit');
            Route::put('/{bast}', [BastController::class, 'update'])->name('update');
            Route::post('/{bast}/sign-it-start', [BastController::class, 'signItStart'])->name('sign-it-start');
            Route::get('/{bast}/sign-it', [BastController::class, 'signItForm'])->name('sign-it');
            Route::put('/{bast}/sign-it', [BastController::class, 'signIt'])->name('sign-it-process');
        });

        // Both IT and recipient can view
        Route::get('/{bast}', [BastController::class, 'show'])->name('show');
        Route::get('/{bast}/pdf', [BastController::class, 'downloadPdf'])->name('download-pdf');

        // User view full BAST document
        Route::get('/{bast}/view', [BastController::class, 'userShow'])->name('user-show');

        // Recipient: Sign BAST after IT signature
        Route::get('/{bast}/sign-recipient', [BastController::class, 'signRecipientForm'])->name('sign-recipient-form');
        Route::put('/{bast}/sign-recipient', [BastController::class, 'signRecipient'])->name('sign-recipient');
    });

    // Accounting - Asset Data Request workflow
    Route::middleware('role:accounting')->prefix('accounting')->name('accounting.')->group(function () {
        Route::get('/asset-requests', [\App\Http\Controllers\AssetDataRequestController::class, 'index'])->name('asset-requests.index');
        Route::get('/asset-requests/{assetDataRequest}/edit', [\App\Http\Controllers\AssetDataRequestController::class, 'edit'])->name('asset-requests.edit');
        Route::put('/asset-requests/{assetDataRequest}', [\App\Http\Controllers\AssetDataRequestController::class, 'update'])->name('asset-requests.update');
        Route::get('/asset-requests/{assetDataRequest}/edit-again', [\App\Http\Controllers\AssetDataRequestController::class, 'editCompleted'])->name('asset-requests.edit-completed');
    });
});

