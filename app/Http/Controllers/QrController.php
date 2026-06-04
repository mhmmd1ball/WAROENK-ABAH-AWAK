<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QrController extends Controller
{
    public function generate()
    {
        // Mengambil link utama website kamu
        $url = url('/');

        // Menggunakan API QuickChart (Gratis & Anti Error)
        $qrCodeUrl = "https://quickchart.io/qr?text=" . urlencode($url) . "&size=300&margin=2&dark=b45309";

        return view('qr-print', compact('qrCodeUrl'));
    }
}
