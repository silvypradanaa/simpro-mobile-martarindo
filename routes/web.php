<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FieldReportController as AdminFieldReportController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\CashController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\CompletedProjectDocController;
use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\PerformanceController;
use App\Http\Controllers\Field\DashboardController as FieldDashboardController;
use App\Http\Controllers\Field\FieldReportController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/pending-approval', function () {
    return view('auth.pending-approval');
})->name('pending-approval');

Auth::routes();

Route::get('/home', function() {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->role === 'direktur') {
        return redirect()->route('direktur.dashboard');
    } else {
        return redirect()->route('field.dashboard');
    }
})->middleware('auth')->name('home');

// ========================================
// ADMIN ROUTES
// ========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', UserController::class);
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::get('users-pending-approval', [UserController::class, 'pendingApprovals'])->name('users.pending-approvals');
    Route::post('users/{user}/approve', [UserController::class, 'approveUser'])->name('users.approve');
    Route::post('users/{user}/reject', [UserController::class, 'rejectUser'])->name('users.reject');
    
    // Project Management
    Route::resource('projects', ProjectController::class);
    Route::get('/projects/{project}/timeline', [ProjectController::class, 'timeline'])->name('projects.timeline');
    Route::get('/projects/{id}/report-progress', [ProjectController::class, 'generateProgressReport'])->name('projects.report-progress');
    Route::post('/projects/generate-monthly-report', [ProjectController::class, 'generateMonthlyReport'])->name('projects.generate-monthly-report');
    
    // Field Reports
    Route::prefix('field-reports')->name('field-reports.')->group(function() {
        Route::get('/', [AdminFieldReportController::class, 'index'])->name('index');
        Route::get('/map', [AdminFieldReportController::class, 'map'])->name('map');
        Route::post('/generate-daily-report', [AdminFieldReportController::class, 'generateDailyReport'])->name('generate-daily-report');
        Route::get('/{fieldReport}', [AdminFieldReportController::class, 'show'])->name('show');
        Route::post('/{fieldReport}/verify', [AdminFieldReportController::class, 'verify'])->name('verify');
    });
    
    // Expenses Management
    Route::prefix('expenses')->name('expenses.')->group(function() {
        Route::get('/', [ExpenseController::class, 'index'])->name('index');
        Route::get('/create', [ExpenseController::class, 'create'])->name('create');
        Route::post('/', [ExpenseController::class, 'store'])->name('store');
        Route::get('/{expense}', [ExpenseController::class, 'show'])->name('show');
        Route::post('/{expense}/approve', [ExpenseController::class, 'approve'])->name('approve');
        Route::post('/{expense}/reject', [ExpenseController::class, 'reject'])->name('reject');
        Route::delete('/{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
        Route::post('/generate-expense-report', [ExpenseController::class, 'generateExpenseReport'])->name('generate-expense-report');
    });
    
    // Cash Management
    Route::prefix('cash')->name('cash.')->group(function() {
        Route::get('/', [CashController::class, 'index'])->name('index');
        Route::get('/create', [CashController::class, 'create'])->name('create');
        Route::post('/', [CashController::class, 'store'])->name('store');
        Route::get('/{cash}', [CashController::class, 'show'])->name('show');
        Route::delete('/{cash}', [CashController::class, 'destroy'])->name('destroy');
        Route::post('/generate-cash-report', [CashController::class, 'generateCashReport'])->name('generate-cash-report');
    });
    
    // Documents Management ✅ FIXED
    Route::prefix('documents')->name('documents.')->group(function() {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/create', [DocumentController::class, 'create'])->name('create');
        Route::post('/', [DocumentController::class, 'store'])->name('store');
        Route::get('/{document}/edit', [DocumentController::class, 'edit'])->name('edit');
        Route::put('/{document}', [DocumentController::class, 'update'])->name('update');
        Route::get('/{document}', [DocumentController::class, 'show'])->name('show');
        Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');
    });
    
    // Completed Project Documents
    Route::prefix('completed-docs')->name('completed-docs.')->group(function() {
        Route::get('/', [CompletedProjectDocController::class, 'index'])->name('index');
        Route::get('/create', [CompletedProjectDocController::class, 'create'])->name('create');
        Route::post('/', [CompletedProjectDocController::class, 'store'])->name('store');
        Route::get('/{completedDoc}', [CompletedProjectDocController::class, 'show'])->name('show');
        Route::delete('/{completedDoc}', [CompletedProjectDocController::class, 'destroy'])->name('destroy');
    });
    
    // Accounting Dashboard
    Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');
    Route::post('/accounting/generate-profit-loss-report', [AccountingController::class, 'generateProfitLossReport'])->name('accounting.generate-profit-loss-report');
    
    // Analisis Kinerja
    Route::get('/performance', [PerformanceController::class, 'index'])->name('performance.index');

    // Fund Requests (Admin)
    Route::prefix('fund-requests')->name('fund-requests.')->group(function() {
    Route::get('/', [\App\Http\Controllers\Admin\FundRequestController::class, 'index'])->name('index');
    Route::get('/{fundRequest}', [\App\Http\Controllers\Admin\FundRequestController::class, 'show'])->name('show');
    Route::post('/{fundRequest}/approve', [\App\Http\Controllers\Admin\FundRequestController::class, 'approve'])->name('approve');
    Route::post('/{fundRequest}/forward-director', [\App\Http\Controllers\Admin\FundRequestController::class, 'forwardToDirector'])->name('forward-director');
    Route::post('/{fundRequest}/reject', [\App\Http\Controllers\Admin\FundRequestController::class, 'reject'])->name('reject');
    Route::post('/{fundRequest}/upload-salary-form', [\App\Http\Controllers\Admin\FundRequestController::class, 'uploadSalaryForm'])->name('upload-salary-form');
    Route::post('/{fundRequest}/confirm-proof', [\App\Http\Controllers\Admin\FundRequestController::class, 'confirmProof'])->name('confirm-proof');
    Route::post('/generate-report', [\App\Http\Controllers\Admin\FundRequestController::class, 'generateReport'])->name('generate-report');
});
});

// ========================================
// DIREKTUR ROUTES (View-Only)
// ========================================
Route::middleware(['auth', 'role:direktur'])->prefix('direktur')->name('direktur.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Direktur\DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/executive-summary', [\App\Http\Controllers\Direktur\ExecutiveSummaryController::class, 'download'])->name('executive-summary');
    // Projects (View Only)
    Route::get('/projects', [\App\Http\Controllers\Direktur\ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [\App\Http\Controllers\Direktur\ProjectController::class, 'show'])->name('projects.show');
    
    // Field Reports (View Only)
    Route::get('/field-reports', [\App\Http\Controllers\Direktur\FieldReportController::class, 'index'])->name('field-reports.index');
    Route::get('/field-reports/{fieldReport}', [\App\Http\Controllers\Direktur\FieldReportController::class, 'show'])->name('field-reports.show');
    
    // Expenses (View Only)
    Route::get('/expenses', [\App\Http\Controllers\Direktur\ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/{expense}', [\App\Http\Controllers\Direktur\ExpenseController::class, 'show'])->name('expenses.show');
    
    // Cash (View Only)
    Route::get('/cash', [\App\Http\Controllers\Direktur\CashController::class, 'index'])->name('cash.index');
    Route::get('/cash/{cash}', [\App\Http\Controllers\Direktur\CashController::class, 'show'])->name('cash.show');
   
    // Fund Requests (View Only)
   // Fund Requests (View Only) - DIREKTUR
Route::get('/fund-requests', [\App\Http\Controllers\Direktur\FundRequestController::class, 'index'])->name('fund-requests.index');
Route::get('/fund-requests/{fundRequest}', [\App\Http\Controllers\Direktur\FundRequestController::class, 'show'])->name('fund-requests.show');
Route::post('/fund-requests/{fundRequest}/approve', [\App\Http\Controllers\Direktur\FundRequestController::class, 'approve'])->name('fund-requests.approve');
Route::post('/fund-requests/{fundRequest}/reject', [\App\Http\Controllers\Direktur\FundRequestController::class, 'reject'])->name('fund-requests.reject');   


// PDF Reports
    Route::get('/projects/{id}/report-progress', [ProjectController::class, 'generateProgressReport'])->name('projects.report-progress');
    Route::post('/projects/generate-monthly-report', [ProjectController::class, 'generateMonthlyReport'])->name('projects.generate-monthly-report');
    Route::post('/field-reports/generate-daily-report', [AdminFieldReportController::class, 'generateDailyReport'])->name('field-reports.generate-daily-report');
    Route::post('/expenses/generate-expense-report', [ExpenseController::class, 'generateExpenseReport'])->name('expenses.generate-expense-report');
    Route::post('/cash/generate-cash-report', [CashController::class, 'generateCashReport'])->name('cash.generate-cash-report');
    Route::post('/accounting/generate-profit-loss-report', [AccountingController::class, 'generateProfitLossReport'])->name('accounting.generate-profit-loss-report');
});

// ========================================
// FIELD ROUTES (Supervisor & Mandor)
// ========================================
Route::middleware(['auth', 'role:supervisor,mandor'])->prefix('field')->name('field.')->group(function() {
    
    // Dashboard
    Route::get('/dashboard', [FieldDashboardController::class, 'index'])->name('dashboard');
    
    // Field Reports
    Route::prefix('reports')->name('reports.')->group(function() {
        Route::get('/', [FieldReportController::class, 'index'])->name('index');
        Route::get('/create', [FieldReportController::class, 'create'])->name('create');
        Route::post('/', [FieldReportController::class, 'store'])->name('store');
        Route::get('/{report}', [FieldReportController::class, 'show'])->name('show');
        });

    // Fund Requests
    Route::prefix('fund-requests')->name('fund-requests.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Field\FundRequestController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Field\FundRequestController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Field\FundRequestController::class, 'store'])->name('store');
        Route::get('/{fundRequest}/salary-form', [\App\Http\Controllers\Field\FundRequestController::class, 'printSalaryForm'])->name('salary-form');
        Route::get('/{fundRequest}', [\App\Http\Controllers\Field\FundRequestController::class, 'show'])->name('show');
        Route::get('/{fundRequest}/edit', [\App\Http\Controllers\Field\FundRequestController::class, 'edit'])->name('edit');
        Route::put('/{fundRequest}', [\App\Http\Controllers\Field\FundRequestController::class, 'update'])->name('update');
        Route::delete('/{fundRequest}/cancel', [\App\Http\Controllers\Field\FundRequestController::class, 'cancel'])->name('cancel');
        Route::post('/{fundRequest}/upload-proof', [\App\Http\Controllers\Field\FundRequestController::class, 'uploadProof'])->name('upload-proof');
        });
    
    Route::get('/profile', [\App\Http\Controllers\Field\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [\App\Http\Controllers\Field\ProfileController::class, 'update'])->name('profile.update');
});