<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - CineJoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #FEF9F0; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="w-64 bg-white rounded-r-[3rem] shadow-sm flex flex-col p-8 z-20">
        <div class="mb-12"><h1 class="text-2xl font-bold text-[#2D1B2E] text-center">CineJoy</h1></div>
        <nav class="flex-1 space-y-4">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 bg-[#D1C6E6] text-[#2D1B2E] px-6 py-3 rounded-2xl font-bold transition shadow-sm">
                <i class="fa-solid fa-clapperboard"></i><span>Katalog Film</span>
            </a>
            <a href="{{ route('bookings.index') }}" class="flex items-center space-x-4 text-gray-500 hover:bg-gray-100 px-6 py-3 rounded-2xl transition">
                <i class="fa-solid fa-ticket"></i><span>My Bookings</span>
            </a>
            <a href="{{ route('profile') }}" class="flex items-center space-x-4 text-gray-500 hover:bg-gray-100 px-6 py-3 rounded-2xl transition">
                <i class="fa-solid fa-user"></i><span>Profile</span>
            </a>
        </nav>
        <div class="mt-auto">
            <form action="{{ route('logout') }}" method="POST">@csrf
                <button type="submit" class="flex items-center space-x-3 text-gray-700 bg-white border border-gray-200 px-6 py-2 rounded-full hover:bg-red-50 transition w-full">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-10 flex items-center justify-center">
        <div class="max-w-5xl w-full bg-white rounded-[3.5rem] shadow-sm overflow-hidden flex flex-col md:flex-row min-h-[500px]">
            <div class="md:w-1/2 relative">
                <img src="{{ $movie->poster_url }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-8 md:hidden">
                    <h2 class="text-white text-3xl font-bold">{{ $movie->title }}</h2>
                </div>
            </div>

            <div class="md:w-1/2 p-12 flex flex-col justify-center">
                <div class="mb-6">
                    <span class="bg-[#BBE2D0] text-[#2D1B2E] text-[10px] font-bold px-4 py-1.5 rounded-full uppercase tracking-widest">
                        {{ $movie->genre }}
                    </span>
                </div>

                

                <h2 class="text-4xl font-bold text-[#2D1B2E] mb-4">{{ $movie->title }}</h2>
                
                <div class="flex items-center space-x-4 mb-6 text-yellow-400">
                    <div class="flex text-xs">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <span class="text-gray-400 text-sm font-bold">4.9 Rating</span>
                </div>

                <p class="text-gray-500 leading-relaxed mb-8 text-sm">
                    {{ $movie->description }}
                </p>

                <div class="border-t border-gray-100 pt-8 flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Harga Tiket</p>
                        <p class="text-2xl font-bold text-[#2D1B2E]">Rp {{ number_format($movie->price, 0, ',', '.') }}</p>
                    </div>
                    
                    <a href="{{ route('bookings.index') }}" 
                       class="bg-[#D1C6E6] hover:bg-[#bbaed6] text-[#2D1B2E] font-bold px-8 py-4 rounded-2xl shadow-lg transition duration-300">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>