<div class="p-6 space-y-6">
    <!-- Header with Order Info -->
    <div class="flex justify-between items-end">
        <div>
            <a href="{{ route('dispatch.history') }}" class="text-[12px] font-black text-blue-600 uppercase tracking-widest hover:underline">← Back to History</a>
            <h1 class="text-2xl font-black text-slate-800 uppercase italic">Order #{{ $order->order_number }}</h1>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-tighter">
                Dealer: {{ $order->customer->name ?? 'WALK-IN' }} • {{ $order->created_at->format('M d, Y - H:i') }}
            </p>
        </div>

        {{-- Move the Print button here, as a secondary action --}}
        <a href="{{ route('print.dispatch', Crypt::encryptString($order->id)) }}" target="_blank"
           class="h-11 px-6 bg-slate-800 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-700 transition-all flex items-center gap-2">
            🖨️ Generate PDF
        </a>
    </div>

    <!-- The Details Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-[10px] uppercase font-black text-slate-400">
                <tr>
                    <th class="p-6">Thread Type</th>
                    <th class="p-6">Shade Code</th>
                    <th class="p-6 text-right">Quantity (Cones)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="p-6 text-sm font-bold text-slate-600">{{ $item->thread_type }}</td>
                    <td class="p-6">
                        <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-black uppercase">
                            {{ $item->shade_code }}
                        </span>
                    </td>
                    <td class="p-6 text-right font-black text-slate-800 text-lg">
                        {{ number_format($item->qty_cones) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            {{-- Footer for Totals --}}
            <tfoot class="bg-slate-50/50 border-t-2 border-slate-100">
                <tr>
                    <td colspan="2" class="p-6 text-right text-[10px] font-black uppercase text-slate-400">Total Order Volume:</td>
                    <td class="p-6 text-right font-black text-blue-600 text-xl">
                        {{ number_format($order->items->sum('qty_cones')) }} <span class="text-[10px] uppercase">Cones</span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
