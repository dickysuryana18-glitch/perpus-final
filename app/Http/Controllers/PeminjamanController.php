<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])
            ->where('status', 'Dipinjam')
            ->get();
        
        $anggota = Anggota::where('status', 'Aktif')->get();
        $buku = Buku::where('jumlah_tersedia', '>', 0)->get();

        return view('pages.peminjaman.index', compact('peminjaman', 'anggota', 'buku'));
    }

    public function create()
    {
        return redirect()->route('peminjaman.index');
    }

    public function show(Peminjaman $peminjaman)
    {
        return redirect()->route('peminjaman.index');
    }

    public function edit(Peminjaman $peminjaman)
    {
        return redirect()->route('peminjaman.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $buku = Buku::find($request->buku_id);
        
        if ($buku->jumlah_tersedia < 1) {
            return redirect()->route('peminjaman.index')->with('error', 'Buku tidak tersedia');
        }

        DB::transaction(function () use ($request, $buku) {
            $kode = 'PJ-' . date('Ymd') . '-' . str_pad(Peminjaman::count() + 1, 4, '0', STR_PAD_LEFT);
            
            Peminjaman::create([
                'kode_peminjaman' => $kode,
                'anggota_id' => $request->anggota_id,
                'buku_id' => $request->buku_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'Dipinjam',
            ]);

            $buku->decrement('jumlah_tersedia');
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat');
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date',
        ]);

        $peminjaman->update([
            'tanggal_kembali_aktual' => $request->tanggal_kembali,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Tanggal kembali berhasil diperbarui');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            if (in_array($peminjaman->status, ['Dipinjam', 'Terlambat'], true)) {
                $peminjaman->buku?->increment('jumlah_tersedia');
            }

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}