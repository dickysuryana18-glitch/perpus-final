<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Sekolah AI Indonesia</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Main Application (langsung tampil tanpa login) -->
    <div id="app-container" class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-book-reader"></i>
                    <span>Perpustakaan Digital</span>
                </div>
                <button class="sidebar-close" id="sidebar-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="#" data-page="dashboard" class="active">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a></li>
                    <li><a href="#" data-page="kelas">
                        <i class="fas fa-school"></i> <span>Data Kelas</span>
                    </a></li>
                    <li class="nav-dropdown">
                        <a href="#" class="nav-dropdown-toggle">
                            <i class="fas fa-database"></i> <span>Master Data</span> <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="nav-dropdown-menu">
                            <li><a href="#" data-page="buku">
                                <i class="fas fa-book"></i> <span>Data Buku</span>
                            </a></li>
                            <li><a href="#" data-page="anggota">
                                <i class="fas fa-users"></i> <span>Data Anggota</span>
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-dropdown">
                        <a href="#" class="nav-dropdown-toggle">
                            <i class="fas fa-exchange-alt"></i> <span>Transaksi</span> <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="nav-dropdown-menu">
                            <li><a href="#" data-page="peminjaman">
                                <i class="fas fa-hand-holding"></i> <span>Peminjaman Buku</span>
                            </a></li>
                            <li><a href="#" data-page="pengembalian">
                                <i class="fas fa-undo"></i> <span>Pengembalian Buku</span>
                            </a></li>
                        </ul>
                    </li>
                    <li><a href="#" data-page="kartu-anggota">
                        <i class="fas fa-id-card"></i> <span>Kartu Anggota</span>
                    </a></li>
                    <li><a href="#" data-page="riwayat">
                        <i class="fas fa-history"></i> <span>Riwayat Peminjaman</span>
                    </a></li>
                    <li><a href="#" data-page="laporan">
                        <i class="fas fa-chart-bar"></i> <span>Laporan</span>
                    </a></li>
                    <li><a href="#" data-page="pengaturan">
                        <i class="fas fa-cog"></i> <span>Pengaturan</span>
                    </a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="top-header">
                <button class="menu-toggle" id="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="header-title">
                    <h2 id="page-title">Dashboard</h2>
                </div>
                <div class="header-actions">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span>Admin</span>
                    </div>
                    <button class="btn btn-logout" id="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </div>
            </header>

            <!-- Content Pages -->
            <div class="content-wrapper">
                <!-- Dashboard Page -->
                <div id="page-dashboard" class="page active">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #3498db;">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-info">
                                <h3 id="total-buku">0</h3>
                                <p>Total Buku</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #27ae60;">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3 id="total-anggota">0</h3>
                                <p>Total Anggota</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #f39c12;">
                                <i class="fas fa-hand-holding"></i>
                            </div>
                            <div class="stat-info">
                                <h3 id="buku-dipinjam">0</h3>
                                <p>Buku Dipinjam</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #e74c3c;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-info">
                                <h3 id="buku-terlambat">0</h3>
                                <p>Buku Terlambat</p>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-grid">
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-clock"></i> Transaksi Terbaru</h3>
                            </div>
                            <div class="card-body">
                                <div class="recent-transactions" id="recent-transactions">
                                    <!-- Dynamic content -->
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
                            </div>
                            <div class="card-body">
                                <div class="quick-actions">
                                    <button class="quick-action-btn" data-page="peminjaman">
                                        <i class="fas fa-plus"></i>
                                        <span>Peminjaman Baru</span>
                                    </button>
                                    <button class="quick-action-btn" data-page="buku">
                                        <i class="fas fa-book"></i>
                                        <span>Tambah Buku</span>
                                    </button>
                                    <button class="quick-action-btn" data-page="anggota">
                                        <i class="fas fa-user-plus"></i>
                                        <span>Tambah Anggota</span>
                                    </button>
                                    <button class="quick-action-btn" data-page="laporan">
                                        <i class="fas fa-file-alt"></i>
                                        <span>Lihat Laporan</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Kelas Page -->
                <div id="page-kelas" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-school"></i> Data Kelas</h3>
                            <button class="btn btn-primary" onclick="openModal('modal-kelas')">
                                <i class="fas fa-plus"></i> Tambah Kelas
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table" id="table-kelas">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Kelas</th>
                                            <th>Tingkat</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Buku Page -->
                <div id="page-buku" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-book"></i> Data Buku</h3>
                            <button class="btn btn-primary" onclick="openModal('modal-buku')">
                                <i class="fas fa-plus"></i> Tambah Buku
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-filters">
                                <input type="text" id="search-buku" placeholder="Cari buku..." class="search-input">
                                <select id="filter-kategori" class="filter-select">
                                    <option value="">Semua Kategori</option>
                                    <option value="Pendidikan">Pendidikan</option>
                                    <option value="Sastra">Sastra</option>
                                    <option value="Sains">Sains</option>
                                    <option value="Sejarah">Sejarah</option>
                                    <option value="Agama">Agama</option>
                                </select>
                            </div>
                            <div class="table-responsive">
                                <table class="data-table" id="table-buku">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Penulis</th>
                                            <th>Penerbit</th>
                                            <th>Tahun</th>
                                            <th>ISBN</th>
                                            <th>Kategori</th>
                                            <th>Jumlah</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Anggota Page -->
                <div id="page-anggota" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-users"></i> Data Anggota</h3>
                            <button class="btn btn-primary" onclick="openModal('modal-anggota')">
                                <i class="fas fa-plus"></i> Tambah Anggota
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-filters">
                                <input type="text" id="search-anggota" placeholder="Cari anggota..." class="search-input">
                                <select id="filter-kelas-anggota" class="filter-select">
                                    <option value="">Semua Kelas</option>
                                    <!-- Dynamic options -->
                                </select>
                            </div>
                            <div class="table-responsive">
                                <table class="data-table" id="table-anggota">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NIS</th>
                                            <th>Nama</th>
                                            <th>Kelas</th>
                                            <th>Alamat</th>
                                            <th>No. HP</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peminjaman Page -->
                <div id="page-peminjaman" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-hand-holding"></i> Peminjaman Buku</h3>
                            <button class="btn btn-primary" onclick="openModal('modal-peminjaman')">
                                <i class="fas fa-plus"></i> Peminjaman Baru
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table" id="table-peminjaman">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode</th>
                                            <th>Buku</th>
                                            <th>Anggota</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengembalian Page -->
                <div id="page-pengembalian" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-undo"></i> Pengembalian Buku</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table" id="table-pengembalian">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode</th>
                                            <th>Buku</th>
                                            <th>Anggota</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu Anggota Page -->
                <div id="page-kartu-anggota" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-id-card"></i> Kartu Anggota</h3>
                            <div class="header-actions">
                                <select id="select-anggota-kartu" class="filter-select">
                                    <option value="">Pilih Anggota</option>
                                    <!-- Dynamic options -->
                                </select>
                                <button class="btn btn-primary" onclick="cetakKartu()">
                                    <i class="fas fa-print"></i> Cetak
                                </button>
                                <button class="btn btn-success" onclick="downloadKartu()">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="kartu-anggota-preview" id="kartu-preview">
                                <div class="kartu-container">
                                    <div class="kartu-header-kartu">
                                        <div class="kartu-logo">
                                            <i class="fas fa-book-reader"></i>
                                        </div>
                                        <div class="kartu-sekolah">
                                            <h4>Sekolah AI Indonesia</h4>
                                            <p>Perpustakaan Digital</p>
                                        </div>
                                    </div>
                                    <div class="kartu-body-kartu">
                                        <div class="kartu-foto">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="kartu-info">
                                            <h3 id="kartu-nama">-</h3>
                                            <p id="kartu-nis">NIS: -</p>
                                            <p id="kartu-kelas">Kelas: -</p>
                                        </div>
                                    </div>
                                    <div class="kartu-footer-kartu">
                                        <div class="kartu-barcode">
                                            <i class="fas fa-barcode"></i>
                                        </div>
                                        <p>Kartu Anggota</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Peminjaman Page -->
                <div id="page-riwayat" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-history"></i> Riwayat Peminjaman</h3>
                            <div class="header-actions">
                                <select id="filter-anggota-riwayat" class="filter-select">
                                    <option value="">Semua Anggota</option>
                                    <!-- Dynamic options -->
                                </select>
                                <button class="btn btn-primary" onclick="cetakRiwayat()">
                                    <i class="fas fa-print"></i> Cetak
                                </button>
                                <button class="btn btn-success" onclick="downloadRiwayat()">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table" id="table-riwayat">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode</th>
                                            <th>Buku</th>
                                            <th>Anggota</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Laporan Page -->
                <div id="page-laporan" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-chart-bar"></i> Laporan</h3>
                        </div>
                        <div class="card-body">
                            <div class="laporan-filters">
                                <div class="form-group">
                                    <label>Jenis Laporan</label>
                                    <select id="jenis-laporan" class="form-control">
                                        <option value="buku">Laporan Buku</option>
                                        <option value="anggota">Laporan Anggota</option>
                                        <option value="peminjaman">Laporan Peminjaman</option>
                                        <option value="pengembalian">Laporan Pengembalian</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" id="tgl-mulai" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" id="tgl-selesai" class="form-control">
                                </div>
                                <div class="form-actions">
                                    <button class="btn btn-primary" onclick="tampilkanLaporan()">
                                        <i class="fas fa-eye"></i> Tampilkan
                                    </button>
                                    <button class="btn btn-primary" onclick="cetakLaporan()">
                                        <i class="fas fa-print"></i> Cetak
                                    </button>
                                    <button class="btn btn-success" onclick="downloadLaporan()">
                                        <i class="fas fa-download"></i> Download
                                    </button>
                                </div>
                            </div>
                            <div class="laporan-content" id="laporan-content">
                                <!-- Dynamic content -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengaturan Page -->
                <div id="page-pengaturan" class="page">
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-cog"></i> Pengaturan</h3>
                        </div>
                        <div class="card-body">
                            <form id="form-pengaturan" class="settings-form">
                                <div class="form-group">
                                    <label>Nama Sekolah</label>
                                    <input type="text" id="nama-sekolah" class="form-control" value="Sekolah AI Indonesia">
                                </div>
                                <div class="form-group">
                                    <label>Nama Perpustakaan</label>
                                    <input type="text" id="nama-perpustakaan" class="form-control" value="Perpustakaan Digital">
                                </div>
                                <div class="form-group">
                                    <label>Maksimal Peminjaman (Hari)</label>
                                    <input type="number" id="max-pinjam" class="form-control" value="7">
                                </div>
                                <div class="form-group">
                                    <label>Maksimal Buku Dipinjam</label>
                                    <input type="number" id="max-buku" class="form-control" value="3">
                                </div>
                                <div class="form-group">
                                    <label>Denda Keterlambatan (per hari)</label>
                                    <input type="number" id="denda-per-hari" class="form-control" value="1000">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Pengaturan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="main-footer">
                <p>&copy; 2026 Perpustakaan Digital - Sekolah AI Indonesia. All rights reserved.</p>
            </footer>
        </main>
    </div>

    <!-- Modals -->
    <!-- Modal Kelas -->
    <div id="modal-kelas" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-kelas-title">Tambah Kelas</h3>
                <button class="modal-close" onclick="closeModal('modal-kelas')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="form-kelas" class="modal-form">
                <input type="hidden" id="kelas-id">
                <div class="form-group">
                    <label>Nama Kelas</label>
                    <input type="text" id="kelas-nama" class="form-control" placeholder="Contoh: XI IPA 1" required>
                </div>
                <div class="form-group">
                    <label>Tingkat</label>
                    <select id="kelas-tingkat" class="form-control" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="X">X (Sepuluh)</option>
                        <option value="XI">XI (Sebelas)</option>
                        <option value="XII">XII (Dua Belas)</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modal-kelas')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Buku -->
    <div id="modal-buku" class="modal">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h3 id="modal-buku-title">Tambah Buku</h3>
                <button class="modal-close" onclick="closeModal('modal-buku')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="form-buku" class="modal-form">
                <input type="hidden" id="buku-id">
                <div class="form-row">
                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" id="buku-judul" class="form-control" placeholder="Judul buku" required>
                    </div>
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" id="buku-penulis" class="form-control" placeholder="Nama penulis" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" id="buku-penerbit" class="form-control" placeholder="Nama penerbit" required>
                    </div>
                    <div class="form-group">
                        <label>Tahun Terbit</label>
                        <input type="number" id="buku-tahun" class="form-control" placeholder="Tahun" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>ISBN</label>
                        <input type="text" id="buku-isbn" class="form-control" placeholder="Nomor ISBN">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select id="buku-kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Pendidikan">Pendidikan</option>
                            <option value="Sastra">Sastra</option>
                            <option value="Sains">Sains</option>
                            <option value="Sejarah">Sejarah</option>
                            <option value="Agama">Agama</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jumlah Eksemplar</label>
                    <input type="number" id="buku-jumlah" class="form-control" placeholder="Jumlah buku" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modal-buku')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Anggota -->
    <div id="modal-anggota" class="modal">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h3 id="modal-anggota-title">Tambah Anggota</h3>
                <button class="modal-close" onclick="closeModal('modal-anggota')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="form-anggota" class="modal-form">
                <input type="hidden" id="anggota-id">
                <div class="form-row">
                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" id="anggota-nis" class="form-control" placeholder="Nomor Induk Siswa" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" id="anggota-nama" class="form-control" placeholder="Nama lengkap" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kelas</label>
                        <select id="anggota-kelas" class="form-control" required>
                            <option value="">Pilih Kelas</option>
                            <!-- Dynamic options -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" id="anggota-hp" class="form-control" placeholder="Nomor HP">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="anggota-alamat" class="form-control" placeholder="Alamat lengkap" rows="3"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modal-anggota')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Peminjaman -->
    <div id="modal-peminjaman" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Peminjaman Baru</h3>
                <button class="modal-close" onclick="closeModal('modal-peminjaman')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="form-peminjaman" class="modal-form">
                <input type="hidden" id="peminjaman-id">
                <div class="form-group">
                    <label>Buku</label>
                    <select id="peminjaman-buku" class="form-control" required>
                        <option value="">Pilih Buku</option>
                        <!-- Dynamic options -->
                    </select>
                </div>
                <div class="form-group">
                    <label>Anggota</label>
                    <select id="peminjaman-anggota" class="form-control" required>
                        <option value="">Pilih Anggota</option>
                        <!-- Dynamic options -->
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Pinjam</label>
                        <input type="date" id="peminjaman-tgl-pinjam" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Kembali</label>
                        <input type="date" id="peminjaman-tgl-kembali" class="form-control" required>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modal-peminjaman')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="modal-konfirmasi" class="modal">
        <div class="modal-content modal-sm">
            <div class="modal-header">
                <h3>Konfirmasi Hapus</h3>
                <button class="modal-close" onclick="closeModal('modal-konfirmasi')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data ini?</p>
                <p class="text-danger"><i class="fas fa-warning"></i> Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-konfirmasi')">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-hapus">Hapus</button>
            </div>
        </div>
    </div>

    <!-- Modal Pengembalian -->
    <div id="modal-pengembalian" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Pengembalian Buku</h3>
                <button class="modal-close" onclick="closeModal('modal-pengembalian')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="pengembalian-info">
                    <p><strong>Buku:</strong> <span id="pengembalian-buku"></span></p>
                    <p><strong>Anggota:</strong> <span id="pengembalian-anggota"></span></p>
                    <p><strong>Tanggal Pinjam:</strong> <span id="pengembalian-tgl-pinjam"></span></p>
                    <p><strong>Tanggal Kembali:</strong> <span id="pengembalian-tgl-kembali"></span></p>
                    <p><strong>Terlambat:</strong> <span id="pengembalian-terlambat" class="text-danger">0 hari</span></p>
                    <p><strong>Denda:</strong> <span id="pengembalian-denda" class="text-danger">Rp 0</span></p>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-pengembalian')">Batal</button>
                <button type="button" class="btn btn-success" id="btn-konfirmasi-kembali">Konfirmasi Pengembalian</button>
            </div>
        </div>
    </div>

    <!-- Print Area (Hidden) -->
    <div id="print-area" style="display: none;"></div>

    <script src="js/app.js"></script>
</body>
</html>