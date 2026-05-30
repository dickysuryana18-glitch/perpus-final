<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $buku = $query->get();
        $kategori = ['Pendidikan', 'Sastra', 'Sains', 'Sejarah', 'Agama'];

        return view('pages.buku.index', compact('buku', 'kategori'));
    }

    public function create()
    {
        return redirect()->route('buku.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku' => 'required|string|unique:buku,kode_buku',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'nullable|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
        ]);

        $data = $request->all();
        $data['jumlah_tersedia'] = $request->jumlah;

        Buku::create($data);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kode_buku' => 'required|string|unique:buku,kode_buku,' . $buku->id,
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'nullable|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
        ]);

        $data = $request->all();
        $selisih = $request->jumlah - $buku->jumlah;
        $data['jumlah_tersedia'] = $buku->jumlah_tersedia + $selisih;

        $buku->update($data);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function edit(Buku $buku)
    {
        return response()->json($buku);
    }

    public function show(Buku $buku)
    {
        return redirect()->route('buku.index');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}