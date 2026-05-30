<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital') - Sekolah AI Indonesia</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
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
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a></li>
                    <li><a href="{{ route('kelas.index') }}" class="{{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                        <i class="fas fa-school"></i> <span>Data Kelas</span>
                    </a></li>
                    <li><a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
                        <i class="fas fa-database"></i> <span>Master Data</span>
                    </a></li>
                    <li><a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> <span>Data Anggota</span>
                    </a></li>
                    <li><a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                        <i class="fas fa-exchange-alt"></i> <span>Transaksi</span>
                    </a></li>
                    <li><a href="{{ route('pengembalian.index') }}" class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                        <i class="fas fa-undo"></i> <span>Pengembalian Buku</span>
                    </a></li>
                    <li><a href="{{ route('denda.index') }}" class="{{ request()->routeIs('denda.*') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-wave"></i> <span>Denda</span>
                    </a></li>
                    <li><a href="{{ route('pengembalian-akhir.index') }}" class="{{ request()->routeIs('pengembalian-akhir.*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-check"></i> <span>Pengembalian Akhir</span>
                    </a></li>
                    <li><a href="{{ route('anggota.kartu.index') }}" class="{{ request()->routeIs('anggota.kartu.*') ? 'active' : '' }}">
                        <i class="fas fa-id-card"></i> <span>Kartu Anggota</span>
                    </a></li>
                    <li><a href="{{ route('riwayat.index') }}" class="{{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                        <i class="fas fa-history"></i> <span>Riwayat Peminjaman</span>
                    </a></li>
                    <li><a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i> <span>Laporan</span>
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
                    <h2 id="page-title">@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="header-actions">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span>Admin</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <!-- Content Pages -->
            <div class="content-wrapper">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Modal Template -->
    @yield('modal')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/layout.js') }}"></script>
    @stack('scripts')
</body>
</html>