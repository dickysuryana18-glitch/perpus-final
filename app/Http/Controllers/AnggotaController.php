<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kelas;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::with('kelas');

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('kode_anggota', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $anggota = $query->get();
        $kelas = Kelas::all();

        return view('pages.anggota.index', compact('anggota', 'kelas'));
    }

    public function create()
    {
        return redirect()->route('anggota.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_anggota' => 'required|string|unique:anggota,kode_anggota',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_daftar' => 'required|date',
        ]);

        $data = $request->all();
        $data['status'] = 'Aktif';

        Anggota::create($data);
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'kode_anggota' => 'required|string|unique:anggota,kode_anggota,' . $anggota->id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_daftar' => 'required|date',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $anggota->update($request->all());
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus');
    }

    public function edit(Anggota $anggota)
    {
        return response()->json($anggota);
    }

    public function show(Anggota $anggota)
    {
        return redirect()->route('anggota.index');
    }

    public function kartu(Anggota $anggota = null)
    {
        if (!$anggota && request()->filled('anggota_id')) {
            $anggota = Anggota::with('kelas')->find(request()->integer('anggota_id'));
        }

        return view('pages.anggota.kartu', compact('anggota'));
    }
}