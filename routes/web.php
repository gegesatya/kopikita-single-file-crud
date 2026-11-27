<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Models\Menu;
use App\Models\Outlet;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/media/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);
    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('media.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('dashboard', [
            'totalMenus'     => Menu::count(),
            'totalOutlets'   => Outlet::count(),
            'totalSuppliers' => Supplier::count(),
            'totalUsers'     => User::count(),
            'recentMenus'    => Menu::with(['outlet', 'supplier'])->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    Route::resources([
        'outlets'   => OutletController::class,
        'suppliers' => SupplierController::class,
        'menus'     => MenuController::class,
        'users'     => UserController::class,
    ], ['except' => ['create', 'edit', 'show']]);
});
