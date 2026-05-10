<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\CashifyWebhookController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatBotController;
use App\Http\Controllers\VoucherRedeemController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\Admin\TransactionManagementController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\WhatsappController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\WebConfigController;
use App\Http\Controllers\Admin\BannerController;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('product.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('pages.auth.login'); })->name('login');
    Route::get('/register', function () { return view('pages.auth.register'); })->name('register');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [TransactionController::class, 'index'])->name('orders');
    Route::get('/checkout/{product:slug}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{product:slug}', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/transaction/{transaction}', [TransactionController::class, 'show'])->name('transaction.show');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/chat', [ChatBotController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatBotController::class, 'send'])->name('chat.send');
    Route::get('/chat/messages', [ChatBotController::class, 'getMessages'])->name('chat.messages');
    
    // FIX: ganti 'validate' jadi 'check'
    Route::post('/voucher/validate', [VoucherRedeemController::class, 'check'])->name('voucher.validate');

    // POLLING: Cek status transaksi Cashify (AJAX)
    Route::get('/transaction/{transaction}/check-status', [CashifyWebhookController::class, 'checkTransactionStatus'])
        ->name('transaction.check-status');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductManagementController::class);
    Route::post('/products/{product}/images', [ProductManagementController::class, 'uploadImages'])->name('products.images.upload');
    Route::delete('/products/images/{image}', [ProductManagementController::class, 'deleteImage'])->name('products.images.delete');
    Route::post('/products/{product}/accounts', [ProductManagementController::class, 'addAccountData'])->name('products.accounts.add');
    Route::delete('/accounts/{account}', [ProductManagementController::class, 'deleteAccountData'])->name('products.accounts.delete');
    Route::get('/import-accounts', function () { return view('admin.import-accounts'); })->name('import-accounts.index');
    Route::get('/manage-delivery', function () { return view('admin.manage-delivery'); })->name('manage-delivery.index');
    Route::get('/transactions', [TransactionManagementController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionManagementController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{transaction}/deliver', [TransactionManagementController::class, 'manualDeliver'])->name('transactions.deliver');
    Route::post('/transactions/{transaction}/confirm', [TransactionManagementController::class, 'confirmPayment'])->name('transactions.confirm');
    Route::post('/transactions/{transaction}/reject', [TransactionManagementController::class, 'rejectPayment'])->name('transactions.reject');
    Route::post('/transactions/{transaction}/retry-delivery', [TransactionManagementController::class, 'retryDelivery'])->name('transactions.retry-delivery');
    Route::resource('vouchers', VoucherController::class);
    Route::post('/vouchers/generate-batch', [VoucherController::class, 'generateBatch'])->name('vouchers.generate-batch');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/whatsapp', [WhatsappController::class, 'index'])->name('whatsapp.index');
    Route::post('/whatsapp/send', [WhatsappController::class, 'send'])->name('whatsapp.send');
    Route::post('/whatsapp/test', [WhatsappController::class, 'test'])->name('whatsapp.test');
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{user}', [ChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{user}/reply', [ChatController::class, 'reply'])->name('chats.reply');
    Route::post('/chats/{user}/close', [ChatController::class, 'close'])->name('chats.close');
    Route::get('/chats/{user}/messages', [ChatController::class, 'getMessages'])->name('chats.messages');
    Route::get('/settings', [WebConfigController::class, 'index'])->name('settings.index');
    Route::post('/settings', [WebConfigController::class, 'update'])->name('settings.update');
    Route::post('/settings/delete-image', [WebConfigController::class, 'deleteImage'])->name('settings.delete-image');
    Route::resource('banners', BannerController::class);
    Route::post('/banners/reorder', [BannerController::class, 'reorder'])->name('banners.reorder');
});

Route::post('/webhook/tripay', [PaymentWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('webhook.tripay');

Route::post('/webhook/cashify', [CashifyWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('webhook.cashify');