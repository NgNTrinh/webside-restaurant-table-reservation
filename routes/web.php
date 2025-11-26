<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\RestaurantsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FoodCategoriesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;

Auth::routes();

Route::get('/', function () {
    return redirect()->route('trang_chu');
});

Route::get('/trang_chu', [IndexController::class, 'index'])->name('trang_chu');
Route::get('/restaurant/{slug}', [IndexController::class, 'restaurant'])->name('restaurant');
Route::get('/chi-tiet-restaurant/{slug}', [IndexController::class, 'details_restaurant'])->name('chi-tiet-restaurant');
Route::get('/restaurants/{id}/timeslots-availability', [IndexController::class, 'timeslotAvailability'])->name('restaurants.timeslots.availability');
Route::get('/restaurants/{id}/available-tables', [IndexController::class, 'getAvailableTables'])->name('restaurants.available.tables');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Menu (áp dụng cho mọi role cần thiết)
Route::get('/menu/create/{restaurant_id}', [MenuController::class, 'create'])->name('menu.create');
Route::get('/menu/restaurant/{restaurant_id}', [MenuController::class, 'menuByRestaurant'])->name('menu.byRestaurant');
Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');
Route::post('/menu/store', [MenuController::class, 'store'])->name('menu.store');

// Table
Route::get('restaurant/{restaurant}/table/create', [TableController::class, 'create'])->name('table.create');
Route::post('restaurant/{restaurant}/table/store', [TableController::class, 'store'])->name('table.store');
Route::delete('/table/{id}', [TableController::class, 'destroy'])->name('table.destroy');

//Gallery
Route::resource('/gallery', GalleryController::class);


// === Các route dành cho admin (toàn quyền) ===
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('/categories', CategoriesController::class);
    Route::resource('/food-categories', FoodCategoriesController::class);
    // Quản lý tài khoản và quyền
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{id}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

// === Route nhà hàng và admin chung cho /restaurants ===
// Áp middleware tùy chỉnh 'roleOrOwner' phân quyền chi tiết
Route::middleware(['auth', 'roleOrOwner'])->group(function () {
    Route::resource('/restaurants', RestaurantsController::class);
    
    // Nếu cần, bạn vẫn có thể giữ route riêng cho danh sách nhà hàng của restaurant
    Route::get('/my-restaurants', [RestaurantsController::class, 'myRestaurants'])->name('restaurants.my');
});
Route::middleware(['auth'])->group(function () {
    // Reservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{id}', [ReservationController::class, 'show'])->name('reservations.show')->middleware('reservation.permission');
    Route::get('/reservations/{id}/edit', [ReservationController::class, 'edit'])->name('reservations.edit')->middleware('reservation.permission');
    Route::put('/reservations/{id}', [ReservationController::class, 'update'])->name('reservations.update')->middleware('reservation.permission');
    Route::patch('/reservations/{id}/status', [ReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy')->middleware('reservation.permission');
});

// Đặt bàn: Cho phép admin và customer, không cho restaurant
Route::middleware(['auth', 'reservation.role'])->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
});

// Xem đơn hàng của customer
Route::middleware(['auth'])->group(function () {
    Route::get('/my-reservations', [ReservationController::class, 'myReservations'])->name('my-reservations');
    Route::get('/my-reservations/{id}', [ReservationController::class, 'showMyReservation'])->name('my-reservations.show');
});

// Đánh giá nhà hàng
Route::middleware(['auth'])->group(function () {
    Route::post('/restaurants/{id}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});