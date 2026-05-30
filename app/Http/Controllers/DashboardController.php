<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $bukuDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $bukuTerlambat = Peminjaman::where('status', 'Terlambat')
            ->orWhere(function ($query) {
                $query->where('status', 'Dipinjam')
                    ->where('tanggal_kembali', '<', now()->toDateString());
            })->count();
        
        $recentTransactions = Peminjaman::with(['anggota', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('pages.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'bukuDipinjam',
            'bukuTerlambat',
            'recentTransactions'
        ));
    }
}