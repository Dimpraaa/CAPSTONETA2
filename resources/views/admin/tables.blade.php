<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Meja & QR - QuickDine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #print-area,
            #print-area * {
                visibility: visible;
            }

            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
            }

            .no-print {
                display: none !important;
            }

            @page {
                margin: 0;
                size: auto;
            }
        }
    </style>
</head>

<body class="bg-[#fcfcfd] text-slate-800 flex h-screen overflow-hidden antialiased">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col shrink-0 hidden md:flex no-print">
        <div class="h-20 flex items-center px-8 border-b border-slate-100">
            <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center font-bold text-white text-xl shadow-lg shadow-orange-500/30 mr-3">
                Q
            </div>
            <span class="font-bold text-xl tracking-tight text-slate-900">QuickDine</span>
        </div>

        <nav class="flex-1 px-6 py-8 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </a>
            <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                <i class="fas fa-utensils w-5"></i> Menu
            </a>
            <a href="{{ route('admin.tables.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.tables.*') ? 'bg-orange-50 text-orange-600 font-bold' : 'text-slate-800 font-semibold hover:bg-slate-50' }}">
                <i class="fas fa-table w-5"></i> Meja
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                <i class="fas fa-user-group w-5"></i> Staff
            </a>
            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('kitchen.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                    <i class="fas fa-desktop w-5"></i> Crew Station
                </a>
            </div>
        </nav>

        <div class="p-6 border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full text-slate-800 font-semibold hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden no-print">

        <header class="h-20 bg-white flex items-center justify-between px-10 shrink-0 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-widest">Admin Panel</h2>

            <div class="flex items-center gap-4">
                <div class="text-right pr-4 border-r border-slate-200">
                    <p class="text-sm font-bold text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-600 font-bold mt-1 uppercase">{{ auth()->user()->role }}</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=f8fafc&color=1e293b&bold=true" class="w-10 h-10 rounded-full border border-slate-200 shadow-sm">
            </div>
        </header>

        <main class="flex-1 p-10 overflow-y-auto">

            @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl font-semibold shadow-sm flex items-center gap-3">
                <i class="fas fa-check-circle text-lg"></i> {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl font-semibold shadow-sm flex items-center gap-3">
                <i class="fas fa-exclamation-triangle text-lg"></i> {{ $errors->first() }}
            </div>
            @endif

            <header class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Manajemen Meja & QR</h1>
                    <p class="text-slate-800 font-medium mt-1">Kelola data meja dan cetak QR Code untuk pemesanan pelanggan.</p>
                </div>
                <button onclick="openAddModal()" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl font-bold transition-all shadow-lg shadow-orange-500/20 flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Meja Baru
                </button>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($tables as $table)
                @php
                $menuUrl = route('menu.index', ['table_number' => $table->table_number]);
                $qrImageUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($menuUrl);
                @endphp

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex flex-col">

                    <div class="bg-slate-50 px-6 py-4 flex justify-between items-center border-b border-slate-200">
                        <span class="text-slate-900 font-bold text-lg">Meja {{ str_pad($table->table_number, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="bg-green-100 text-green-700 border border-green-200 text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">
                            Aktif
                        </span>
                    </div>

                    <div class="p-6 flex-1 flex flex-col items-center justify-center">
                        <div class="bg-white p-2 rounded-xl shadow-sm border border-slate-100 mb-4">
                            <img src="{{ $qrImageUrl }}" alt="QR Meja {{ $table->table_number }}" class="w-32 h-32" id="qr-img-{{ $table->id }}">
                        </div>
                        <p class="text-[10px] text-slate-500 font-mono font-semibold text-center break-all w-full bg-slate-50 p-2 rounded-lg border border-slate-100">
                            ID: {{ $table->qr_code_token }}
                        </p>
                    </div>

                    <div class="p-4 border-t border-slate-200 flex gap-3">
                        <button onclick="printQRCode('{{ $table->table_number }}', '{{ $qrImageUrl }}')" class="flex-1 bg-white hover:bg-slate-50 text-slate-800 font-bold py-2.5 rounded-xl text-sm transition-colors border border-slate-200 shadow-sm flex items-center justify-center gap-2">
                            <i class="fas fa-print text-slate-500"></i> Cetak QR
                        </button>

                        <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('Hapus meja ini? Pastikan tidak ada pesanan aktif di meja ini.');" class="w-12">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full h-full bg-white hover:bg-red-50 text-red-600 rounded-xl transition-colors border border-slate-200 hover:border-red-200 shadow-sm flex items-center justify-center" title="Hapus Meja">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            @if($tables->isEmpty())
            <div class="text-center py-20 bg-white rounded-2xl border border-slate-200 mt-6">
                <i class="fas fa-chair text-6xl text-slate-300 mb-4"></i>
                <h2 class="text-xl font-bold text-slate-900">Belum Ada Meja</h2>
                <p class="text-slate-600 font-medium mt-1">Silakan tambah meja baru untuk mulai mencetak QR Code.</p>
            </div>
            @endif

        </main>
    </div>

    <div id="addModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm no-print">
        <div class="bg-white rounded-3xl w-full max-w-sm p-8 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-slate-900">Tambah Meja</h2>
                <button onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form action="{{ route('admin.tables.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Meja</label>
                    <input type="number" name="table_number" min="1" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none text-center text-2xl font-bold text-slate-900" required placeholder="Contoh: 1">
                    <p class="text-xs font-semibold text-slate-500 mt-3 text-center"><i class="fas fa-qrcode text-orange-500 mr-1"></i> QR Code akan dibuat otomatis.</p>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeAddModal()" class="flex-1 py-3 border border-slate-200 text-slate-700 font-bold rounded-xl hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-orange-500 text-white font-bold rounded-xl hover:bg-orange-600 shadow-lg shadow-orange-500/30">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="print-area" class="hidden">
        <div style="text-align: center; border: 2px dashed #000; padding: 40px; border-radius: 20px; width: 400px; font-family: sans-serif;">
            <h1 style="font-size: 24px; font-weight: 900; margin-bottom: 5px; color: #f97316;">QUICKDINE</h1>
            <p style="font-size: 14px; color: #666; margin-bottom: 20px;">Scan QR di bawah ini untuk memesan</p>

            <img id="print-qr-image" src="" alt="QR" style="width: 250px; height: 250px; margin: 0 auto;">

            <div style="margin-top: 20px; background: #0f172a; color: #fff; padding: 10px; border-radius: 10px;">
                <h2 style="font-size: 32px; font-weight: 900; margin: 0;">MEJA <span id="print-table-number"></span></h2>
            </div>
            <p style="font-size: 12px; color: #999; margin-top: 15px;">Powered by QuickDine Self-Ordering</p>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function printQRCode(tableNumber, qrUrl) {
            document.getElementById('print-table-number').innerText = tableNumber;
            document.getElementById('print-qr-image').src = qrUrl;
            document.getElementById('print-area').classList.remove('hidden');
            window.print();
            setTimeout(() => {
                document.getElementById('print-area').classList.add('hidden');
            }, 1000);
        }
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) closeAddModal();
        }
    </script>
</body>

</html>