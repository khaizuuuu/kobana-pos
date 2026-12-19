<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OperationalCashController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard (will redirect to login if unauthenticated)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes (role middleware without args enforces is_active across all auth routes)
Route::middleware(['auth', 'role'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile & Change Password
    Route::get('/profile/password', [AuthController::class, 'showChangePassword'])->name('profile.password');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/switch-branch', [AuthController::class, 'switchBranch'])
        ->middleware('role:kasir')
        ->name('profile.switch-branch');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Menu & Categories (View for all authenticated, mutate for admin only)
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

    // Admin & Owner: Master Data Mutate (Menus & Categories)
    Route::middleware('role:admin,owner')->group(function () {
        // Categories CRUD
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Menus CRUD & Toggle
        Route::get('/menus/create', [MenuController::class, 'create'])->name('menus.create');
        Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
        Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::patch('/menus/{menu}/toggle-status', [MenuController::class, 'toggleStatus'])->name('menus.toggle-status');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
    });

    // Admin Only: Users & Imports
    Route::middleware('role:admin')->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Imports
        Route::get('/imports', [ImportController::class, 'index'])->name('imports.index');
        Route::post('/imports', [ImportController::class, 'store'])->name('imports.store');
    });

    // Transaction routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    });
    // Transaction detail and admin actions
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::middleware('role:admin')->group(function () {
        Route::delete('/transactions', [TransactionController::class, 'destroyAll'])->name('transactions.destroy-all');
        Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    });

    // Belanja Harian & Tabungan (terpisah di navigasi, tetap kompatibel dengan route operational-cash.*)
    Route::get('/operational-cash', [OperationalCashController::class, 'index'])
        ->name('operational-cash.index');
    Route::get('/belanja-harian', [OperationalCashController::class, 'index'])
        ->defaults('fixedType', 'pengeluaran')
        ->name('belanja-harian.index');
    Route::get('/tabungan', [OperationalCashController::class, 'index'])
        ->defaults('fixedType', 'tabungan')
        ->name('tabungan.index');

    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/belanja-harian/create', [OperationalCashController::class, 'create'])
            ->defaults('fixedType', 'pengeluaran')
            ->name('belanja-harian.create');
        Route::get('/tabungan/create', [OperationalCashController::class, 'create'])
            ->defaults('fixedType', 'tabungan')
            ->name('tabungan.create');
        Route::resource('operational-cash', OperationalCashController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);
    });
    Route::delete('/operational-cash', [OperationalCashController::class, 'destroyAll'])
        ->middleware('role:admin')
        ->name('operational-cash.destroy-all');

    // Branch Management & Reports (admin & owner)
    Route::middleware('role:admin,owner')->group(function () {
        Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
        Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
        Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])->name('branches.edit');
        Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
        Route::patch('/branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])->name('branches.toggle-status');
        Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    });
});
