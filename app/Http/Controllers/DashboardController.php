<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard (data pasien)
     */
    public function index()
    {
        $pasiens = Pasien::all();

        return view('dashboard', compact('pasiens'));
    }
}