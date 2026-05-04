<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan — QuickDine</title>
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

    <div class="min-h-screen flex flex-col lg:flex-row-reverse">
        <div class="hidden lg:flex lg:w-1/2 bg-cover bg-center relative" style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80');">
            <div class="absolute inset-0 bg-gradient-to-l from-black/80 to-black/30"></div>
            <div class="relative z-10 flex flex-col justify-center items-end text-right px-16 xl:px-24 text-white w-full">
                <div class="w-16 h-16 bg-white text-[#F26B0F] rounded-2xl flex items-center justify-center font-bold text-3xl shadow-2xl mb-8">Q</div>
                <h1 class="text-5xl font-extrabold tracking-tight leading-tight mb-4">Bergabung<br>Bersama Kami.</h1>
                <p class="text-lg text-gray-200 font-medium max-w-md">Satu akun untuk menyimpan semua riwayat pesanan lezat Anda dan mempermudah transaksi berikutnya.</p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-16 min-h-screen bg-white relative">
            <div class="w-full max-w-md">

                <div class="lg:hidden w-12 h-12 bg-[#F26B0F] rounded-xl flex items-center justify-center font-bold text-white text-xl shadow-lg mb-8">Q</div>

                <h2 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h2>
                <p class="text-gray-500 mb-6 font-medium">Hanya butuh beberapa detik untuk memulai.</p>

                <div class="flex items-center gap-2 mb-8">
                    <div id="indicator-1" class="h-1.5 flex-1 bg-[#F26B0F] rounded-full transition-all duration-300"></div>
                    <div id="indicator-2" class="h-1.5 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                </div>

                @if($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-xs font-semibold border border-red-100">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('register') }}" method="POST" id="register-form">
                    @csrf

                    <div id="step-1" class="space-y-5 animate-fade-in">
                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe"
                                    class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#F26B0F] focus:border-[#F26B0F] block pl-11 p-3.5 transition-colors">
                            </div>
                            <p id="error-name" class="text-red-500 text-xs font-bold mt-1 hidden">Nama harus diisi.</p>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                                    class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#F26B0F] focus:border-[#F26B0F] block pl-11 p-3.5 transition-colors">
                            </div>
                            <p id="error-email" class="text-red-500 text-xs font-bold mt-1 hidden">Email valid harus diisi.</p>
                        </div>

                        <button type="button" onclick="nextStep()" class="w-full text-white bg-[#F26B0F] hover:bg-[#d95a0d] font-bold rounded-xl text-sm px-5 py-4 mt-6 transition-all shadow-lg shadow-[#F26B0F]/20 flex justify-center items-center gap-2">
                            Lanjut ke Keamanan <i class="fas fa-arrow-right text-xs"></i>
                        </button>
                    </div>

                    <div id="step-2" class="space-y-5 hidden animate-fade-in">
                        <button type="button" onclick="prevStep()" class="text-sm text-gray-500 hover:text-gray-900 font-bold mb-2 flex items-center gap-2">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </button>

                        <div>
                            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                                    class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#F26B0F] focus:border-[#F26B0F] block pl-11 pr-11 p-3.5 transition-colors">
                                <button type="button" onclick="togglePassword('password', 'eye-1')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <i id="eye-1" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Sandi</label>
                            <div class="relative">
                                <i class="fas fa-check-circle absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi"
                                    class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#F26B0F] focus:border-[#F26B0F] block pl-11 pr-11 p-3.5 transition-colors">
                                <button type="button" onclick="togglePassword('password_confirmation', 'eye-2')" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <i id="eye-2" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full text-white bg-gray-900 hover:bg-black font-bold rounded-xl text-sm px-5 py-4 mt-6 transition-all shadow-lg flex justify-center items-center gap-2">
                            <i class="fas fa-user-plus text-xs"></i> Selesaikan Pendaftaran
                        </button>
                    </div>

                </form>

                <p class="text-sm text-gray-500 mt-8 text-center font-medium">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="font-bold text-[#F26B0F] hover:underline">Masuk di sini</a>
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

        function nextStep() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            let valid = true;

            // Validasi sederhana JS
            if (!name) {
                document.getElementById('error-name').classList.remove('hidden');
                valid = false;
            } else {
                document.getElementById('error-name').classList.add('hidden');
            }

            if (!email || !email.includes('@')) {
                document.getElementById('error-email').classList.remove('hidden');
                valid = false;
            } else {
                document.getElementById('error-email').classList.add('hidden');
            }

            if (valid) {
                document.getElementById('step-1').classList.add('hidden');
                document.getElementById('step-2').classList.remove('hidden');
                document.getElementById('indicator-2').classList.replace('bg-gray-200', 'bg-[#F26B0F]');
            }
        }

        function prevStep() {
            document.getElementById('step-2').classList.add('hidden');
            document.getElementById('step-1').classList.remove('hidden');
            document.getElementById('indicator-2').classList.replace('bg-[#F26B0F]', 'bg-gray-200');
        }
    </script>
</body>

</html>