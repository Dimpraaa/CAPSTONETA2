<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KDS - Crew Station</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @keyframes pulse-red {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
            }

            50% {
                box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
            }
        }

        .order-overdue {
            animation: pulse-red 2s infinite;
            border: 2px solid #ef4444 !important;
        }

        .kds-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .kds-scroll::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
            border-radius: 10px;
        }

        .kds-scroll::-webkit-scrollbar-thumb {
            background: rgba(51, 65, 85, 0.8);
            border-radius: 10px;
        }

        .kds-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(71, 85, 105, 1);
        }
    </style>
</head>

<body class="bg-[#0B1120] text-slate-200 h-screen flex flex-col overflow-hidden">

    <nav class="bg-[#1e293b]/80 backdrop-blur-md border-b border-slate-800 px-6 py-4 flex justify-between items-center shrink-0 z-10 shadow-lg">
        <div class="flex items-center gap-5">
            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center font-black text-white text-2xl shadow-lg">
                Q
            </div>
            <div class="flex flex-col">
                <span class="text-white font-black text-2xl tracking-tight leading-none mb-1">QuickDine <span class="text-orange-500 font-bold text-sm tracking-widest uppercase ml-2">KDS</span></span>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                    <span id="live-clock" class="text-[11px] font-mono text-slate-400 tracking-wider">Memuat...</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-6 bg-[#0f172a] p-2.5 rounded-2xl border border-slate-800">
            <div class="flex gap-4 border-r border-slate-700 pr-6 pl-2">
                <div class="flex flex-col items-center justify-center px-2">
                    <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest mb-1">Tagihan</p>
                    <p class="text-xl font-black text-red-500 leading-none">{{ $orders->where('payment_status', 'unpaid')->count() }}</p>
                </div>
                <div class="w-px bg-slate-800"></div>
                <div class="flex flex-col items-center justify-center px-2">
                    <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest mb-1">Antrean</p>
                    <p class="text-xl font-black text-blue-500 leading-none">{{ $orders->where('payment_status', 'paid')->where('status', 'pending')->count() }}</p>
                </div>
                <div class="w-px bg-slate-800"></div>
                <div class="flex flex-col items-center justify-center px-2">
                    <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest mb-1">Proses</p>
                    <p class="text-xl font-black text-emerald-500 leading-none">{{ $orders->where('status', 'preparing')->count() }}</p>
                </div>
            </div>
            <button onclick="location.reload()" class="w-12 h-12 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white flex items-center justify-center transition-all">
                <i class="fas fa-sync-alt text-lg"></i>
            </button>
        </div>
    </nav>

    <main class="flex-1 p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 overflow-hidden bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 to-[#0B1120]">

        <div class="flex flex-col h-full bg-slate-900/40 rounded-2xl border border-slate-800/60 overflow-hidden shadow-xl">
            <div class="bg-gradient-to-r from-red-600 to-red-500 px-5 py-3.5 flex justify-between items-center z-10">
                <h2 class="font-bold text-sm tracking-wider text-white flex items-center gap-2">
                    <div class="p-1.5 bg-black/20 rounded-lg"><i class="fas fa-wallet text-xs"></i></div> Menunggu Bayar
                </h2>
                <span class="text-[10px] bg-black/30 px-2.5 py-1 rounded-full font-bold text-white uppercase">Urgent</span>
            </div>
            <div class="flex-1 p-3 overflow-y-auto space-y-3 kds-scroll">
                @foreach($orders->where('payment_status', 'unpaid') as $order)
                @include('dashboard.partials.order-card', ['order' => $order, 'type' => 'billing'])
                @endforeach
            </div>
        </div>

        <div class="flex flex-col h-full bg-slate-900/40 rounded-2xl border border-slate-800/60 overflow-hidden shadow-xl relative">
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-5 py-3.5 flex justify-between items-center z-10">
                <h2 class="font-bold text-sm tracking-wider text-white flex items-center gap-2">
                    <div class="p-1.5 bg-black/20 rounded-lg"><i class="fas fa-list-ul text-xs"></i></div> Antrean Baru
                </h2>
                <span class="text-[10px] bg-black/30 px-2.5 py-1 rounded-full font-bold text-white uppercase">Ready</span>
            </div>
            <div class="flex-1 p-3 overflow-y-auto space-y-3 kds-scroll relative z-10">
                @foreach($orders->where('payment_status', 'paid')->where('status', 'pending') as $order)
                @include('dashboard.partials.order-card', ['order' => $order, 'type' => 'cooking'])
                @endforeach
            </div>
        </div>

        <div class="flex flex-col h-full bg-slate-900/40 rounded-2xl border border-slate-800/60 overflow-hidden shadow-xl">
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-500 px-5 py-3.5 flex justify-between items-center z-10">
                <h2 class="font-bold text-sm tracking-wider text-white flex items-center gap-2">
                    <div class="p-1.5 bg-black/20 rounded-lg"><i class="fas fa-fire text-xs"></i></div> Sedang Diproses
                </h2>
                <span class="text-[10px] bg-black/30 px-2.5 py-1 rounded-full font-bold text-white uppercase">Cooking</span>
            </div>
            <div class="flex-1 p-3 overflow-y-auto space-y-3 kds-scroll relative z-10">
                @foreach($orders->where('status', 'preparing') as $order)
                @include('dashboard.partials.order-card', ['order' => $order, 'type' => 'serving'])
                @endforeach
            </div>
        </div>

        <div class="flex flex-col h-full bg-slate-900/20 rounded-2xl border border-slate-800/40 overflow-hidden opacity-80 hover:opacity-100 transition-all">
            <div class="bg-gradient-to-r from-slate-700 to-slate-600 px-5 py-3.5 flex justify-between items-center z-10">
                <h2 class="font-bold text-sm tracking-wider text-slate-200 flex items-center gap-2">
                    <div class="p-1.5 bg-black/20 rounded-lg"><i class="fas fa-check-double text-xs"></i></div> Selesai Disajikan
                </h2>
                <span class="text-[10px] bg-black/30 px-2.5 py-1 rounded-full font-bold text-slate-300">Done</span>
            </div>
            <div class="flex-1 p-3 overflow-y-auto space-y-3 kds-scroll bg-black/10">
                @foreach($orders->where('status', 'served')->take(10) as $order)
                @include('dashboard.partials.order-card', ['order' => $order, 'type' => 'completed'])
                @endforeach
            </div>
        </div>

        <div id="cash-payment-modal" class="fixed inset-0 bg-black/80 z-50 hidden opacity-0 transition-opacity duration-300 items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-[#1e293b] w-full max-w-md rounded-3xl overflow-hidden shadow-2xl border border-slate-700 transform scale-95 transition-transform duration-300 flex flex-col" id="cash-payment-panel">
                <div class="p-5 border-b border-slate-700 bg-slate-900/50 flex justify-between items-center">
                    <h3 class="text-lg font-black text-white">Konfirmasi Kasir (Tunai)</h3>
                    <button onclick="closeCashModal()" class="text-slate-400 hover:text-white w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-800 transition-colors"><i class="fas fa-times"></i></button>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <div class="text-center mb-5">
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Total Tagihan</p>
                        <p class="text-4xl font-black text-orange-500" id="modal-total-price">Rp 0</p>
                    </div>

                    <div class="mb-4">
                        <p class="text-xs font-bold text-slate-400 mb-2">Nominal Cepat:</p>
                        <div class="grid grid-cols-2 gap-2" id="nominal-buttons"></div>
                    </div>

                    <div class="mb-5 relative">
                        <label class="text-xs font-bold text-slate-400 mb-2 block">Ketik Nominal Manual:</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                            <input type="number" id="manual-cash-input" class="w-full bg-[#0f172a] border border-slate-700 text-white rounded-xl pl-11 pr-4 py-3 font-bold text-lg focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition-all" placeholder="0" oninput="calculateChange()">
                        </div>
                    </div>

                    <div class="bg-[#0f172a] border border-slate-700 rounded-xl p-4 mb-5 shadow-inner transition-colors" id="change-box">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Kembalian:</span>
                            <span class="text-2xl font-black text-slate-500" id="modal-change-amount">Rp 0</span>
                        </div>
                    </div>

                    <form id="cash-payment-form" method="POST" action="">
                        @csrf
                        <button type="button" id="btn-process-payment" onclick="submitCashPayment()" class="w-full bg-slate-700 text-slate-400 font-black py-3.5 rounded-xl flex items-center justify-center gap-2 cursor-not-allowed uppercase tracking-wider text-sm transition-all">
                            <i class="fas fa-lock"></i> Selesaikan Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <audio id="notifSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <script>
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('live-clock').innerHTML = `<i class="far fa-clock mr-1"></i> ${timeStr} WIB`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        let currentOrderTotal = 0;
        let selectedCash = 0;
        let isModalOpen = false;
        let pendingRefresh = false;

        const formatRp = (num) => new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(num);

        window.openCashModal = function(actionUrl, total) {
            console.log('Membuka modal pembayaran...', actionUrl, total);
            isModalOpen = true;
            // Memastikan total di-parse sebagai integer yang benar
            currentOrderTotal = parseInt(total);
            document.getElementById('cash-payment-form').action = actionUrl;
            document.getElementById('modal-total-price').innerText = formatRp(total);

            document.getElementById('manual-cash-input').value = '';
            document.getElementById('modal-change-amount').innerText = 'Rp 0';
            document.getElementById('modal-change-amount').className = 'text-2xl font-black text-slate-500';
            document.getElementById('change-box').classList.remove('border-red-500/50', 'bg-red-500/10');

            let nominals = [currentOrderTotal];
            if (total < 20000) nominals.push(20000);
            if (total < 50000) nominals.push(50000);
            if (total < 100000) nominals.push(100000);

            const next50k = Math.ceil(total / 50000) * 50000;
            if (next50k > total && !nominals.includes(next50k)) nominals.push(next50k);

            const uniqueNominals = [...new Set(nominals)].sort((a, b) => a - b);
            const btnContainer = document.getElementById('nominal-buttons');
            btnContainer.innerHTML = '';

            uniqueNominals.forEach(nom => {
                const isPas = nom === currentOrderTotal;
                btnContainer.innerHTML += `
                    <button type="button" onclick="setCashAmount(${nom})" class="bg-slate-800 hover:bg-slate-700 border ${isPas ? 'border-orange-500 text-orange-400 shadow-lg shadow-orange-500/10' : 'border-slate-600 text-slate-200'} font-bold py-2 px-3 rounded-xl transition-all flex flex-col items-center justify-center">
                        <span class="text-[9px] uppercase tracking-widest ${isPas ? 'block' : 'hidden'} text-orange-500 mb-0.5">Uang Pas</span>
                        ${formatRp(nom)}
                    </button>`;
            });

            validatePayment();

            const modal = document.getElementById('cash-payment-modal');
            const panel = document.getElementById('cash-payment-panel');

            // Perbaikan Logika Tampil Tailwind (Buang Hidden, Jadikan Flex)
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            setTimeout(() => {
                // Hapus transparan, jadikan solid
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                panel.classList.remove('scale-95');
                panel.classList.add('scale-100');
            }, 30);
        };

        window.closeCashModal = function() {
            const modal = document.getElementById('cash-payment-modal');
            const panel = document.getElementById('cash-payment-panel');

            // Kembalikan ke mode transparan
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');

            panel.classList.remove('scale-100');
            panel.classList.add('scale-95');

            setTimeout(() => {
                // Sembunyikan sepenuhnya setelah animasi selesai
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                isModalOpen = false;
                if (pendingRefresh) location.reload();
            }, 300);
        };

        window.closeCashModal = function() {
            const modal = document.getElementById('cash-payment-modal');
            const panel = document.getElementById('cash-payment-panel');

            // Hapus Flex juga saat menutup
            modal.classList.remove('opacity-100', 'flex');
            panel.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                isModalOpen = false;
                if (pendingRefresh) location.reload();
            }, 300);
        };

        window.setCashAmount = function(amount) {
            document.getElementById('manual-cash-input').value = amount;
            calculateChange();
        };

        window.calculateChange = function() {
            const inputVal = document.getElementById('manual-cash-input').value;
            selectedCash = parseInt(inputVal) || 0;
            const changeDisplay = document.getElementById('modal-change-amount');
            const changeBox = document.getElementById('change-box');

            if (selectedCash >= currentOrderTotal) {
                const change = selectedCash - currentOrderTotal;
                changeDisplay.innerText = formatRp(change);
                changeDisplay.className = 'text-3xl font-black text-emerald-400 tracking-tight';
                changeBox.classList.remove('border-red-500/50', 'bg-red-500/10');
            } else if (selectedCash > 0) {
                changeDisplay.innerText = 'Uang Kurang';
                changeDisplay.className = 'text-xl font-black text-red-400';
                changeBox.classList.add('border-red-500/50', 'bg-red-500/10');
            } else {
                changeDisplay.innerText = 'Rp 0';
                changeDisplay.className = 'text-2xl font-black text-slate-500';
                changeBox.classList.remove('border-red-500/50', 'bg-red-500/10');
            }
            validatePayment();
        };

        function validatePayment() {
            const btn = document.getElementById('btn-process-payment');
            if (selectedCash >= currentOrderTotal) {
                btn.classList.remove('bg-slate-700', 'text-slate-400', 'cursor-not-allowed');
                btn.classList.add('bg-gradient-to-r', 'from-emerald-600', 'to-emerald-500', 'text-white', 'shadow-lg');
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Selesaikan Transaksi';
            } else {
                btn.classList.add('bg-slate-700', 'text-slate-400', 'cursor-not-allowed');
                btn.classList.remove('bg-gradient-to-r', 'from-emerald-600', 'to-emerald-500', 'text-white', 'shadow-lg');
                btn.innerHTML = '<i class="fas fa-lock"></i> Selesaikan Transaksi';
            }
        }

        window.submitCashPayment = function() {
            if (selectedCash >= currentOrderTotal) {
                document.getElementById('btn-process-payment').innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Memproses...';
                document.getElementById('cash-payment-form').submit();
            }
        };

        let lastCount = {
            {
                $orders - > where('status', 'pending') - > count() + $orders - > where('payment_status', 'unpaid') - > count()
            }
        };

        setInterval(() => {
            fetch(window.location.href)
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newCount = doc.querySelectorAll('.order-card-billing').length + doc.querySelectorAll('.order-card-cooking').length;

                    if (newCount > lastCount) {
                        document.getElementById('notifSound').play();
                        lastCount = newCount;
                        if (!isModalOpen) {
                            setTimeout(() => {
                                location.reload();
                            }, 500);
                        } else {
                            pendingRefresh = true;
                        }
                    }
                })
                .catch(err => console.log('Sync Error'));
        }, 8000);
    </script>
</body>

</html>