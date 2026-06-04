<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Mengambil menu yang tersedia agar pelayan tidak salah pesan
        $menus = Menu::where('is_available', true)->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Menu Waroenk Abah Awak',
            'data' => $menus
        ], 200);
    }
}
