<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Customer;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ─── Public / Home ────────────────────────────────────────────────────────────
Route::get('/', [Customer\HomeController::class, 'index'])->name('home');
Route::get('/products/{product:slug}', [Customer\HomeController::class, 'show'])->name('products.show');
Route::get('/search', [Customer\HomeController::class, 'searchLike'])->name('search');

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [Auth\RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [Auth\RegisterController::class, 'register']);
    Route::get('/login', [Auth\LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'login']);
});

Route::post('/logout', [Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Email Verification ───────────────────────────────────────────────────────
Route::get('/email/verify', fn () => view('auth.verify-email'))
    ->middleware('auth')
    ->name('verification.notice');

// The verify link — works even if session expired by auto-logging in via the URL user id
Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    $user = \App\Models\User::findOrFail($id);

    // Validate the hash
    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        abort(403, 'Invalid verification link.');
    }

    // Validate the signature
    if (! $request->hasValidSignature()) {
        abort(403, 'Verification link has expired. Please request a new one.');
    }

    // Log the user in if not already
    if (! auth()->check()) {
        auth()->login($user);
    }

    // Mark as verified if not already
    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return redirect()->route('home')->with('success', '✓ Email verified! Welcome to GH Delights.');
})->middleware('signed')->name('verification.verify');

Route::post('/email/resend', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Verification email resent.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ─── Authenticated Customer Routes ────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Profile
    Route::get('/profile', [Customer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [Customer\ProfileController::class, 'update'])->name('profile.update');

    // Cart
    Route::get('/cart', [Customer\CartController::class, 'index'])->name('cart');
    Route::post('/cart/{product}', [Customer\CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{productId}', [Customer\CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart', [Customer\CartController::class, 'update'])->name('cart.update');

    // Checkout & Orders
    Route::get('/checkout', [Customer\CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [Customer\CartController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/orders', [Customer\OrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/orders/{order}', [Customer\OrderController::class, 'show'])->name('customer.orders.show');

    // Reviews
    Route::post('/products/{product}/reviews', [Customer\ReviewController::class, 'store'])->name('reviews.store');
    Route::patch('/reviews/{review}', [Customer\ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [Customer\ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin'])->group(function () {

    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Products (MP1)
    Route::get('/products', [Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [Admin\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [Admin\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/products/{id}/restore', [Admin\ProductController::class, 'restore'])->name('products.restore');
    Route::delete('/product-photos/{photo}', [Admin\ProductController::class, 'deletePhoto'])->name('products.photo.delete');
    Route::post('/products/import', [Admin\ProductController::class, 'import'])->name('products.import');

    // Users (MP2)
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle-status', [Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Orders / Transactions
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/orders/{order}/receipt', [Admin\OrderController::class, 'receipt'])->name('orders.receipt');

    // Reviews (MP4)
    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Charts (MP7)
    Route::get('/charts', [Admin\ChartController::class, 'index'])->name('charts.index');
    Route::get('/charts/yearly-sales', [Admin\ChartController::class, 'yearlySales'])->name('charts.yearly-sales');
    Route::get('/charts/sales-by-date', [Admin\ChartController::class, 'salesByDateRange'])->name('charts.sales-by-date');
    Route::get('/charts/sales-by-product', [Admin\ChartController::class, 'salesByProduct'])->name('charts.sales-by-product');
});
