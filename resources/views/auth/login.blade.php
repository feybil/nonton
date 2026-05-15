<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CineJoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #FDF7ED; 
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden">
    <div class="bg-white rounded-[2rem] shadow-xl w-full max-w-sm p-8 mx-4 z-10">  
        <h2 class="text-3xl font-bold text-center text-[#2D1B2E] mb-6 leading-tight">
            Welcome to<br>CineJoy!
        </h2>
        @if (session('success'))
            <div class="mb-6 p-3 bg-green-100 text-green-700 rounded-xl text-sm text-center font-semibold">
                <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-3 bg-red-100 text-red-700 rounded-xl text-sm text-center font-semibold">
                <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $errors->first() }}
            </div>
        @endif
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}"
                    class="w-full bg-[#F9F4EB] border border-gray-300 text-gray-700 text-sm rounded-full px-5 py-3 focus:outline-none focus:border-[#D0C5E7] focus:ring-2 focus:ring-[#D0C5E7] transition">
            </div>
            <div class="mb-6 relative">
                <input type="password" name="password" id="password" placeholder="Password" required
                    class="w-full bg-[#F9F4EB] border border-gray-300 text-gray-700 text-sm rounded-full px-5 py-3 focus:outline-none focus:border-[#D0C5E7] focus:ring-2 focus:ring-[#D0C5E7] transition">
                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600">
                    <i id="eye-icon" class="fa-solid fa-eye-slash text-sm"></i>
                </button>
            </div>
            <div class="flex space-x-3 mb-4">
                <button type="submit" 
                    class="w-1/2 bg-[#D1C6E6] hover:bg-[#bbaed6] text-[#2D1B2E] font-bold py-3 px-4 rounded-full transition duration-300 shadow-sm">
                    Login
                </button>               
                <a href="{{ route('register') }}" 
                    class="w-1/2 bg-[#BBE2D0] hover:bg-[#a3d4bd] text-[#2D1B2E] font-bold py-3 px-4 rounded-full text-center transition duration-300 flex items-center justify-center shadow-sm">
                    Register
                </a>
            </div>
            <div class="text-center mb-6">
                <a href="#" class="text-xs text-gray-600 hover:text-[#2D1B2E] font-semibold transition">
                    Forgot Password?
                </a>
            </div>
            <div class="flex items-center justify-center space-x-3 text-sm text-[#2D1B2E]">
                <span>Or login with:</span>
                <a href="#" class="hover:scale-110 transition transform">
                    <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png" alt="Google" class="w-5 h-5">
                </a>
                <a href="#" class="hover:scale-110 transition transform">
                    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook" class="w-5 h-5">
                </a>
            </div>
        </form>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>