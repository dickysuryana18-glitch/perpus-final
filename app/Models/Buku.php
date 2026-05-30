<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'kategori',
        'deskripsi',
        'jumlah',
        'jumlah_tersedia',
        'cover',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'jumlah' => 'integer',
        'jumlah_tersedia' => 'integer',
    ];

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}