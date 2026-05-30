<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    private const DENDA_PER_HARI = 2000;

    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])
            ->whereIn('status', ['Dipinjam', 'Terlambat'])
            ->get();

        return view('pages.pengembalian.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'tanggal_kembali_aktual' => 'required|date',
        ]);

        $peminjaman = Peminjaman::with('buku')->find($request->peminjaman_id);
        
        DB::transaction(function () use ($peminjaman, $request) {
            $tanggalKembali = new \DateTime($peminjaman->tanggal_kembali);
            $tanggalAktual = new \DateTime($request->tanggal_kembali_aktual);
            
            $status = 'Dikembalikan';
            $keterangan = '';
            
            if ($tanggalAktual > $tanggalKembali) {
                $status = 'Terlambat';
                $selisih = $tanggalAktual->diff($tanggalKembali)->days;
                $denda = $selisih * self::DENDA_PER_HARI;
                $keterangan = "Terlambat {$selisih} hari dari rencana pengembalian. Denda Rp " . number_format($denda, 0, ',', '.');
            } else {
                $keterangan = 'Dikembalikan tepat waktu sesuai rencana pengembalian';
            }

            $peminjaman->update([
                'tanggal_kembali_aktual' => $request->tanggal_kembali_aktual,
                'status' => $status,
                'keterangan' => $keterangan,
            ]);

            $peminjaman->buku->increment('jumlah_tersedia');
        });

        return redirect()->route('pengembalian.index')->with('success', 'Buku berhasil dikembalikan');
    }

    public function denda(Request $request)
    {
        $tanggalAwal = $request->get('tanggal_awal', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->toDateString());

        $peminjamanTerlambat = Peminjaman::with(['anggota', 'buku'])
            ->whereNotNull('tanggal_kembali_aktual')
            ->where('tanggal_kembali_aktual', '>', DB::raw('tanggal_kembali'))
            ->whereBetween('tanggal_kembali_aktual', [$tanggalAwal, $tanggalAkhir])
            ->latest()
            ->get()
            ->map(function ($item) {
                $hariTerlambat = Carbon::parse($item->tanggal_kembali)->diffInDays(Carbon::parse($item->tanggal_kembali_aktual));
                $item->hari_terlambat = $hariTerlambat;
                $item->total_denda = $hariTerlambat * self::DENDA_PER_HARI;

                return $item;
            });

        $totalSemuaDenda = $peminjamanTerlambat->sum('total_denda');

        return view('pages.denda.index', [
            'peminjamanTerlambat' => $peminjamanTerlambat,
            'dendaPerHari' => self::DENDA_PER_HARI,
            'totalSemuaDenda' => $totalSemuaDenda,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
        ]);
    }

    public function pengembalianAkhir(Request $request)
    {
        $tanggalAwal = $request->get('tanggal_awal', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->get('tanggal_akhir', now()->endOfMonth()->toDateString());

        $pengembalianAkhir = Peminjaman::with(['anggota', 'buku'])
            ->whereNotNull('tanggal_kembali_aktual')
            ->whereBetween('tanggal_kembali_aktual', [$tanggalAwal, $tanggalAkhir])
            ->latest()
            ->get()
            ->map(function ($item) {
                $tepatWaktu = Carbon::parse($item->tanggal_kembali_aktual)->lte(Carbon::parse($item->tanggal_kembali));
                $hariTerlambat = $tepatWaktu
                    ? 0
                    : Carbon::parse($item->tanggal_kembali)->diffInDays(Carbon::parse($item->tanggal_kembali_aktual));

                $item->status_pengembalian = $tepatWaktu ? 'Tepat Waktu' : 'Terkena Denda';
                $item->hari_terlambat = $hariTerlambat;
                $item->total_denda = $hariTerlambat * self::DENDA_PER_HARI;

                return $item;
            });

        return view('pages.pengembalian-akhir.index', [
            'pengembalianAkhir' => $pengembalianAkhir,
            'dendaPerHari' => self::DENDA_PER_HARI,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
        ]);
    }
}