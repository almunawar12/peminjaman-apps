<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Peminjam;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $totalBarang = Barang::count();
        $totalPeminjamanAktif = Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        
        // Stats for Admin
        $totalPeminjam = null;
        if ($user->level?->nama_level === 'Admin') {
            $totalPeminjam = Peminjam::count();
        }

        return view('dashboard', compact('totalBarang', 'totalPeminjamanAktif', 'totalPeminjam'));
    }
}
