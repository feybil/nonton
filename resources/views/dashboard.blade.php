<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - CineJoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #FEF9F0; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR  -->
    <aside class="w-64 bg-white rounded-r-[3rem] shadow-sm flex flex-col p-8 z-20">
        <h1 class="text-2xl font-bold text-[#2D1B2E] text-center mb-12">CineJoy</h1>
        <nav class="flex-1 space-y-4">
            <!-- Katalog Film -->
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 {{ request()->routeIs('dashboard') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-clapperboard"></i> <span>Katalog Film</span>
            </a>

            <!-- Menu Pesan Tiket -->
            <a href="{{ route('bookings.index') }}" class="flex items-center space-x-4 {{ request()->routeIs('bookings.index') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-ticket"></i> <span>Pesan Tiket</span>
            </a>

            <!-- Menu Riwayat (Hanya untuk Customer) -->
            @if(Auth::user()->role === 'user')
            <a href="{{ route('bookings.history') }}" class="flex items-center space-x-4 {{ request()->routeIs('bookings.history') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span>
            </a>
            @endif

            <!-- PROFILE-->
            <a href="{{ route('profile') }}" class="flex items-center space-x-4 {{ request()->routeIs('profile') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-user"></i> <span>Profile</span>
            </a>

            <!-- ADMIN MENU -->
            @if(Auth::user()->isAdmin())
            <div class="pt-4 border-t border-gray-100 mt-4">
                <p class="text-[10px] font-bold text-gray-400 mb-2 px-6 uppercase tracking-wider">Admin Menu</p>
                <a href="{{ route('movies.manage') }}" class="flex items-center space-x-4 {{ request()->routeIs('movies.manage') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
                    <i class="fa-solid fa-plus"></i> <span>Kelola Film</span>
                </a>
                <a href="{{ route('admin.report') }}" class="flex items-center space-x-4 {{ request()->routeIs('admin.report') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
                    <i class="fa-solid fa-chart-line"></i> <span>Laporan Admin</span>
                </a>
            </div>
            @endif
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="flex items-center space-x-3 text-gray-700 bg-white border border-gray-100 px-6 py-2 rounded-full hover:bg-red-50 w-full transition font-bold">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
            </button>
        </form>
    </aside>

    <!-- KONTEN UTAMA DASHBOARD -->
    <main class="flex-1 overflow-y-auto p-10">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold text-[#2D1B2E]">Halo, {{ Auth::user()->name }}! ✨</h2>
            <!-- Fitur Search -->
            <form action="{{ route('dashboard') }}" method="GET" class="relative">
                <input type="text" name="search" placeholder="Cari film favoritmu..." value="{{ request('search') }}" class="bg-white px-6 py-3 rounded-full w-80 shadow-sm outline-none focus:ring-2 focus:ring-[#D1C6E6] transition">
                <button type="submit" class="absolute right-4 top-3 text-gray-400"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>

        <!-- DAFTAR FILM -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($movies as $movie)
            <div class="group bg-white p-4 rounded-[2.5rem] shadow-sm hover:shadow-xl transition duration-500">
                <div class="overflow-hidden rounded-[2rem] mb-4 h-72">
                    <img src="{{ $movie->poster_url }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                </div>
                <div class="px-2">
                    <h4 class="font-bold text-[#2D1B2E] truncate">{{ $movie->title }}</h4>
                    <p class="text-xs text-gray-400 mb-4">{{ $movie->genre }}</p>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-[#2D1B2E]">Rp {{ number_format($movie->price, 0, ',', '.') }}</span>
                        <a href="{{ route('movie.detail', $movie->id) }}" class="bg-[#BBE2D0] p-3 rounded-xl text-[#2D1B2E] hover:bg-[#a3d4bd] transition shadow-sm">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-4 py-20 text-center bg-white rounded-[3rem] shadow-sm italic text-gray-400">
                Maaf, film yang kamu cari tidak ditemukan.
            </div>
            @endforelse
        </div>
    </main>

</body>
</html>