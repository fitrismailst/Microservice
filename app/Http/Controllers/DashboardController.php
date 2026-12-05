<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama portal mahasiswa.
     */
    public function index(): View
    {
        return view('mahasiswa.dashboard');
    }
}
