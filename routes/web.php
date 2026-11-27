<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\SupplierController;
use App\Models\Menu;
use App\Models\Outlet;
use App\Models\Supplier;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'totalMenus'     => Menu::count(),
        'totalOutlets'   => Outlet::count(),
        'totalSuppliers' => Supplier::count(),
        'recentMenus'    => Menu::with(['outlet', 'supplier'])->latest()->take(5)->get(),
    ]);
})->name('dashboard');

Route::resources([
    'outlets'   => OutletController::class,
    'suppliers' => SupplierController::class,
    'menus'     => MenuController::class,
], ['except' => ['create', 'edit', 'show']]);
