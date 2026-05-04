<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="10">
    <title>Status Pesanan - QuickDine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased pb-10">

    <header class="bg-white sticky top-0 z-10 shadow-sm">
        <div class="max-w-md mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800"><i class="fas fa-satellite-dish text-orange-500 mr-2"></i>Status Pesanan</h1>
            <div class="bg-orange-100 text-orange-600 px-3 py-1.5 rounded-full text-sm font-bold flex items-center gap-1.5">
                @if($order->order_type == 'take_away')
                <i class="fas fa-shopping-bag"></i> Take Away
                @else
                Meja {{ $order->table->table_number ?? '-' }}
                @endif
            </div>
        </div>
    </header>

    <div class="max-w-md mx-auto p-4 space-y-5">
        @if($order->payment_status == 'unpaid')
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
            <i class="fas fa-cash-register text-5xl text-orange-500 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-800">Menunggu Pembayaran</h2>
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mt-4 text-left">
                <p class="text-sm text-gray-600">Pesanan belum diproses. Silakan ke kasir untuk membayar tunai sebesar <b>Rp {{ number_format($order->total_price, 0, ',', '.') }}</b>.</p>
            </div>
        </div>
        @else
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            @php
            $status = $order->status;
            $step2 = in_array($status, ['preparing', 'served']);
            $step3 = $status == 'served';
            @endphp
            <div class="relative flex justify-between items-center w-full mb-3 px-2">
                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1.5 bg-gray-100 -z-10 rounded-full"></div>
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1.5 bg-green-500 transition-all duration-1000 -z-10 rounded-full" style="width: {{ $step3 ? '100%' : ($step2 ? '50%' : '0%') }}"></div>
                <div class="w-12 h-12 rounded-full border-4 border-white flex items-center justify-center bg-green-500 text-white shadow-md z-10"><i class="fas fa-receipt"></i></div>
                <div class="w-12 h-12 rounded-full border-4 border-white flex items-center justify-center {{ $step2 ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400' }} shadow-md z-10"><i class="fas fa-fire {{ $status == 'preparing' ? 'animate-pulse' : '' }}"></i></div>
                <div class="w-12 h-12 rounded-full border-4 border-white flex items-center justify-center {{ $step3 ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400' }} shadow-md z-10"><i class="fas fa-check-double"></i></div>
            </div>
            <div class="flex justify-between w-full text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                <span class="text-green-600">Diterima</span>
                <span class="{{ $step2 ? 'text-green-600' : '' }}">Dimasak</span>
                <span class="{{ $step3 ? 'text-green-600' : '' }}">Disajikan</span>
            </div>
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gray-50 p-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 text-sm">Ringkasan Pesanan</h3>
                <span class="text-xs font-mono text-gray-500 bg-white px-2 py-1 border rounded-md">ID: {{ substr($order->transaction_id, -6) }}</span>
            </div>
            <div class="p-4 space-y-3">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center text-sm">
                    <div class="flex gap-2">
                        <span class="font-bold bg-gray-100 px-2 py-0.5 rounded text-xs">{{ $item->quantity }}x</span>
                        <span class="font-semibold text-gray-700">{{ $item->menu->name }}</span>
                    </div>
                    <span class="font-bold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
            <div class="bg-gray-50 p-4 border-t border-gray-100">
                <div class="flex justify-between items-center font-bold text-gray-800 text-lg">
                    <span>Total Bayar</span>
                    <span class="text-orange-500">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs mt-3 text-gray-500">
                    <span>Metode Pembayaran:</span>
                    <span class="font-bold px-2 py-1 rounded uppercase {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ strtoupper($order->payment_method ?? 'TUNAI') }}
                        ({{ $order->payment_status == 'paid' ? 'LUNAS' : 'BELUM BAYAR' }})
                    </span>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            @php
            // Jika take away, gunakan session atau default angka meja sebelumnya agar tombol tidak error
            $fallbackTable = session('last_scanned_table', $order->table->table_number ?? '1');
            @endphp

            {{-- Cek apakah user sudah login --}}
            @auth
            <a href="/history/{{ $fallbackTable }}" class="w-full bg-gray-800 text-white font-bold py-3.5 rounded-xl flex justify-center items-center gap-2 shadow-sm active:scale-95 transition-transform">
                <i class="fas fa-history"></i> Riwayat Pesanan
            </a>
            @else
            {{-- Jika belum login, tampilkan pesan peringatan atau arahkan ke halaman login --}}
            <button onclick="alert('Silakan login terlebih dahulu untuk melihat riwayat pesanan Anda.')" class="w-full bg-gray-300 text-gray-600 font-bold py-3.5 rounded-xl flex justify-center items-center gap-2 shadow-sm cursor-not-allowed">
                <i class="fas fa-history"></i> Riwayat Pesanan (Perlu Login)
            </button>

            {{-- Opsi tambahan: tampilkan link login kecil di bawahnya --}}
            <p class="text-[10px] text-center text-gray-400 font-medium italic">
                Punya akun? <a href="{{ route('login') }}" class="text-orange-500 underline">Masuk di sini</a> untuk simpan riwayat.
            </p>
            @endauth

            <a href="{{ route('menu.index', $fallbackTable) }}" class="w-full bg-white text-gray-700 font-bold py-3.5 rounded-xl flex justify-center items-center gap-2 border border-gray-200 shadow-sm active:scale-95 transition-transform">
                <i class="fas fa-plus"></i> Pesan Menu Lain
            </a>
        </div>
    </div>
</body>

</html>