<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\ChatController;
use App\Models\OrderItem;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::get('/catalog', [ProductController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{product}', [ProductController::class, 'show'])->name('catalog.show');
Route::get('/products/{product}/image', [ProductController::class, 'image'])->name('products.image');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

    Route::post('/ai/chat', [AiChatController::class, 'chat'])->name('ai.chat');

    Route::get('/messages', [ChatController::class, 'index'])->name('messages.index');
    Route::post('/messages', [ChatController::class, 'send'])->name('messages.send');
    Route::get('/messages/json', [ChatController::class, 'json'])->name('messages.json');
    Route::post('/messages/json', [ChatController::class, 'sendJson'])->name('messages.send_json');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/proof', [OrderController::class, 'viewProof'])->name('orders.view_proof');
    Route::post('/orders/{order}/upload-proof', [OrderController::class, 'uploadProof'])->name('orders.upload_proof');
    Route::get('/designs/{item}', function (OrderItem $item) {
        return app(OrderController::class)->viewDesign($item);
    })->name('orders.view_design');
});

use App\Http\Controllers\Admin\GoogleAuthController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        // Google Auth Routes
                Route::get('/google/settings', [GoogleAuthController::class, 'index'])->name('google.index');
                Route::post('/google/settings', [GoogleAuthController::class, 'updateSettings'])->name('google.update');
                Route::post('/google/logout', [GoogleAuthController::class, 'logout'])->name('google.logout');
                Route::get('/google/auth', [GoogleAuthController::class, 'redirect'])->name('google.auth');
                Route::get('/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/messages', [AdminChatController::class, 'index'])->name('messages.index');
        Route::get('/messages/{thread}', [AdminChatController::class, 'show'])->name('messages.show');
        Route::post('/messages/{thread}', [AdminChatController::class, 'send'])->name('messages.send');
        Route::post('/messages/{thread}/ai-draft', [AdminChatController::class, 'aiDraft'])->name('messages.ai_draft');
        Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
        Route::get('/products', [ProductController::class, 'adminIndex'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'adminCreate'])->name('products.create');
        Route::post('/products', [ProductController::class, 'adminStore'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'adminEdit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'adminUpdate'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'adminDestroy'])->name('products.destroy');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
        Route::get('/orders/export/pdf', [AdminController::class, 'exportOrdersPdf'])->name('orders.export_pdf');
        Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
        Route::put('/orders/{order}/status', [AdminController::class, 'updateStatus'])->name('orders.update_status');
        Route::post('/orders/{order}/verify', [AdminController::class, 'verify'])->name('orders.verify');
        Route::post('/orders/{order}/reject', [AdminController::class, 'reject'])->name('orders.reject');
    });
