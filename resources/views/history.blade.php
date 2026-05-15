<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan - CineJoy</title>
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
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 {{ request()->routeIs('dashboard') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-clapperboard"></i> <span>Katalog Film</span>
            </a>
            <a href="{{ route('bookings.index') }}" class="flex items-center space-x-4 {{ request()->routeIs('bookings.index') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-ticket"></i> <span>Pesan Tiket</span>
            </a>
            @if(Auth::user()->role === 'user')
            <a href="{{ route('bookings.history') }}" class="flex items-center space-x-4 {{ request()->routeIs('bookings.history') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span>
            </a>
            @endif
            <a href="{{ route('profile') }}" class="flex items-center space-x-4 {{ request()->routeIs('profile') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-user"></i> <span>Profile</span>
            </a>
            @if(Auth::user()->isAdmin())
            <div class="pt-4 border-t border-gray-100 mt-4 text-[10px] font-bold text-gray-400 px-6">ADMIN MENU</div>
            <a href="{{ route('movies.manage') }}" class="flex items-center space-x-4 {{ request()->routeIs('movies.manage') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-plus"></i> <span>Kelola Film</span></a>
            <a href="{{ route('admin.report') }}" class="flex items-center space-x-4 {{ request()->routeIs('admin.report') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-chart-line"></i> <span>Laporan Admin</span></a>
            @endif
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-auto">@csrf<button type="submit" class="flex items-center space-x-3 text-gray-700 bg-white border border-gray-100 px-6 py-2 rounded-full w-full font-bold transition"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></button></form>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        @if(session('success')) <div class="bg-green-100 text-green-700 px-6 py-4 rounded-3xl mb-8 font-bold">{{ session('success') }}</div> @endif
        <h2 class="text-3xl font-bold text-[#2D1B2E] mb-8">Riwayat Pemesanan Anda 🎬</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($bookings as $booking)
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm flex items-center space-x-6 border border-gray-50 hover:shadow-md transition">
                <img src="{{ $booking->movie->poster_url }}" class="w-24 h-32 rounded-2xl object-cover shadow-sm">
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-2"><h4 class="font-bold text-[#2D1B2E]">{{ $booking->movie->title }}</h4><span class="bg-[#BBE2D0] text-[#2D1B2E] text-[8px] px-3 py-1 rounded-full font-bold uppercase">Lunas</span></div>
                    <div class="space-y-1 text-[10px] text-gray-400">
                        <p>Kursi: <span class="font-bold text-[#2D1B2E]">{{ $booking->seats }}</span></p>
                        <p>Metode: <span class="font-bold text-[#2D1B2E]">{{ $booking->payment_method }}</span></p>
                    </div>
                    <div class="flex justify-between items-center mt-6">
                        <span class="text-lg font-bold text-[#2D1B2E]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        <a href="{{ route('bookings.print', $booking->id) }}" target="_blank" class="text-[#D1C6E6] hover:text-[#2D1B2E] text-2xl transition"><i class="fa-solid fa-print"></i></a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-2 py-20 text-center bg-white rounded-[2.5rem] shadow-sm text-gray-400 italic">Belum ada transaksi pembelian tiket.</div>
            @endforelse
        </div>
    </main>
</body>
</html>