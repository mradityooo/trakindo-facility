<?php

namespace App\Http\Controllers;

use App\Models\Laporan;

class AdminController extends Controller
{
    public function dashboard()
    {
        $laporan = Laporan::latest()->get();

        return view('dashboard', compact('laporan'));
    }
}