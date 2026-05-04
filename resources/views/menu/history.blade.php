<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - QuickDine</title>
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

        /* CSS Khusus Cetak Struk per Pesanan */
        @media print {
            body * {
                visibility: hidden;
            }

            .print-active,
            .print-active * {
                visibility: visible;
            }

            .print-active {
                position: absolute;
                left: 0;
                top: 0;
                width: 80mm;
                /* Standar lebar kertas printer thermal kasir */
                padding: 10px;
                margin: 0;
                box-shadow: none !important;
                border: none !important;
                background-color: white !important;
                color: black !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased pb-10">

    <!-- HEADER -->
    <header class="bg-white sticky top-0 z-10 shadow-sm no-print">
        <div class="max-w-md mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('menu.index', ['table_number' => $table_number]) }}" class="text-gray-400 hover:text-gray-800 w-8 h-8 flex justify-center items-center rounded-full bg-gray-50">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-xl font-bold text-gray-800">Riwayat Pesanan</h1>
            </div>
            <div class="bg-orange-100 text-orange-600 px-3 py-1.5 rounded-full text-sm font-bold">
                Meja {{ $table_number }}
            </div>
        </div>
    </header>

    <div class="max-w-md mx-auto p-4 space-y-4 no-print">

        @forelse($orders as $order)
        <!-- KARTU RIWAYAT PESANAN -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4 border-b border-gray-50 pb-3">
                <div>
                    <p class="text-xs text-gray-400 font-mono mb-0.5">ID: {{ $order->transaction_id }}</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>

                @if($order->status == 'pending')
                <span class="bg-orange-50 text-orange-600 px-2.5 py-1 rounded text-xs font-bold uppercase tracking-wider border border-orange-100">Menunggu</span>
                @elseif($order->status == 'preparing')
                <span class="bg-blue-50 text-blue-600 px-2.5 py-1 rounded text-xs font-bold uppercase tracking-wider border border-blue-100 animate-pulse">Dimasak</span>
                @else
                <span class="bg-green-50 text-green-600 px-2.5 py-1 rounded text-xs font-bold uppercase tracking-wider border border-green-100">Selesai</span>
                @endif
            </div>

            <div class="space-y-2 mb-4">
                @foreach($order->items->take(3) as $item)
                <div class="flex justify-between text-sm text-gray-600">
                    <span>{{ $item->quantity }}x {{ $item->menu->name }}</span>
                </div>
                @endforeach

                @if($order->items->count() > 3)
                <div class="mt-2">
                    <button onclick="toggleItems({{ $order->id }})" class="text-xs text-orange-500 hover:text-orange-600 font-semibold flex items-center gap-1 transition-colors outline-none">
                        <span id="text-toggle-{{ $order->id }}">Lihat {{ $order->items->count() - 3 }} item lainnya</span>
                        <i class="fas fa-chevron-down transition-transform duration-300" id="icon-toggle-{{ $order->id }}"></i>
                    </button>

                    <div id="hidden-items-{{ $order->id }}" class="hidden space-y-2 mt-2 pt-2 border-t border-gray-100 transition-all">
                        @foreach($order->items->skip(3) as $item)
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>{{ $item->quantity }}x {{ $item->menu->name }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                <div>
                    <p class="text-xs text-gray-400">Total Harga</p>
                    <p class="font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>

                <button onclick="openReceipt({{ $order->id }})" class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-xl text-sm font-bold transition-colors shadow-sm flex items-center gap-2">
                    <i class="fas fa-file-invoice"></i> E-Receipt
                </button>
            </div>
        </div>

        <!-- MODAL STRUK CETAK (Per Pesanan) -->
        <div id="receipt-modal-{{ $order->id }}" class="fixed inset-0 bg-black/70 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm no-print transition-opacity opacity-0 duration-300">
            <div class="bg-white w-full max-w-sm rounded-2xl overflow-hidden flex flex-col max-h-[90vh] shadow-2xl transform scale-95 transition-transform duration-300 receipt-panel">

                <!-- Modal Header -->
                <div class="bg-gray-100 p-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800">E-Receipt Transaksi</h3>
                    <button onclick="closeReceipt({{ $order->id }})" class="w-8 h-8 flex items-center justify-center bg-gray-200 text-gray-600 rounded-full hover:bg-gray-300 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Area Scroll Struk -->
                <div class="p-6 overflow-y-auto bg-gray-200 flex justify-center no-scrollbar">

                    <div id="receipt-area-{{ $order->id }}" class="receipt-content bg-white p-5 shadow-sm w-[80mm] text-black font-sans relative border border-gray-300">
                        <div class="absolute top-0 left-0 w-full h-1 bg-gray-800"></div>

                        <div class="text-center mb-4 mt-2">
                            <h2 class="text-xl font-extrabold text-black tracking-widest uppercase">QUICKDINE</h2>
                            <p class="text-[11px] text-gray-600 mt-1">Jl. Teknologi No. 123, Jakarta</p>
                            <p class="text-[11px] text-gray-600">Telp: 0812-3456-7890</p>
                        </div>

                        <div class="border-b-2 border-dashed border-gray-400 pb-3 mb-3 text-[11px] text-gray-800 font-mono">
                            <div class="flex justify-between mb-1">
                                <span>Tgl: {{ $order->created_at->format('d/m/Y H:i') }}</span>
                                @if($order->order_type == 'take_away')
                                <span class="font-extrabold">TAKE AWAY</span>
                                @else
                                <span>Meja: {{ $order->table->table_number ?? '-' }}</span>
                                @endif
                            </div>
                            <div class="flex justify-between">
                                <span>ID:</span>
                                <span>{{ $order->transaction_id }}</span>
                            </div>
                        </div>

                        <div class="border-b-2 border-dashed border-gray-400 pb-3 mb-3 text-[12px] text-gray-800 font-mono">
                            <table class="w-full text-left">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="py-1.5 align-top">
                                        <div class="font-bold">{{ $item->menu->name }}</div>
                                        <div class="text-[10px] text-gray-600">{{ $item->quantity }} x {{ number_format($item->price_at_order, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="py-1.5 text-right align-bottom font-bold">
                                        {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                        </div>

                        <div class="text-[12px] text-gray-800 font-mono">
                            @php
                            $subtotal = $order->items->sum('subtotal');
                            $tax = $subtotal * 0.10;
                            @endphp
                            <div class="flex justify-between mb-1">
                                <span>Subtotal:</span>
                                <span>{{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span>Pajak (10%):</span>
                                <span>{{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-extrabold text-sm border-t-2 border-gray-800 pt-2 mt-1">
                                <span>TOTAL:</span>
                                <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-[10px] mt-3">
                                <span>Status Bayar:</span>
                                <span class="uppercase font-bold">{{ $order->payment_status == 'paid' ? 'LUNAS (QRIS)' : 'BELUM LUNAS' }}</span>
                            </div>
                        </div>

                        <div class="text-center mt-8 mb-2 text-[10px] text-gray-500 font-mono">
                            <p>Terima kasih atas kunjungan Anda!</p>
                            <p>-- QuickDine System --</p>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer Aksi -->
                <div class="p-4 border-t border-gray-200 bg-white">
                    <button onclick="printReceipt({{ $order->id }})" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-xl font-bold transition-colors shadow-md flex items-center justify-center gap-2">
                        <i class="fas fa-print"></i> Cetak / Unduh PDF
                    </button>
                </div>
            </div>
        </div>

        @empty
        <div class="bg-white rounded-2xl p-10 text-center shadow-sm border border-gray-100 mt-10">
            <i class="fas fa-receipt text-5xl text-gray-200 mb-4"></i>
            <h3 class="text-lg font-bold text-gray-800">Belum ada pesanan</h3>
            <p class="text-gray-500 text-sm mt-2 mb-6">Anda belum membuat pesanan apapun di meja ini.</p>
            <a href="{{ route('menu.index', ['table_number' => $table_number]) }}" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-xl transition-colors shadow-md">
                Lihat Menu
            </a>
        </div>
        @endforelse
    </div>

    <script>
        function openReceipt(id) {
            const modal = document.getElementById('receipt-modal-' + id);
            const panel = modal.querySelector('.receipt-panel');

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                panel.classList.remove('scale-95');
                panel.classList.add('scale-100');
            }, 10);
        }

        function closeReceipt(id) {
            const modal = document.getElementById('receipt-modal-' + id);
            const panel = modal.querySelector('.receipt-panel');

            modal.classList.add('opacity-0');
            panel.classList.remove('scale-100');
            panel.classList.add('scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function printReceipt(id) {
            document.querySelectorAll('.receipt-content').forEach(el => {
                el.classList.remove('print-active');
            });

            const targetArea = document.getElementById('receipt-area-' + id);
            targetArea.classList.add('print-active');

            window.print();
        }

        function toggleItems(id) {
            const hiddenItems = document.getElementById('hidden-items-' + id);
            const iconToggle = document.getElementById('icon-toggle-' + id);
            const textToggle = document.getElementById('text-toggle-' + id);

            // Ambil total item tersembunyi dari elemen data atau secara manual via PHP render
            // Karena kita butuh angka, kita bisa deteksi apakah dia sedang terbuka atau tertutup
            if (hiddenItems.classList.contains('hidden')) {
                hiddenItems.classList.remove('hidden');
                iconToggle.classList.add('rotate-180'); // Putar ikon panah ke atas
                textToggle.innerText = 'Tutup daftar item';
            } else {
                hiddenItems.classList.add('hidden');
                iconToggle.classList.remove('rotate-180'); // Putar ikon panah ke bawah kembali
                // Mengembalikan teks awal (mengambil dari panjang child node di dalam container)
                const sisaItem = hiddenItems.querySelectorAll('div').length;
                textToggle.innerText = `Lihat ${sisaItem} item lainnya`;
            }
        }
    </script>
</body>

</html>