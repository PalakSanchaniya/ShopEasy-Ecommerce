
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReturnRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

/*
|--------------------------------------------------------------------------
| User Product Routes
|--------------------------------------------------------------------------
*/

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add/{productId}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout/place', [CheckoutController::class, 'place'])
        ->name('checkout.place');

    // Demo Online Payment
    Route::get('/orders/{order}/payment', [
        \App\Http\Controllers\DemoPaymentController::class,
        'show',
    ])->name('payment.demo');

    Route::post('/orders/{order}/payment/process', [
        \App\Http\Controllers\DemoPaymentController::class,
        'process',
    ])->name('payment.demo.process');

    Route::get('/orders/{order}/payment/result', [
        \App\Http\Controllers\DemoPaymentController::class,
        'result',
    ])->name('payment.demo.result');

    // Orders
    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::get('/my-orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::post('/orders/{orderId}/cancel', [OrderController::class, 'cancel'])
        ->name('orders.cancel');

    // Return Requests
    Route::post('/orders/{orderId}/return-request', [
        ReturnRequestController::class,
        'store',
    ])->name('returns.store');

    // Product Reviews
Route::post('/products/{productId}/reviews', [
    \App\Http\Controllers\ProductReviewController::class,
    'store',
])->name('reviews.store');

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Categories CRUD
        Route::resource('categories', CategoryController::class);

        // Products CRUD
        Route::resource('products', AdminProductController::class);

        
        // Admin Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

// Admin User Management
Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])
    ->name('users.index');
  
// View Customer Details
Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])
    ->name('users.show');

Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])
    ->name('users.update');

// Admin Return Request Management
Route::get('/returns', [
    \App\Http\Controllers\Admin\ReturnRequestController::class,
    'index',
])->name('returns.index');

Route::get('/returns/{returnRequest}', [
    \App\Http\Controllers\Admin\ReturnRequestController::class,
    'show',
])->name('returns.show');

Route::put('/returns/{returnRequest}', [
    \App\Http\Controllers\Admin\ReturnRequestController::class,
    'update',
])->name('returns.update');

});