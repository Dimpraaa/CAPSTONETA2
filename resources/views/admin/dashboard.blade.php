<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickDine - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Scrollbar tipis dan bersih */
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

        .dashboard-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-[#fcfcfd] text-slate-900 flex h-screen overflow-hidden antialiased">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col shrink-0 hidden md:flex">
        <div class="h-20 flex items-center px-8 border-b border-slate-100">
            <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center font-bold text-white text-xl shadow-lg shadow-orange-500/30 mr-3">
                Q
            </div>
            <span class="font-bold text-xl tracking-tight text-slate-900">QuickDine</span>
        </div>

        <nav class="flex-1 px-6 py-8 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-orange-50 text-orange-600 font-bold' : 'text-slate-800 font-semibold hover:bg-slate-50' }}">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </a>
            <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                <i class="fas fa-utensils w-5"></i> Menu
            </a>
            <a href="{{ route('admin.tables.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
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

    <div class="flex-1 flex flex-col overflow-hidden">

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

        <main class="flex-1 overflow-y-auto p-10">

            <div class="mb-10">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Halo, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
                <p class="text-slate-800 font-medium mt-1">Laporan aktivitas restoran hari ini, {{ now()->translatedFormat('d F Y') }}.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="dashboard-card bg-white p-7 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl mb-6 border border-orange-100">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Pendapatan Hari Ini</p>
                    <h3 class="text-2xl font-bold text-slate-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                </div>

                <div class="dashboard-card bg-white p-7 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-6 border border-blue-100">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Pesanan Selesai</p>
                    <h3 class="text-2xl font-bold text-slate-900">{{ $completedOrdersCount }} <span class="text-sm font-semibold text-slate-800 ml-1">Pesanan</span></h3>
                </div>

                <div class="dashboard-card bg-white p-7 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl mb-6 border border-emerald-100">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Menu Tersedia</p>
                    <h3 class="text-2xl font-bold text-slate-900">{{ $activeMenuCount }} <span class="text-sm font-semibold text-slate-800 ml-1">Item</span></h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
                    <h2 class="text-lg font-bold text-slate-900">10 Transaksi Terakhir</h2>
                    <span class="text-[10px] font-bold text-slate-700 border border-slate-300 px-2.5 py-1 rounded-md bg-white uppercase tracking-widest">Update Real-time</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold text-slate-800 uppercase tracking-wider bg-slate-50 border-b border-slate-200">
                                <th class="px-8 py-4">ID Transaksi</th>
                                <th class="px-8 py-4">Waktu</th>
                                <th class="px-8 py-4">Meja</th>
                                <th class="px-8 py-4">Status</th>
                                <th class="px-8 py-4 text-right">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentOrders as $order)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-8 py-5 text-sm font-bold text-slate-900">
                                    {{ $order->transaction_id }}
                                </td>
                                <td class="px-8 py-5">
                                    <p class="text-sm font-semibold text-slate-900">{{ $order->created_at->format('H:i') }} WIB</p>
                                    <p class="text-[10px] font-bold text-slate-500 mt-0.5">{{ $order->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-sm font-bold text-slate-900 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                        Meja {{ $order->table->table_number }}
                                    </span>
                                </td>
                                <td class="px-8 py-5">
                                    @php
                                    $badge = match($order->status) {
                                    'pending' => 'bg-red-100 text-red-700 border-red-200',
                                    'preparing' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'served' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'cancelled' => 'bg-slate-200 text-slate-800 border-slate-300',
                                    default => 'bg-slate-100 text-slate-700',
                                    };
                                    @endphp
                                    <span class="px-3 py-1 rounded border text-[10px] font-bold uppercase tracking-wider {{ $badge }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right font-bold text-slate-900">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <i class="fas fa-inbox text-4xl mb-3"></i>
                                        <p class="text-sm font-bold uppercase tracking-wider">Belum ada pesanan masuk</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</body>

</html>