<nav class="bg-white border-b border-gray-200 p-4 flex justify-between items-center">
    <!-- Logo / Judul -->
    <div class="flex items-center space-x-6">
        <a href="{{ route('dashboard') }}" class="font-bold text-lg text-blue-600 hover:text-blue-800">
            🧭 Lab Peminjaman
        </a>

        <!-- Menu Navigasi -->
        @auth
            <a href="{{ route('dashboard') }}" 
                class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('dashboard') ? 'text-blue-600 font-semibold' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('peminjaman.index') }}" 
                class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('peminjaman.*') ? 'text-blue-600 font-semibold' : '' }}">
                Peminjaman
            </a>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('barang.index') }}" 
                    class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('barang.*') ? 'text-blue-600 font-semibold' : '' }}">
                    Kelola Barang
                </a>
                <a href="{{ route('admin.users') }}" 
                    class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('admin.users') ? 'text-blue-600 font-semibold' : '' }}">
                    Kelola User
                </a>
            @endif
        @endauth
    </div>

    <!-- Bagian Kanan (User Info + Logout) -->
    <div class="flex space-x-4 items-center">
        @auth
            <span class="text-gray-600">👤 {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700 font-medium">
                    Logout
                </button>
            </form>
        @endauth
    </div>
</nav>
