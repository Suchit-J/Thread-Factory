<div class="max-w-5xl mx-auto p-6">
    {{-- <div class="flex justify-between items-center mb-6"> --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 uppercase italic">Dispatch Archive</h1>
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">Bombay Thread Works Order History
            </p>
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto">
            <div class="relative flex-1">
                <input type="text" wire:model.live="searchTerm" placeholder="Search Dealer Name..."
                    class="w-full h-11 px-4 rounded-xl border border-slate-200 text-xs font-bold outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
            </div>
            <a href="{{ route('export.dispatch') }}"
                class="flex items-center gap-2 bg-white border border-slate-200 px-4 h-11 rounded-xl text-xs font-black uppercase hover:bg-slate-50 transition-all shadow-sm">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
            <a href="{{ route('dispatch') }}"
                class="bg-blue-600 text-white px-6 py-2 rounded-xl text-xs font-black uppercase shadow-lg shadow-blue-200 flex items-center h-11">
                New Order
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-6">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                <tr>
                    <th class="p-4">Date & Time</th>
                    <th class="p-4">Dealer</th>
                    <th class="p-4">Type</th>
                    <th class="p-4 text-center">Items</th>
                    <th class="p-4 text-right">Total Units</th>
                    <th class="p-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach ($history as $order)
                    @php
                        // Grouping logic for the row
                        $uniqueTypes = $order->items->pluck('thread_type')->unique()->implode(', ');
                        $totalCones = $order->items->sum('qty_cones');
                        $shadeCount = $order->items->count();
                    @endphp
                    {{-- <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4">
                            <div class="text-sm font-black text-slate-800">{{ $order->entry_date }}</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $order->entry_time }}</div>
                        </td>
                        <td class="p-4">
                            <div class="font-black text-blue-600">{{ $order->customer->name ?? 'WALK-IN' }}</div>
                            <div class="text-[10px] font-bold text-slate-400">{{ $order->customer->city ?? '-' }}</div>
                        </td>
                        <td class="p-4 font-bold text-xs uppercase text-slate-500">{{ $order->thread_type }}</td>
                        <td class="p-4 text-center font-bold text-slate-800">{{ $order->shade_count }} Shades</td>
                        <td class="p-4 text-right font-black text-slate-900">{{ number_format($order->total_units) }}
                        </td>
                        <td class="p-4 text-right">
                            <a
                            href="/print-dispatch?date={{ $order->entry_date }}&time={{ $order->entry_time }}&customer={{ $order->customer_id }}"
                            href="{{ route('print.dispatch', ['token' => Illuminate\Support\Facades\Crypt::encryptString($order->entry_date . '|' . $order->entry_time . '|' . ($order->customer_id ?? 'null'))]) }}"
                                target="_blank"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase shadow-lg shadow-blue-100 transition-all flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Print Packing List
                            </a>
                        </td>
                    </tr> --}}
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-6">
                            <div class="text-sm font-black text-slate-800">{{ $order->created_at->format('Y-m-d') }}
                            </div>
                            <div class="text-[10px] font-bold text-slate-400">{{ $order->created_at->format('H:i') }}
                            </div>
                        </td>
                        <td class="p-6 text-blue-600 font-black uppercase italic">
                            {{ $order->customer->name ?? 'WALK-IN' }}
                            <div class="text-[10px] text-slate-400 font-bold">{{ $order->customer->city ?? '-' }}</div>
                        </td>
                        <td class="p-6 text-xs font-bold text-slate-600">{{ $uniqueTypes }}</td>
                        <td class="p-6 text-sm font-black text-slate-800">{{ $shadeCount }} Shades</td>
                        <td class="p-6 text-sm font-black text-slate-800">{{ number_format($totalCones) }}</td>
                        <td class="p-6 text-right">
                            <a href="{{ route('order-details', $order->id) }}"
                                class="inline-flex items-center gap-2 px-6 py-3 bg-white border-2 border-slate-100 text-slate-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:border-blue-600 hover:text-blue-600 transition-all">
                                👁️ View Details
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- <div class="mt-4 px-2">
        {{ $orders->links() }}
    </div> --}}
    <div class="p-6 border-t border-slate-50">
        {{ $history->links() }}
    </div>
</div>
