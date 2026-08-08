<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Sistem Peminjaman Barang')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/unuja-logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="bg-gray-50 text-gray-800 flex">

    <!-- Overlay untuk HP -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden transition-opacity" onclick="toggleSidebar()"></div>

    <!-- ================= SIDEBAR ================= -->
    <aside id="sidebar"
        class="w-64 bg-gradient-to-b from-blue-800 to-blue-700 text-white h-screen fixed left-0 top-0 shadow-lg z-40 overflow-y-auto transform -translate-x-full md:translate-x-0 transition-transform duration-300">

        <!-- Logo -->
        <div class="flex items-center gap-4 px-6 py-6 border-b border-blue-600">
            <img src="{{ asset('images/unuja-logo.png') }}" class="w-14 h-14 rounded-full border-2 border-white shadow">
            <div>
                <h1 class="text-lg font-bold leading-tight">
                    Sistem Lab
                </h1>
                <p class="text-sm opacity-90">
                    Fakultas Kesehatan
                </p>
            </div>
        </div>


        <!-- Menu -->
        @php
            $notifCount = \App\Models\Peminjaman::where('status', 'pending')->count();
        @endphp
        <nav class="flex-1 px-4 py-6 space-y-4 text-sm overflow-y-auto">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
                class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('dashboard') ? 'bg-blue-600 font-semibold' : '' }}">
                🏠 Beranda
            </a>

            @if (Auth::check() && Auth::user()->role === 'admin')
                <!-- ================= DATA LAB ================= -->
                <p class="text-xs uppercase text-blue-200 mt-4 px-2">Manajemen Lab</p>

                <a href="{{ route('ruangan.index') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('ruangan.*') ? 'bg-blue-600 font-semibold' : '' }}">
                    🏢 Ruangan
                </a>

                <a href="{{ route('barang.index') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('barang.*') ? 'bg-blue-600 font-semibold' : '' }}">
                    📦 Barang
                </a>

                <a href="{{ route('peminjaman.index') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('peminjaman.*') ? 'bg-blue-600 font-semibold' : '' }}">
                    📋 Peminjaman
                    <span class="ml-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">
                        {{ $notifCount }}
                    </span>
                </a>

                <a href="{{ route('admin.users') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('admin.users') ? 'bg-blue-600 font-semibold' : '' }}">
                    👥 Manajemen Admin
                </a>

                <a href="{{ route('laporan.index') }}" class="block px-4 py-2 rounded-lg hover:bg-blue-600">
                    🧾 Laporan
                </a>

                <!-- ================= WEBSITE CMS ================= -->
                <p class="text-xs uppercase text-blue-200 mt-6 px-2">Kelola Website</p>

                <a href="{{ route('jadwal.index') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('jadwal.*') ? 'bg-blue-600 font-semibold' : '' }}">
                    📅 Jadwal
                </a>

                <a href="{{ route('berita.index') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('berita.index') ? 'bg-blue-600 font-semibold' : '' }}">
                    📰 Berita
                </a>

                <a href="{{ route('galeri.index') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-blue-600 {{ request()->routeIs('galeri.index') ? 'bg-blue-600 font-semibold' : '' }}">
                    🖼 Galeri
                </a>
            @endif
        </nav>


    </aside>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="ml-0 md:ml-64 flex-1 min-w-0 min-h-screen flex flex-col transition-all duration-300">
        
        <!-- ================= TOP HEADER ================= -->
        <header class="bg-white shadow-sm flex items-center justify-between px-4 py-3 sticky top-0 z-20 border-b w-full">
            <!-- Bagian Kiri -->
            <div class="flex items-center gap-3">
                <!-- Hamburger Menu (Mobile Only) -->
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-gray-900 focus:outline-none p-2 rounded-md bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <!-- Logo & Judul (Mobile Only) -->
                <div class="md:hidden flex items-center gap-2">
                    <img src="{{ asset('images/unuja-logo.png') }}" class="w-8 h-8 rounded-full border border-gray-200">
                    <h1 class="font-bold text-gray-800 text-lg">Sistem Lab</h1>
                </div>
            </div>

            <!-- Bagian Kanan (User Profile) -->
            <div class="flex items-center gap-4">
                @auth
                    <!-- Avatar & Info -->
                    <div class="flex items-center gap-3 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-200">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-inner">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-right pr-2">
                            <p class="text-sm font-bold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 capitalize leading-tight">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-2 sm:px-4 sm:py-2 rounded-lg text-sm font-semibold shadow-sm transition flex items-center gap-2" title="Keluar">
                            <span class="sm:hidden">🚪</span>
                            <span class="hidden sm:inline">🚪 Keluar</span>
                        </button>
                    </form>
                @else
                    <a href="/" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                        ⬅️ Ke Beranda
                    </a>
                @endauth
            </div>
        </header>

        <!-- Inner Content Container -->
        <div class="p-4 md:p-6 flex-1 w-full overflow-x-hidden">
        <!-- Toast -->
        <div id="toast-container" class="fixed top-5 right-5 space-y-3 z-50"></div>

        <!-- Flash Message via SweetAlert2 -->
        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: '{{ session('success') }}',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                });
            </script>
        @endif

        @if (session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: '{{ session('error') }}',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                });
            </script>
        @endif

        <!-- Content -->
        <div class="bg-white rounded-xl shadow-md p-6">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="text-center text-gray-500 text-sm mt-10 border-t pt-4">
            © {{ date('Y') }} Fakultas Kesehatan - Universitas Nurul Jadid<br>
            Sistem Peminjaman Barang Laboratorium
        </footer>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>

</html>
