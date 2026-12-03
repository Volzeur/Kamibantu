<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\LoanPostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\ChatMonitorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostManagementController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReportManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────
Route::get('/', [FeedController::class, 'index'])->name('feed');

// Serve storage/media files directly (Wasmer has no symlinks)
Route::get('/media/{path}', function (string $path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) abort(404);
    return response()->file($filePath);
})->where('path', '.*');

// ─── Guest Only ──────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// ─── Authenticated ───────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Loan Posts CRUD
    Route::get('/posts/create', [LoanPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [LoanPostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}', [LoanPostController::class, 'show'])->name('posts.show');
    Route::get('/posts/{post}/edit', [LoanPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [LoanPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [LoanPostController::class, 'destroy'])->name('posts.destroy');
    Route::patch('/posts/{post}/close', [LoanPostController::class, 'close'])->name('posts.close');
    Route::get('/posts/{post}/pdf', [LoanPostController::class, 'downloadPdf'])->name('posts.pdf');

    // My Posts
    Route::get('/my-posts', [LoanPostController::class, 'myPosts'])->name('my-posts');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/start/{post}', [ChatController::class, 'start'])->name('chat.start');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{conversation}/poll', [ChatController::class, 'poll'])->name('chat.poll');

    // Reports (from chat)
    Route::get('/chat/{conversation}/report', [ReportController::class, 'create'])->name('report.create');
    Route::post('/chat/{conversation}/report', [ReportController::class, 'store'])->name('report.store');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/posts/{post}/fund', [TransactionController::class, 'fund'])->name('transactions.fund');
    Route::post('/transactions/{transaction}/accept', [TransactionController::class, 'accept'])->name('transactions.accept');
    Route::post('/transactions/{transaction}/reject', [TransactionController::class, 'reject'])->name('transactions.reject');
});

// ─── Admin ───────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/posts', [PostManagementController::class, 'index'])->name('posts');
    Route::delete('/posts/{post}', [PostManagementController::class, 'destroy'])->name('posts.destroy');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
    Route::get('/reports/xlsx', [AdminReportController::class, 'exportXlsx'])->name('reports.xlsx');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users');
    Route::patch('/users/{user}/toggle-role', [UserManagementController::class, 'toggleRole'])->name('users.toggle-role');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    // Approvals
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals');
    Route::patch('/approvals/{post}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::patch('/approvals/{post}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');

    // Chat monitoring
    Route::get('/chats', [ChatMonitorController::class, 'index'])->name('chats');
    Route::get('/chats/{conversation}', [ChatMonitorController::class, 'show'])->name('chats.show');

    // Report management
    Route::get('/reports-management', [ReportManagementController::class, 'index'])->name('reports-management');
    Route::get('/reports-management/{report}', [ReportManagementController::class, 'show'])->name('reports-management.show');
    Route::patch('/reports-management/{report}', [ReportManagementController::class, 'update'])->name('reports-management.update');
});