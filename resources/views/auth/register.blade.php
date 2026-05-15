<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CineJoy</title>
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
<body class="min-h-screen flex items-center justify-center relative overflow-hidden py-8">
    <div class="bg-white rounded-[2rem] shadow-xl w-full max-w-sm p-8 mx-4 z-10">     
        <h2 class="text-3xl font-bold text-center text-[#2D1B2E] mb-6 leading-tight">
            Join<br>CineJoy!
        </h2>
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl text-sm font-semibold">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <input type="text" name="name" placeholder="Full Name" required value="{{ old('name') }}"
                    class="w-full bg-[#F9F4EB] border border-gray-300 text-gray-700 text-sm rounded-full px-5 py-3 focus:outline-none focus:border-[#BBE2D0] focus:ring-2 focus:ring-[#BBE2D0] transition">
            </div>
            <div class="mb-4">
                <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}"
                    class="w-full bg-[#F9F4EB] border border-gray-300 text-gray-700 text-sm rounded-full px-5 py-3 focus:outline-none focus:border-[#BBE2D0] focus:ring-2 focus:ring-[#BBE2D0] transition">
            </div>
            <div class="mb-4 relative">
                <input type="password" name="password" id="password" placeholder="Password" required
                    class="w-full bg-[#F9F4EB] border border-gray-300 text-gray-700 text-sm rounded-full px-5 py-3 focus:outline-none focus:border-[#BBE2D0] focus:ring-2 focus:ring-[#BBE2D0] transition">
                <button type="button" onclick="togglePass('password', 'eye-1')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400">
                    <i id="eye-1" class="fa-solid fa-eye-slash text-sm"></i>
                </button>
            </div>
            <div class="mb-8 relative">
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required
                    class="w-full bg-[#F9F4EB] border border-gray-300 text-gray-700 text-sm rounded-full px-5 py-3 focus:outline-none focus:border-[#BBE2D0] focus:ring-2 focus:ring-[#BBE2D0] transition">
                <button type="button" onclick="togglePass('password_confirmation', 'eye-2')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400">
                    <i id="eye-2" class="fa-solid fa-eye-slash text-sm"></i>
                </button>
            </div>
            <div class="flex space-x-3 mb-2">
                <a href="{{ route('login') }}" 
                    class="w-1/2 bg-[#D1C6E6] hover:bg-[#bbaed6] text-[#2D1B2E] font-bold py-3 px-4 rounded-full text-center transition duration-300 flex items-center justify-center shadow-sm">
                    Back to Login
                </a>
                <button type="submit" 
                    class="w-1/2 bg-[#BBE2D0] hover:bg-[#a3d4bd] text-[#2D1B2E] font-bold py-3 px-4 rounded-full transition duration-300 shadow-sm">
                    Register
                </button>
            </div>
        </form>
    </div>
    <script>
        function togglePass(id, eyeId) {
            const input = document.getElementById(id);
            const eye = document.getElementById(eyeId);
            if (input.type === "password") {
                input.type = "text";
                eye.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                input.type = "password";
                eye.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }
    </script>
</body>
</html>