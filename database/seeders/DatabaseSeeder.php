<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Admin
        $this->call(AdminSeeder::class);

        // Seed Kelas
        $kelasData = [
            ['nama_kelas' => 'X IPA 1', 'tingkat' => 'X'],
            ['nama_kelas' => 'X IPA 2', 'tingkat' => 'X'],
            ['nama_kelas' => 'X IPS 1', 'tingkat' => 'X'],
            ['nama_kelas' => 'XI IPA 1', 'tingkat' => 'XI'],
            ['nama_kelas' => 'XI IPS 1', 'tingkat' => 'XI'],
            ['nama_kelas' => 'XII IPA 1', 'tingkat' => 'XII'],
            ['nama_kelas' => 'XII IPS 1', 'tingkat' => 'XII'],
        ];

        $kelasIds = [];
        foreach ($kelasData as $kelas) {
            $kelasIds[] = Kelas::create($kelas)->id;
        }

        // Seed Buku
        $bukuData = [
            ['kode_buku' => 'B001', 'judul' => 'Matematika untuk SMA', 'penulis' => 'Sri Kuntjoro', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2020, 'isbn' => '978-602-00-0001-1', 'kategori' => 'Pendidikan', 'jumlah' => 10, 'jumlah_tersedia' => 10],
            ['kode_buku' => 'B002', 'judul' => 'Fisika SMA', 'penulis' => 'Kanginan', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2019, 'isbn' => '978-602-00-0002-8', 'kategori' => 'Pendidikan', 'jumlah' => 8, 'jumlah_tersedia' => 8],
            ['kode_buku' => 'B003', 'judul' => 'Kimia Organik', 'penulis' => 'Michael', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2021, 'isbn' => '978-602-00-0003-5', 'kategori' => 'Sains', 'jumlah' => 5, 'jumlah_tersedia' => 5],
            ['kode_buku' => 'B004', 'judul' => 'Sejarah Indonesia', 'penulis' => 'Siti', 'penerbit' => 'Kemendikbud', 'tahun_terbit' => 2020, 'isbn' => '978-602-00-0004-2', 'kategori' => 'Sejarah', 'jumlah' => 12, 'jumlah_tersedia' => 12],
            ['kode_buku' => 'B005', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Budaya', 'tahun_terbit' => 2005, 'isbn' => '978-979-22-0001-0', 'kategori' => 'Sastra', 'jumlah' => 15, 'jumlah_tersedia' => 15],
            ['kode_buku' => 'B006', 'judul' => 'Pendidikan Agama Islam', 'penulis' => 'M. Quraish', 'penerbit' => 'Kalam', 'tahun_terbit' => 2018, 'isbn' => '978-602-00-0005-9', 'kategori' => 'Agama', 'jumlah' => 20, 'jumlah_tersedia' => 20],
        ];

        foreach ($bukuData as $buku) {
            Buku::create($buku);
        }

        // Seed Anggota
        $anggotaData = [
            ['kode_anggota' => 'A001', 'nama' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Merdeka No. 10', 'no_telp' => '081234567890', 'kelas_index' => 0, 'tanggal_daftar' => '2024-01-15', 'status' => 'Aktif'],
            ['kode_anggota' => 'A002', 'nama' => 'Siti Aminah', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Sudirman No. 25', 'no_telp' => '081234567891', 'kelas_index' => 1, 'tanggal_daftar' => '2024-01-16', 'status' => 'Aktif'],
            ['kode_anggota' => 'A003', 'nama' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Thamrin No. 5', 'no_telp' => '081234567892', 'kelas_index' => 3, 'tanggal_daftar' => '2024-01-17', 'status' => 'Aktif'],
            ['kode_anggota' => 'A004', 'nama' => 'Dewi Lestari', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Asia Afrika No. 15', 'no_telp' => '081234567893', 'kelas_index' => 4, 'tanggal_daftar' => '2024-01-18', 'status' => 'Aktif'],
            ['kode_anggota' => 'A005', 'nama' => 'Rendi Kurniawan', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Gatot Subroto No. 30', 'no_telp' => '081234567894', 'kelas_index' => 5, 'tanggal_daftar' => '2024-01-19', 'status' => 'Aktif'],
        ];

        foreach ($anggotaData as $anggota) {
            $kelasIndex = $anggota['kelas_index'];
            unset($anggota['kelas_index']);
            $anggota['kelas_id'] = $kelasIds[$kelasIndex];
            Anggota::create($anggota);
        }
    }
}