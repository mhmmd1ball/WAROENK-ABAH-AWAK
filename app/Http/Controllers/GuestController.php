<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    public static function index()
    {
        $menus = \App\Models\Menu::where('is_available', true)->get();
        return view('welcome', compact('menus'));
    }
}
