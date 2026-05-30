<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('tanggal_awal') && $request->tanggal_awal) {
            $query->where('tanggal_pinjam', '>=', $request->tanggal_awal);
        }

        if ($request->has('tanggal_akhir') && $request->tanggal_akhir) {
            $query->where('tanggal_pinjam', '<=', $request->tanggal_akhir);
        }

        $riwayat = $query->orderBy('created_at', 'desc')->get();

        return view('pages.riwayat.index', compact('riwayat'));
    }
}