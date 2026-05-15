<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Film - CineJoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #FEF9F0; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR NAVIGASI -->
    <aside class="w-64 bg-white rounded-r-[3rem] shadow-sm flex flex-col p-8 z-20">
        <h1 class="text-2xl font-bold text-[#2D1B2E] text-center mb-12">CineJoy</h1>
        <nav class="flex-1 space-y-4">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 {{ request()->routeIs('dashboard') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-clapperboard"></i> <span>Katalog Film</span>
            </a>
            <!-- ... rute menu lainnya ... -->
            @if(Auth::user()->isAdmin())
            <div class="pt-4 border-t border-gray-100 mt-4 text-[10px] font-bold text-gray-400 px-6">ADMIN MENU</div>
            <a href="{{ route('movies.manage') }}" class="flex items-center space-x-4 {{ request()->routeIs('movies.manage') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-plus"></i> <span>Kelola Film</span>
            </a>
            <a href="{{ route('admin.report') }}" class="flex items-center space-x-4 {{ request()->routeIs('admin.report') ? 'bg-[#D1C6E6]' : 'text-gray-500' }} px-6 py-3 rounded-2xl font-bold transition">
                <i class="fa-solid fa-chart-line"></i> <span>Laporan Admin</span>
            </a>
            @endif
        </nav>
        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST" class="mt-auto">@csrf
            <button type="submit" class="flex items-center space-x-3 text-gray-700 bg-white border border-gray-100 px-6 py-2 rounded-full w-full font-bold transition">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
            </button>
        </form>
    </aside>

    <main class="flex-1 overflow-y-auto p-10">
        <h2 class="text-3xl font-bold text-[#2D1B2E] mb-10">Manajemen Katalog Film</h2>
        <div class="grid grid-cols-12 gap-8">
            
            <!--  Digunakan untuk Tambah dan Edit Film -->
            <div class="col-span-4 bg-white p-8 rounded-[3rem] shadow-sm h-fit">
                <h4 id="form_title" class="font-bold mb-6 text-[#2D1B2E]">Tambah Film Baru</h4>
                <form id="movieForm" action="{{ route('movies.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <!--  Akan diisi otomatis oleh JavaScript menjadi 'PUT' saat mode Edit -->
                    <div id="method_field"></div>
                    <input type="text" name="title" id="title" placeholder="Judul" class="w-full bg-[#FDF7ED] p-3 rounded-2xl outline-none" required>
                    <input type="text" name="genre" id="genre" placeholder="Genre" class="w-full bg-[#FDF7ED] p-3 rounded-2xl outline-none" required>
                    <input type="number" name="price" id="price" placeholder="Harga" class="w-full bg-[#FDF7ED] p-3 rounded-2xl outline-none" required>
                    <input type="text" name="poster_url" id="poster_url" placeholder="URL Poster" class="w-full bg-[#FDF7ED] p-3 rounded-2xl outline-none" required>
                    <textarea name="description" id="description" placeholder="Sinopsis" class="w-full bg-[#FDF7ED] p-3 rounded-2xl outline-none h-24" required></textarea>
                    <button type="submit" id="submit_btn" class="w-full bg-[#BBE2D0] font-bold py-3 rounded-2xl transition shadow-lg">Simpan Film</button>
                    <button type="button" id="cancel_btn" onclick="window.location.reload()" class="hidden w-full text-red-500 font-bold text-sm mt-2">Batal Edit</button>
                </form>
            </div>

            <!-- Menampilkan list film yang sudah ada di database -->
            <div class="col-span-8 bg-white p-8 rounded-[3rem] shadow-sm">
                <table class="w-full text-left text-xs">
                    <thead><tr class="bg-[#D1C6E6] text-[#2D1B2E]"><th class="p-4 rounded-l-2xl">Poster</th><th>Judul</th><th>Harga</th><th class="p-4 rounded-r-2xl text-center">Aksi</th></tr></thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($movies as $movie)
                        <tr>
                            <td class="p-4"><img src="{{ $movie->poster_url }}" class="w-12 h-16 rounded-xl object-cover"></td>
                            <td class="p-4 font-bold text-[#2D1B2E]">{{ $movie->title }}</td>
                            <td class="p-4 text-green-600 font-bold">Rp {{ number_format($movie->price, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center space-x-4">
                                    
                                    <!-- Memicu fungsi JavaScript untuk mengisi form di sebelah kiri -->
                                    <button onclick="editMovie('{{ $movie->id }}', '{{ $movie->title }}', '{{ $movie->genre }}', '{{ $movie->price }}', '{{ $movie->poster_url }}', '{{ addslashes($movie->description) }}')" class="text-blue-500 transition"><i class="fa-solid fa-pen-to-square text-lg"></i></button>
                                    
                                    <!-- Mengirimkan request DELETE ke database -->
                                    <form action="{{ route('movies.destroy', $movie->id) }}" method="POST">@csrf @method('DELETE')<button class="text-red-400 transition"><i class="fa-solid fa-trash-can text-lg"></i></button></form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!--  Mengatur perubahan form dari mode Tambah ke mode Edit secara otomatis -->
    <script>
        function editMovie(id, title, genre, price, poster, desc) {
            document.getElementById('form_title').innerText = "Edit Data Film";
            document.getElementById('submit_btn').innerText = "Simpan Perubahan";
            document.getElementById('submit_btn').className = "w-full bg-[#D1C6E6] font-bold py-3 rounded-2xl transition text-[#2D1B2E]";
            document.getElementById('cancel_btn').classList.remove('hidden');
            
            // Ubah action form ke rute Update
            const form = document.getElementById('movieForm');
            form.action = "/admin/movies/" + id;
            
            // Tambahkan method PUT untuk Laravel
            document.getElementById('method_field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            
            // Isi kolom input dengan data film yang dipilih
            document.getElementById('title').value = title;
            document.getElementById('genre').value = genre;
            document.getElementById('price').value = price;
            document.getElementById('poster_url').value = poster;
            document.getElementById('description').value = desc;
        }
    </script>
</body>
</html>