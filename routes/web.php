<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\serviceController;
use App\Http\Controllers\ProductController as WebProductController;
use App\Http\Controllers\CartController;


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::get('/register', 'showRegister')->name('register');
        Route::post('/login', 'login')->name('login.post');
        Route::post('/register', 'register')->name('register.post');
        Route::get('/login', 'showLogin')->name('login');
        Route::post( '/forget-password', 'forgetPassword')->name('forget.password.post');
        Route::get('reset-password/{token}', 'showResetForm')->name('password.reset');
        Route::post('reset-password', 'resetPassword')->name('password.update');
    });
    Route::get('/forget-password', 'showForgetPassword')->name('forget.password');
    Route::get('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (لوحة التحكم)
|--------------------------------------------------------------------------
*/
Route::controller(AdminController::class)->group(function () {
    Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::resource('/settings', SettingController::class)->names('settings');
        Route::resource('/categories', CategoryController::class)->names('categories');
        Route::resource('/products', ProductController::class)->names('products');
        Route::resource('/contracts', ContractController::class)->names('contracts');
        Route::resource('/pages', PageController::class)->names('pages');
        Route::resource('/sliders', SliderController::class)->names('sliders');
        Route::resource('/brands', BrandController::class)->names('brands');
        Route::resource('/services', serviceController::class)->names('services');

    });
    
});
  
/*
|--------------------------------------------------------------------------
| Frontend Routes (واجهة المستخدم)
|--------------------------------------------------------------------------
*/
Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact-store', 'contactStore')->name('contact.store');
    Route::get('/web-products-details/{product}', [WebProductController::class, 'details'])->name('web.products.details');
    Route::get('/web-products', [WebProductController::class, 'index'])->name('web.products.index');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add-ajax/{id}', [CartController::class, 'addAjax'])->name('cart.add.ajax');
    Route::post('/cart/update-quantity/{id}', [CartController::class, 'updateQuantity'])->name('cart.update.quantity');
    Route::post('/cart/remove/{id}', [CartController::class, 'removeAjax'])->name('cart.remove.ajax');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    // Route::post('/web-products/filter', [WebProductController::class, 'filter'])->name('web.products.filter');
    Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
        
    });
});

/*
|--------------------------------------------------------------------------
| Profile Routes (الملف الشخصي)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
