<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Admin - CineJoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #FEF9F0; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR-->
    <aside class="w-64 bg-white rounded-r-[3rem] shadow-sm flex flex-col p-8 z-20">
        <h1 class="text-2xl font-bold text-[#2D1B2E] text-center mb-12">CineJoy</h1>
        <nav class="flex-1 space-y-4">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 {{ request()->routeIs('dashboard') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold">
                <i class="fa-solid fa-clapperboard"></i> <span>Katalog Film</span>
            </a>
            <a href="{{ route('bookings.index') }}" class="flex items-center space-x-4 {{ request()->routeIs('bookings.index') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold">
                <i class="fa-solid fa-ticket"></i> <span>Pesan Tiket</span>
            </a>
            <a href="{{ route('profile') }}" class="flex items-center space-x-4 {{ request()->routeIs('profile') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold">
                <i class="fa-solid fa-user"></i> <span>Profile</span>
            </a>
            
            @if(Auth::user()->role === 'admin')
            <div class="pt-4 border-t border-gray-100 mt-4 text-[10px] font-bold text-gray-400 px-6">ADMIN MENU</div>
            <a href="{{ route('movies.manage') }}" class="flex items-center space-x-4 {{ request()->routeIs('movies.manage') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-plus"></i> <span>Kelola Film</span>
            </a>
            <a href="{{ route('admin.report') }}" class="flex items-center space-x-4 {{ request()->routeIs('admin.report') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-chart-line"></i> <span>Laporan Admin</span>
            </a>
            @endif
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="flex items-center space-x-3 text-gray-700 bg-white border border-gray-100 px-6 py-2 rounded-full w-full font-bold transition">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
            </button>
        </form>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold text-[#2D1B2E]">Laporan Riwayat Transaksi 📊</h2>
            
            <div class="flex space-x-4">
                <!-- PENYEMPURNAAN LINK PDF: Membawa data filter -->
                <a href="{{ route('admin.report.pdf', request()->query()) }}" class="bg-[#D1C6E6] px-6 py-3 rounded-2xl font-bold text-sm shadow-sm hover:shadow-md transition">
                    <i class="fa-solid fa-file-pdf mr-2"></i> Cetak PDF
                </a>
                <!-- PENYEMPURNAAN LINK EXCEL: Membawa data filter -->
                <a href="{{ route('admin.export', request()->query()) }}" class="bg-[#BBE2D0] px-6 py-3 rounded-2xl font-bold text-sm shadow-sm hover:shadow-md transition">
                    <i class="fa-solid fa-file-excel mr-2"></i> Export Excel
                </a>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="grid grid-cols-2 gap-8 mb-10">
            <div class="bg-white p-8 rounded-[3rem] shadow-sm">
                <p class="text-xs text-gray-400 font-bold uppercase">Total Pendapatan</p>
                <h3 class="text-2xl font-bold text-[#2D1B2E]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-white p-8 rounded-[3rem] shadow-sm">
                <p class="text-xs text-gray-400 font-bold uppercase">Tiket Terjual</p>
                <h3 class="text-2xl font-bold text-[#2D1B2E]">{{ $totalTickets }} Tiket</h3>
            </div>
        </div>

        <!-- FILTER & SEARCHING -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm mb-10">
            <form action="{{ route('admin.report') }}" method="GET" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block">Cari Transaksi</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama User atau Judul Film..." 
                        class="w-full bg-[#FDF7ED] border-none text-sm rounded-full px-6 py-3 focus:ring-2 focus:ring-[#D1C6E6] outline-none">
                </div>

                <div class="w-48">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" 
                        class="w-full bg-[#FDF7ED] border-none text-sm rounded-full px-6 py-3 focus:ring-2 focus:ring-[#D1C6E6] outline-none text-gray-500">
                </div>

                <div class="w-48">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-4 mb-1 block">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" 
                        class="w-full bg-[#FDF7ED] border-none text-sm rounded-full px-6 py-3 focus:ring-2 focus:ring-[#D1C6E6] outline-none text-gray-500">
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="bg-[#2D1B2E] text-white px-8 py-3 rounded-full font-bold text-sm hover:bg-black transition shadow-sm">
                        <i class="fa-solid fa-magnifying-glass mr-2"></i> Filter
                    </button>
                    
                    @if(request()->anyFilled(['search', 'start_date', 'end_date']))
                        <a href="{{ route('admin.report') }}" class="bg-gray-100 text-gray-500 px-6 py-3 rounded-full font-bold text-sm hover:bg-gray-200 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- TABEL RIWAYAT -->
        <div class="bg-white p-10 rounded-[3.5rem] shadow-sm">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs text-gray-400 uppercase border-b border-gray-100">
                        <th class="pb-4 px-2">ID</th>
                        <th class="pb-4">Nama Pelanggan</th>
                        <th class="pb-4">Judul Film</th>
                        <th class="pb-4 text-center">Kursi</th>
                        <th class="pb-4">Total Harga</th>
                        <th class="pb-4">Metode</th>
                        <th class="pb-4 text-right">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="py-6 font-bold text-xs text-gray-400 px-2">#{{ $booking->id }}</td>
                        <td class="font-bold text-[#2D1B2E]">{{ $booking->user->name }}</td>
                        <td>{{ $booking->movie->title }}</td>
                        <td class="text-center font-bold">{{ $booking->seats }}</td>
                        <td class="font-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="uppercase text-[10px] font-bold text-gray-400">{{ $booking->payment_method }}</td>
                        <td class="text-right text-xs text-gray-400">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($bookings->isEmpty())
                <div class="text-center py-10 text-gray-400">
                    <i class="fa-solid fa-inbox text-4xl mb-3 block"></i>
                    Tidak ada transaksi ditemukan.
                </div>
            @endif
        </div>
    </main>
</body>
</html>