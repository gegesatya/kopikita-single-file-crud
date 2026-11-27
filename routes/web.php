<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OutletController;
use App\Models\Menu;
use App\Models\Outlet;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'totalMenus'   => Menu::count(),
        'totalOutlets' => Outlet::count(),
        'recentMenus'  => Menu::with('outlet')->latest()->take(5)->get(),
    ]);
})->name('dashboard');

Route::resources([
    'outlets' => OutletController::class,
    'menus'   => MenuController::class,
], ['except' => ['create', 'edit', 'show']]);
