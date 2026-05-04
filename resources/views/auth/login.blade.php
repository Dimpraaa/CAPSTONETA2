<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — QuickDine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">

    <div class="min-h-screen flex flex-col lg:flex-row">
        <div class="hidden lg:flex lg:w-1/2 bg-cover bg-center relative" style="background-image: url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&q=80');">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/40"></div>
            <div class="relative z-10 flex flex-col justify-center px-16 xl:px-24 text-white">
                <div class="w-16 h-16 bg-[#F26B0F] rounded-2xl flex items-center justify-center font-bold text-3xl shadow-2xl mb-8">
                    Q
                </div>
                <h1 class="text-5xl font-extrabold tracking-tight leading-tight mb-4">Pesan Makanan<br>Tanpa Antrean.</h1>
                <p class="text-lg text-gray-300 font-medium max-w-md">Sistem pemesanan cerdas QuickDine. Nikmati hidangan favorit Anda dengan lebih cepat, langsung dari meja Anda.</p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-16 min-h-screen bg-white">
            <div class="w-full max-w-md">

                <div class="lg:hidden w-12 h-12 bg-[#F26B0F] rounded-xl flex items-center justify-center font-bold text-white text-xl shadow-lg mb-8">Q</div>

                <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h2>
                <p class="text-gray-500 mb-8 font-medium">Silakan masuk ke akun Anda untuk melihat riwayat pesanan.</p>

                @if($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm font-semibold border border-red-100 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#F26B0F] focus:border-[#F26B0F] block pl-11 p-3.5 transition-colors">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-bold text-gray-700">Kata Sandi</label>
                            <a href="#" class="text-xs font-bold text-[#F26B0F] hover:text-[#d95a0d]">Lupa Sandi?</a>
                        </div>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="password" id="password" name="password" required
                                class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#F26B0F] focus:border-[#F26B0F] block pl-11 pr-11 p-3.5 transition-colors">
                            <button type="button" onclick="togglePassword('password', 'eye-icon-login')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <i id="eye-icon-login" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full text-white bg-[#F26B0F] hover:bg-[#d95a0d] focus:ring-4 focus:outline-none focus:ring-[#F26B0F]/30 font-bold rounded-xl text-sm px-5 py-4 text-center transition-all shadow-lg shadow-[#F26B0F]/20 mt-4 flex justify-center items-center gap-2">
                        Masuk <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <p class="text-sm text-gray-500 mt-8 text-center font-medium">
                    Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-[#F26B0F] hover:underline">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>

</html>