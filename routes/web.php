<?php

use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\PurchaseOrderController as AdminPurchaseOrderController;
use App\Http\Controllers\Admin\PurchaseRequestController as AdminPurchaseRequestController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VendorManagementController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorPortalController;
use App\Http\Controllers\VendorRegistrationController;
use App\Http\Controllers\VendorRevisionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : Inertia::render('Landing', ['loginUrl' => route('login')]);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Registrasi Mandiri Vendor (Akses Publik / Tamu)
Route::prefix('vendor-registration')->name('vendor-registration.')->group(function () {
    Route::get('/', [VendorRegistrationController::class, 'create'])->name('create');
    Route::post('/', [VendorRegistrationController::class, 'store'])->name('store');
    Route::get('/success', [VendorRegistrationController::class, 'success'])->name('success');
    Route::get('/verify/{token}', [VendorRegistrationController::class, 'verifyEmail'])->name('verify');
    Route::get('/status', [VendorRegistrationController::class, 'status'])->name('status');
    Route::post('/status', [VendorRegistrationController::class, 'checkStatus'])->name('status.check');
    Route::get('/revision/{registrationNumber}', [VendorRevisionController::class, 'show'])->name('revision');
    Route::post('/revision/{registrationNumber}', [VendorRevisionController::class, 'submit'])->name('revision.submit');
    Route::get('/documents/{document}/download', [VendorRegistrationController::class, 'downloadDocument'])->name('document.download');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAll'])->name('notifications.read-all');

    // Staff / Unit Kerja
    Route::middleware('role:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'staff'])->name('dashboard');
        Route::get('/history', [PurchaseRequestController::class, 'history'])->name('purchase-requests.history');
        Route::get('/purchase-requests', [PurchaseRequestController::class, 'index'])->name('purchase-requests.index');
        Route::get('/purchase-requests/create', [PurchaseRequestController::class, 'create'])->name('purchase-requests.create');
        Route::post('/purchase-requests', [PurchaseRequestController::class, 'store'])->name('purchase-requests.store');
        Route::get('/purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'show'])->name('purchase-requests.show');
        Route::get('/purchase-requests/{purchaseRequest}/edit', [PurchaseRequestController::class, 'edit'])->name('purchase-requests.edit');
        Route::put('/purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'update'])->name('purchase-requests.update');
        Route::post('/purchase-requests/{purchaseRequest}/submit', [PurchaseRequestController::class, 'submit'])->name('purchase-requests.submit');
        Route::delete('/purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'destroy'])->name('purchase-requests.destroy');
    });

    // Approver / Manajer
    Route::middleware('role:approver')->prefix('approver')->name('approver.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'approver'])->name('dashboard');
        Route::get('/purchase-requests', [ApprovalController::class, 'index'])->name('purchase-requests.index');
        Route::get('/history', [ApprovalController::class, 'history'])->name('purchase-requests.history');
        Route::get('/purchase-requests/{purchaseRequest}', [ApprovalController::class, 'show'])->name('purchase-requests.show');
        Route::post('/purchase-requests/{purchaseRequest}/approve', [ApprovalController::class, 'approve'])->name('purchase-requests.approve');
        Route::post('/purchase-requests/{purchaseRequest}/reject', [ApprovalController::class, 'reject'])->name('purchase-requests.reject');
    });

    // Staff Pengadaan
    Route::middleware('role:procurement')->prefix('procurement')->name('procurement.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'procurement'])->name('dashboard');

        Route::get('/purchase-requests', [PurchaseOrderController::class, 'approvedRequests'])->name('purchase-requests.index');
        Route::get('/purchase-requests/{purchaseRequest}', [PurchaseOrderController::class, 'showRequest'])->name('purchase-requests.show');

        Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
        Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])->name('purchase-orders.create');
        Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase-orders.store');
        Route::get('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('purchase-orders.show');
        Route::get('/purchase-orders/{purchaseOrder}/print', [PurchaseOrderController::class, 'print'])->name('purchase-orders.print');
        Route::get('/purchase-orders/{purchaseOrder}/pdf', [PurchaseOrderController::class, 'pdf'])->name('purchase-orders.pdf');

        Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/create', [VendorController::class, 'create'])->name('vendors.create');
        Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store');
        Route::get('/vendors/{vendor}', [VendorController::class, 'show'])->name('vendors.show');
        Route::get('/vendors/{vendor}/edit', [VendorController::class, 'edit'])->name('vendors.edit');
        Route::put('/vendors/{vendor}', [VendorController::class, 'update'])->name('vendors.update');
        Route::delete('/vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');
        Route::post('/vendors/{vendor}/toggle', [VendorController::class, 'toggle'])->name('vendors.toggle');

        Route::get('/items', [ItemController::class, 'index'])->name('items.index');
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        Route::post('/items/{item}/toggle', [ItemController::class, 'toggle'])->name('items.toggle');

        Route::get('/goods-receipts', [GoodsReceiptController::class, 'index'])->name('goods-receipts.index');
        Route::get('/goods-receipts/create', [GoodsReceiptController::class, 'create'])->name('goods-receipts.create');
        Route::post('/goods-receipts', [GoodsReceiptController::class, 'store'])->name('goods-receipts.store');
        Route::get('/goods-receipts/{goodsReceipt}', [GoodsReceiptController::class, 'show'])->name('goods-receipts.show');

        Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create');
        Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store');
        Route::get('/returns/{return}', [ReturnController::class, 'show'])->name('returns.show');
        Route::post('/returns/{return}/complete', [ReturnController::class, 'complete'])->name('returns.complete');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    });

    // Vendor / Supplier
    Route::middleware('role:vendor')->prefix('vendor')->name('vendor.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'vendor'])->name('dashboard');
        Route::get('/purchase-orders', [VendorPortalController::class, 'index'])->name('purchase-orders.index');
        Route::get('/history', fn () => redirect()->route('vendor.purchase-orders.index', ['history' => 1]))->name('purchase-orders.history');
        Route::get('/purchase-orders/{purchaseOrder}', [VendorPortalController::class, 'show'])->name('purchase-orders.show');
        Route::post('/purchase-orders/{purchaseOrder}/confirm', [VendorPortalController::class, 'confirm'])->name('purchase-orders.confirm');
        Route::post('/purchase-orders/{purchaseOrder}/ship', [VendorPortalController::class, 'ship'])->name('purchase-orders.ship');
        Route::post('/purchase-orders/{purchaseOrder}/delay', [VendorPortalController::class, 'delay'])->name('purchase-orders.delay');

        Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/{return}', [ReturnController::class, 'show'])->name('returns.show');
        Route::post('/returns/{return}/confirm', [ReturnController::class, 'confirm'])->name('returns.confirm');
        Route::post('/returns/{return}/ship', [ReturnController::class, 'ship'])->name('returns.ship');
        Route::post('/returns/{return}/reject', [ReturnController::class, 'reject'])->name('returns.reject');
    });

    // Super Admin
    Route::middleware('role:super_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        Route::get('/purchase-requests', [AdminPurchaseRequestController::class, 'index'])->name('purchase-requests.index');
        Route::get('/purchase-orders', [AdminPurchaseOrderController::class, 'index'])->name('purchase-orders.index');

        Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/create', [VendorController::class, 'create'])->name('vendors.create');
        Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store');
        Route::get('/vendors/{vendor}', [VendorController::class, 'show'])->name('vendors.show');
        Route::get('/vendors/{vendor}/edit', [VendorController::class, 'edit'])->name('vendors.edit');
        Route::put('/vendors/{vendor}', [VendorController::class, 'update'])->name('vendors.update');
        Route::delete('/vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');
        Route::post('/vendors/{vendor}/toggle', [VendorController::class, 'toggle'])->name('vendors.toggle');

        Route::get('/items', [ItemController::class, 'index'])->name('items.index');
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        Route::post('/items/{item}/toggle', [ItemController::class, 'toggle'])->name('items.toggle');

        Route::get('/master-data', [MasterDataController::class, 'index'])->name('master-data.index');
        Route::post('/categories', [MasterDataController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [MasterDataController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [MasterDataController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('/units', [MasterDataController::class, 'storeUnit'])->name('units.store');
        Route::put('/units/{unit}', [MasterDataController::class, 'updateUnit'])->name('units.update');
        Route::delete('/units/{unit}', [MasterDataController::class, 'destroyUnit'])->name('units.destroy');
        Route::post('/work-units', [MasterDataController::class, 'storeWorkUnit'])->name('work-units.store');
        Route::put('/work-units/{workUnit}', [MasterDataController::class, 'updateWorkUnit'])->name('work-units.update');
        Route::delete('/work-units/{workUnit}', [MasterDataController::class, 'destroyWorkUnit'])->name('work-units.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

        // Manajemen Registrasi Vendor
        Route::get('/vendor-management', [VendorManagementController::class, 'index'])->name('vendor-management.index');
        Route::get('/vendor-management/{vendorRegistration}', [VendorManagementController::class, 'show'])->name('vendor-management.show');
        Route::post('/vendor-management/{vendorRegistration}/approve', [VendorManagementController::class, 'approve'])->name('vendor-management.approve');
        Route::post('/vendor-management/{vendorRegistration}/revision', [VendorManagementController::class, 'requestRevision'])->name('vendor-management.revision');
        Route::post('/vendor-management/{vendorRegistration}/reject', [VendorManagementController::class, 'reject'])->name('vendor-management.reject');
        Route::get('/vendor-management/documents/{document}/download', [VendorManagementController::class, 'downloadDocument'])->name('vendor-management.document.download');
    });
});
