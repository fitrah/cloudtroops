<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public community hub (mixed articles + products)
Route::get('/', HomeController::class)->name('home');

// Articles
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::post('/artikel/pratinjau', [ArticleController::class, 'preview'])
    ->middleware(['auth', 'verified'])->name('articles.preview');
Route::post('/artikel/gambar', [ArticleController::class, 'uploadImage'])
    ->middleware(['auth', 'verified', 'not-suspended', 'throttle:30,1'])->name('articles.image');
Route::get('/artikel/buat', [ArticleController::class, 'create'])
    ->middleware(['auth', 'verified', 'not-suspended'])->name('articles.create');
Route::post('/artikel', [ArticleController::class, 'store'])
    ->middleware(['auth', 'verified', 'not-suspended', 'throttle:10,60'])->name('articles.store');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/artikel/{article:slug}/edit', [ArticleController::class, 'edit'])
    ->middleware(['auth', 'verified'])->name('articles.edit');
Route::put('/artikel/{article:slug}', [ArticleController::class, 'update'])
    ->middleware(['auth', 'verified', 'not-suspended'])->name('articles.update');
Route::delete('/artikel/{article:slug}', [ArticleController::class, 'destroy'])
    ->middleware(['auth', 'verified'])->name('articles.destroy');
Route::post('/artikel/{article:slug}/suka', [ArticleController::class, 'like'])
    ->middleware(['auth', 'verified', 'not-suspended', 'throttle:60,1'])->name('articles.like');
Route::post('/artikel/{article:slug}/simpan', [ArticleController::class, 'bookmark'])
    ->middleware(['auth', 'verified', 'not-suspended', 'throttle:60,1'])->name('articles.bookmark');
Route::post('/artikel/{article:slug}/komentar', [CommentController::class, 'store'])
    ->middleware(['auth', 'verified', 'not-suspended', 'throttle:20,1'])->name('articles.comments.store');
Route::delete('/komentar/{comment}', [CommentController::class, 'destroy'])
    ->middleware('auth')->name('comments.destroy');
Route::post('/lapor', [ReportController::class, 'store'])
    ->middleware(['auth', 'verified', 'throttle:10,1'])->name('reports.store');

// Public author profile
Route::get('/u/{username}', [AuthorController::class, 'show'])->name('authors.show');

// Products
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product:slug}/upvote', [ProductController::class, 'upvote'])->name('products.upvote');
Route::post('/products/{product:slug}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

// Legal pages
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/disclaimer', [PageController::class, 'disclaimer'])->name('pages.disclaimer');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.send');
    Route::get('/onboarding', OnboardingController::class)->middleware('verified')->name('onboarding');
    Route::get('/dashboard', DashboardController::class)->middleware('verified')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    // Admin moderation
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::put('/admin/products/{product:slug}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::put('/admin/artikel/{article:slug}', [AdminController::class, 'updateArticle'])->name('admin.articles.update');
    Route::put('/admin/komentar/{comment}', [AdminController::class, 'updateComment'])->name('admin.comments.update');
    Route::put('/admin/laporan/{report}', [AdminController::class, 'updateReport'])->name('admin.reports.update');

    Route::get('/feedback/export', [FeedbackController::class, 'export'])->name('feedback.export');
    Route::get('/products/{product:slug}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product:slug}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product:slug}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/{product:slug}/feedback/{feedback}', [FeedbackController::class, 'show'])->name('feedback.show');
    Route::put('/products/{product:slug}/feedback/{feedback}', [FeedbackController::class, 'update'])->name('feedback.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
