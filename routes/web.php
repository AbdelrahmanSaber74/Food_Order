<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\FoodController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\FavoriteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LanguageController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\RestaurantController as AdminRestaurantController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

// Owner Controllers
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;

// Driver Controllers
use App\Http\Controllers\Driver\OrderController as DriverOrderController;

// Language Switcher
Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Wrap everything in locale middleware
Route::middleware(['locale'])->group(function() {
    
    // Auth Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:login');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Frontend Routes
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/{id}/foods', [CategoryController::class, 'foods'])->name('category.foods');
    Route::get('/foods', [FoodController::class, 'index'])->name('food.index');
    Route::post('/search', [FoodController::class, 'search'])->name('food.search');

    // Protected Frontend Routes
    Route::middleware(['auth'])->group(function() {
        Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
        Route::post('/order', [OrderController::class, 'store'])->name('order.store');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/favorite/food/{id}', [FavoriteController::class, 'toggleFood'])->name('favorite.food');
    });

    // Cart Routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
        Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
        Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function() {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('foods', AdminFoodController::class);
        Route::resource('orders', AdminOrderController::class)->only(['index', 'edit', 'update']);
        Route::resource('restaurants', AdminRestaurantController::class);
        Route::resource('coupons', AdminCouponController::class);
        Route::get('/reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    });

    // Restaurant Owner Routes
    Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function() {
        Route::get('/', [OwnerDashboardController::class, 'index'])->name('dashboard');
    });

    // Driver Routes
    Route::prefix('driver')->name('driver.')->middleware(['auth', 'role:driver'])->group(function() {
        Route::get('/orders', [DriverOrderController::class, 'index'])->name('orders.index');
        Route::put('/orders/{order}/status', [DriverOrderController::class, 'updateStatus'])->name('orders.update');
    });
});
