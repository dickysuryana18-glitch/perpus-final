<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->get('tanggal_awal', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->toDateString());

        // Statistik umum
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $bukuDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $bukuDikembalikan = Peminjaman::where('status', 'Dikembalikan')
            ->whereBetween('tanggal_kembali_aktual', [$tanggalAwal, $tanggalAkhir])->count();
        $bukuTerlambat = Peminjaman::where('status', 'Terlambat')->count();

        // Peminjaman per bulan
        $peminjamanPerBulan = Peminjaman::selectRaw('MONTH(tanggal_pinjam) as bulan, COUNT(*) as total')
            ->whereBetween('tanggal_pinjam', [$tanggalAwal, $tanggalAkhir])
            ->groupBy('bulan')
            ->get();

        // Buku paling sering dipinjam
        $bukuPopuler = Peminjaman::selectRaw('buku_id, COUNT(*) as total')
            ->with('buku')
            ->groupBy('buku_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Anggota paling aktif
        $anggotaAktif = Peminjaman::selectRaw('anggota_id, COUNT(*) as total')
            ->with('anggota')
            ->groupBy('anggota_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('pages.laporan.index', compact(
            'totalBuku',
            'totalAnggota',
            'bukuDipinjam',
            'bukuDikembalikan',
            'bukuTerlambat',
            'peminjamanPerBulan',
            'bukuPopuler',
            'anggotaAktif',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }
}