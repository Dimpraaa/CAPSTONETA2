@php
$minutesElapsed = (int) $order->created_at->diffInMinutes(now());

$isCompleted = $type === 'completed';
$isOverdue = !$isCompleted && $minutesElapsed >= 15;
$isWarning = !$isCompleted && $minutesElapsed >= 10 && $minutesElapsed < 15;

    $cardClassType='order-card-' . $type;

    $borderClass='border-slate-600' ;
    if (!$isCompleted) {
    if ($isOverdue) {
    $borderClass='order-overdue' ;
    } elseif ($isWarning) {
    $borderClass='border-yellow-500' ;
    } else {
    if ($type==='billing' ) $borderClass='border-red-500' ;
    elseif ($type==='cooking' ) $borderClass='border-blue-500' ;
    elseif ($type==='serving' ) $borderClass='border-emerald-500' ;
    }
    }
    @endphp

    <div class="{{ $cardClassType }} relative bg-[#1e293b]/80 backdrop-blur-sm rounded-2xl border-l-4 {{ $borderClass }} shadow-lg overflow-hidden transition-all duration-300 ring-1 ring-white/5 hover:ring-white/10 group {{ $isCompleted ? 'opacity-60 grayscale-[30%]' : '' }}">

    <div class="p-3.5 border-b border-slate-700/60 flex justify-between items-center bg-slate-900/40">
        <div class="flex items-center gap-3">
            <div class="bg-[#0B1120] rounded-xl px-3 py-1.5 border {{ $order->order_type == 'take_away' ? 'border-orange-500/50 bg-orange-500/10' : 'border-slate-700' }} shadow-inner text-center min-w-[3.5rem]">
                @if($order->order_type == 'take_away')
                <p class="text-[9px] font-black text-orange-400 uppercase tracking-widest mb-0.5">Tipe</p>
                <h3 class="text-sm font-black {{ $isCompleted ? 'text-slate-500' : 'text-orange-400' }} leading-none mt-1 mb-1">
                    <i class="fas fa-shopping-bag"></i>
                </h3>
                @else
                <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Meja</p>
                <h3 class="text-2xl font-black {{ $isCompleted ? 'text-slate-500' : 'text-white' }} leading-none">{{ $order->table->table_number ?? '-' }}</h3>
                @endif
            </div>

            <div class="flex flex-col">
                <span class="text-[10px] font-mono text-slate-500 font-semibold uppercase tracking-wider">#{{ substr($order->transaction_id, -6) }}</span>
                <span class="text-xs font-black {{ $isCompleted ? 'text-slate-500' : 'text-orange-500' }} mt-0.5 flex items-center gap-1">
                    <i class="far fa-clock"></i> {{ $order->created_at->format('H:i') }}
                </span>
            </div>
        </div>

        <div class="text-right flex flex-col items-end justify-center">
            @if(!$isCompleted)
            @if($isOverdue)
            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold bg-red-500/20 text-red-400 px-2 py-1 rounded-md border border-red-500/30">
                <i class="fas fa-exclamation-triangle"></i> Telat {{ $minutesElapsed }} mnt
            </span>
            @elseif($isWarning)
            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold bg-yellow-500/20 text-yellow-400 px-2 py-1 rounded-md border border-yellow-500/30">
                <i class="fas fa-hourglass-half"></i> {{ $order->created_at->diffForHumans(null, true) }}
            </span>
            @else
            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold bg-slate-800 text-slate-400 px-2 py-1 rounded-md border border-slate-700">
                {{ $order->created_at->diffForHumans() }}
            </span>
            @endif
            @endif
        </div>
    </div>

    <div class="p-4 space-y-3">
        @foreach($order->items as $item)
        <div class="flex items-start gap-3 relative pb-2 border-b border-slate-700/30 last:border-0 last:pb-0">
            <span class="bg-slate-900 text-orange-500 font-black px-2 py-1 rounded-lg text-xs border border-slate-700 shadow-sm shrink-0">
                {{ $item->quantity }}x
            </span>

            <div class="flex-1 pt-0.5">
                <p class="text-sm font-bold {{ $isCompleted ? 'text-slate-500 line-through' : 'text-slate-200' }} leading-tight">
                    {{ $item->menu->name }}
                </p>
                @if($item->notes)
                <div class="mt-1.5 flex items-start gap-1.5">
                    <i class="fas fa-comment-dots text-[10px] text-orange-400/80 mt-0.5"></i>
                    <p class="text-[11px] text-orange-300/90 font-medium italic leading-snug bg-orange-500/10 px-2 py-1 rounded border border-orange-500/20">
                        {{ $item->notes }}
                    </p>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @if(!$isCompleted)
    <div class="p-2.5 bg-[#0B1120]/80 flex gap-2 border-t border-slate-700/50">

        @if($type === 'billing')
        <div class="flex-1">
            <button type="button" onclick="openCashModal('{{ route('admin.order.confirmPayment', $order->id) }}', '{{ $order->total_price }}')" class="w-full bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-400 text-white text-[11px] font-black py-2.5 rounded-xl uppercase tracking-widest transition-all shadow-lg shadow-red-500/20 active:scale-95 flex items-center justify-center">
                <i class="fas fa-check-circle mr-1.5"></i> Lunas Tunai
            </button>
        </div>

        @elseif($type === 'cooking')
        <form action="{{ route('order.status', $order->id) }}" method="POST" class="flex-1">
            @csrf
            <input type="hidden" name="status" value="preparing">
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white text-[11px] font-black py-2.5 rounded-xl uppercase tracking-widest transition-all shadow-lg shadow-blue-500/20 active:scale-95 flex justify-center items-center">
                <i class="fas fa-fire mr-1.5"></i> Masak
            </button>
        </form>

        @elseif($type === 'serving')
        <form action="{{ route('order.status', $order->id) }}" method="POST" class="flex-1">
            @csrf
            <input type="hidden" name="status" value="served">
            <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white text-[11px] font-black py-2.5 rounded-xl uppercase tracking-widest transition-all shadow-lg shadow-emerald-500/20 active:scale-95 flex justify-center items-center">
                <i class="fas fa-bell mr-1.5"></i> Sajikan
            </button>
        </form>
        @endif

        <form action="{{ route('order.status', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
            @csrf
            <input type="hidden" name="status" value="cancelled">
            <button type="submit" class="w-11 h-full bg-slate-800/80 hover:bg-red-500 hover:text-white text-slate-500 border border-slate-700 hover:border-red-500 rounded-xl transition-all flex items-center justify-center group" title="Batalkan Pesanan">
                <i class="fas fa-trash-alt text-xs group-hover:scale-110 transition-transform"></i>
            </button>
        </form>
    </div>
    @endif
    </div>