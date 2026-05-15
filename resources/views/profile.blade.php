<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile - CineJoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap'); body { font-family: 'Quicksand', sans-serif; background-color: #FEF9F0; } </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- SIDEBAR (SAMA DENGAN DASHBOARD) -->
    <!-- SIDEBAR: Letakkan di resources/views/ -->
<aside class="w-64 bg-white rounded-r-[3rem] shadow-sm flex flex-col p-8 z-20">
    <h1 class="text-2xl font-bold text-[#2D1B2E] text-center mb-12">CineJoy</h1>
    
    <nav class="flex-1 space-y-4">
        <!-- MENU UMUM: Katalog Film (Admin & Customer Bisa Lihat) -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center space-x-4 {{ request()->routeIs('dashboard') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
            <i class="fa-solid fa-clapperboard"></i> <span>Katalog Film</span>
        </a>

        <!-- MENU KHUSUS PEMBELI (CUSTOMER): Hanya muncul jika role = user -->
        @if(Auth::user()->role === 'user')
        <a href="{{ route('bookings.index') }}" 
           class="flex items-center space-x-4 {{ request()->routeIs('bookings.index') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
            <i class="fa-solid fa-ticket"></i> <span>My Bookings</span>
        </a>
        @endif

        <!-- MENU UMUM: Profile -->
        <a href="{{ route('profile') }}" 
           class="flex items-center space-x-4 {{ request()->routeIs('profile') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
            <i class="fa-solid fa-user"></i> <span>Profile</span>
        </a>

        <!-- MENU KHUSUS ADMIN (KASIR): Hanya muncul jika isAdmin() mengembalikan true -->
        @if(Auth::user()->isAdmin())
        <div class="pt-4 border-t border-gray-100 mt-4">
            <p class="text-[10px] font-bold text-gray-400 mb-2 px-6 uppercase tracking-wider">Admin Menu</p>
            
            <a href="{{ route('movies.manage') }}" 
               class="flex items-center space-x-4 {{ request()->routeIs('movies.manage') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-plus"></i> <span>Kelola Film</span>
            </a>
            
            <a href="{{ route('admin.report') }}" 
               class="flex items-center space-x-4 {{ request()->routeIs('admin.report') ? 'bg-[#D1C6E6]' : 'text-gray-500 hover:bg-gray-100' }} text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-chart-line"></i> <span>Laporan Admin</span>
            </a>
        </div>
        @endif
    </nav>

    <!-- TOMBOL LOGOUT -->
    <form action="{{ route('logout') }}" method="POST" class="mt-auto">
        @csrf
        <button type="submit" class="flex items-center space-x-3 text-gray-700 bg-white border border-gray-100 px-6 py-2 rounded-full hover:bg-red-50 w-full transition font-bold">
            <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
        </button>
    </form>
</aside>

    <main class="flex-1 flex items-center justify-center p-10">
        <div class="bg-white p-12 rounded-[3.5rem] shadow-sm text-center max-w-sm w-full">
            <div class="w-24 h-24 bg-[#D1C6E6] rounded-full mx-auto mb-6 flex items-center justify-center text-3xl font-bold">{{ substr(Auth::user()->name, 0, 1) }}</div>
            <h2 class="text-2xl font-bold">{{ Auth::user()->name }}</h2>
            <p class="text-gray-400 mb-8">{{ Auth::user()->email }}</p>
            <div class="bg-[#FDF7ED] p-6 rounded-3xl flex justify-between items-center">
                <span class="text-sm font-bold">Total Bookings</span>
                <span class="text-2xl font-bold text-[#2D1B2E]">{{ $total }}</span>
            </div>
        </div>
    </main>
</body>
</html>