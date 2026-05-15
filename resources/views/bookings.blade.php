<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Tiket - CineJoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #FEF9F0; }
        .seat-item.active { background-color: #D1C6E6 !important; transform: scale(1.1); box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
        .seat-item.sold { background-color: #E5E7EB !important; color: #9CA3AF !important; cursor: not-allowed !important; pointer-events: none; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- SIDEBAR -->
    <aside class="w-64 bg-white rounded-r-[3rem] shadow-sm flex flex-col p-8 z-20">
        <h1 class="text-2xl font-bold text-[#2D1B2E] text-center mb-12">CineJoy</h1>
        <nav class="flex-1 space-y-4">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 {{ request()->routeIs('dashboard') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-clapperboard"></i> <span>Katalog Film</span></a>
            <a href="{{ route('bookings.index') }}" class="flex items-center space-x-4 {{ request()->routeIs('bookings.index') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-ticket"></i> <span>Pesan Tiket</span></a>
            @if(Auth::user()->role === 'user')
            <a href="{{ route('bookings.history') }}" class="flex items-center space-x-4 {{ request()->routeIs('bookings.history') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span></a>
            @endif
            <a href="{{ route('profile') }}" class="flex items-center space-x-4 {{ request()->routeIs('profile') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-user"></i> <span>Profile</span></a>
            @if(Auth::user()->isAdmin())
            <div class="pt-4 border-t border-gray-100 mt-4 text-[10px] font-bold text-gray-400 px-6 uppercase tracking-wider">{{ Auth::user()->role === 'owner' ? 'OWNER MENU' : 'ADMIN MENU' }}</div>
            <a href="{{ route('movies.manage') }}" class="flex items-center space-x-4 {{ request()->routeIs('movies.manage') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-plus"></i> <span>Kelola Film</span></a>
            <a href="{{ route('admin.report') }}" class="flex items-center space-x-4 {{ request()->routeIs('admin.report') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition"><i class="fa-solid fa-chart-line"></i> <span>Laporan Keuangan</span></a>
            @endif
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-auto">@csrf<button type="submit" class="flex items-center space-x-3 text-gray-700 bg-white border border-gray-100 px-6 py-2 rounded-full w-full font-bold transition hover:bg-red-50"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></button></form>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        @if(session('error')) <div class="bg-red-100 text-red-700 px-6 py-4 rounded-3xl mb-8 font-bold flex items-center shadow-sm"><i class="fa-solid fa-circle-exclamation mr-3"></i>{{ session('error') }}</div> @endif
        <h2 class="text-3xl font-bold text-[#2D1B2E] mb-8">Reservasi Tiket ✨</h2>
        
        <form id="bookingForm" action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- PANEL KIRI: PILIH KURSI & LAYAR -->
                <div class="lg:col-span-2 bg-white p-8 rounded-[3.5rem] shadow-sm">
                    <h3 class="font-bold text-xl mb-6 text-[#2D1B2E]">Pilih Jadwal & Kursi</h3>
                    
                    <!-- DROPDOWN FILM & JAM TAYANG -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
                        <select name="movie_id" id="movie_id" class="w-full bg-[#FDF7ED] p-4 rounded-2xl border-none outline-none font-bold text-[#2D1B2E]" onchange="updateSeats()">
                            @foreach($movies as $movie)
                                <option value="{{ $movie->id }}" data-price="{{ $movie->price }}">{{ $movie->title }}</option>
                            @endforeach
                        </select>
                        
                        <select name="showtime" id="showtime" class="w-full bg-[#FDF7ED] p-4 rounded-2xl border-none outline-none font-bold text-[#2D1B2E]" onchange="updateSeats()">
                            <option value="10:00">Jam 10:00 WIB</option>
                            <option value="13:00" selected>Jam 13:00 WIB</option>
                            <option value="16:00">Jam 16:00 WIB</option>
                            <option value="19:00">Jam 19:00 WIB</option>
                        </select>
                    </div>

                    <!-- LAYAR BIOSKOP -->
                    <div class="mb-12 text-center flex flex-col items-center">
                        <div class="w-4/5 h-8 border-t-8 border-[#D1C6E6] rounded-t-[50%] shadow-[0_-15px_20px_-10px_rgba(209,198,230,0.4)]"></div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mt-1">Layar Bioskop</p>
                    </div>

                    <!-- GRID KURSI -->
                    <div class="grid grid-cols-8 gap-3 mx-auto w-fit" id="seat-map">
                        @for($i=1; $i<=40; $i++)
                        <div id="seat-S{{$i}}" onclick="toggle(this, 'S{{$i}}')" class="seat-item w-10 h-10 bg-[#BBE2D0] rounded-xl flex items-center justify-center text-[10px] font-bold text-[#2D1B2E] cursor-pointer transition shadow-sm hover:bg-[#D1C6E6]">S{{$i}}</div>
                        @endfor
                    </div>
                    
                    <div class="flex justify-center space-x-6 mt-10">
                        <div class="flex items-center space-x-2"><div class="w-4 h-4 bg-[#BBE2D0] rounded"></div><span class="text-[10px] font-bold text-gray-400 uppercase">Tersedia</span></div>
                        <div class="flex items-center space-x-2"><div class="w-4 h-4 bg-[#D1C6E6] rounded"></div><span class="text-[10px] font-bold text-gray-400 uppercase">Dipilih</span></div>
                        <div class="flex items-center space-x-2"><div class="w-4 h-4 bg-gray-200 rounded"></div><span class="text-[10px] font-bold text-gray-400 uppercase">Terjual</span></div>
                    </div>
                </div>

                <!-- PANEL KANAN: PEMBAYARAN -->
                <div class="bg-white p-8 rounded-[3.5rem] shadow-sm flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-[#2D1B2E] mb-6 uppercase text-[10px] tracking-widest text-gray-400">Ringkasan</h4>
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-sm"><span class="text-gray-400">Jam:</span><span id="jt" class="font-bold text-[#2D1B2E]">13:00 WIB</span></div>
                            <div class="flex justify-between text-sm"><span class="text-gray-400">Kursi:</span><span id="st" class="font-bold text-[#2D1B2E]">-</span><input type="hidden" name="seats" id="si"></div>
                            <div class="flex justify-between items-center border-t border-gray-100 pt-4"><span class="text-gray-400">Total:</span><span id="pt" class="text-2xl font-bold text-[#2D1B2E]">Rp 0</span><input type="hidden" name="total_price" id="pi"></div>
                        </div>
                        <label class="text-[10px] font-bold text-gray-400 mb-2 uppercase tracking-widest block">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full bg-[#FDF7ED] p-4 rounded-2xl border-none font-bold outline-none mb-6 text-[#2D1B2E]" required>
                            <option value="Tunai/Kasir">Tunai (Kasir)</option>
                            <option value="QRIS">QRIS / E-Wallet</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-[#D1C6E6] text-[#2D1B2E] font-bold py-4 rounded-2xl shadow-lg transition hover:shadow-xl active:scale-95">Bayar & Konfirmasi</button>
                </div>
            </div>
        </form>
    </main>

    <script>
        const bookedData = @json($bookedData ?? []); 
        let s = []; 

        function updateSeats() {
            const movieSelect = document.getElementById('movie_id');
            const showtimeSelect = document.getElementById('showtime');
            if(movieSelect.selectedIndex === -1 || showtimeSelect.selectedIndex === -1) return;
            
            const movieId = movieSelect.value;
            const showtime = showtimeSelect.value;
            
            // Ambil data kursi yang cocok dengan Film DAN Jam yang dipilih
            let soldSeats = [];
            if(bookedData[movieId] && bookedData[movieId][showtime]) {
                soldSeats = bookedData[movieId][showtime];
            }

            document.querySelectorAll('.seat-item').forEach(el => {
                el.classList.remove('sold', 'active');
            });

            soldSeats.forEach(seatId => {
                const el = document.getElementById('seat-' + seatId);
                if(el) { el.classList.add('sold'); }
            });

            s = []; 
            updateSummary();
        }

        function toggle(el, id) {
            if(el.classList.contains('sold')) return; 
            el.classList.toggle('active');
            if(s.includes(id)) { s = s.filter(x => x !== id); } else { s.push(id); }
            updateSummary();
        }

        function updateSummary() {
            document.getElementById('st').innerText = s.join(', ') || '-';
            document.getElementById('si').value = s.join(', ');
            
            const movieSelect = document.getElementById('movie_id');
            const price = movieSelect.options[movieSelect.selectedIndex].getAttribute('data-price');
            const total = s.length * price;
            
            const showtimeSelect = document.getElementById('showtime');
            document.getElementById('jt').innerText = showtimeSelect.options[showtimeSelect.selectedIndex].text;

            document.getElementById('pt').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('pi').value = total;
        }

        window.onload = () => { updateSeats(); };
    </script>
</body>
</html>