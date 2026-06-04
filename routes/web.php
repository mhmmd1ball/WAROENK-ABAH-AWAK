<?php

use App\Models\Menu;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\QrController;

Route::get('/generate-qr', [QrController::class, 'generate'])->name('generate-qr');

Route::get('/', [GuestController::class, 'index']);

Route::get('/', function () {
    // Mengambil semua data menu dari database
    $menus = Menu::all();

    // Mengirim data menus ke file welcome.blade.php
    return view('welcome', compact('menus'));
});
