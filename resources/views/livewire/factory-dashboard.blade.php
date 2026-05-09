<div class="p-6 bg-slate-50 min-h-screen">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tighter">Live Operations</h1>
            <p class="text-slate-500 text-xs font-bold mt-1 uppercase tracking-widest">Four Square® Digital Inventory
                Management</p>
        </div>
        <div class="flex bg-slate-100 p-1 rounded-xl">
            <button wire:click="$set('viewMode', 'all')"
                class="px-4 py-2 rounded-lg text-[10px] font-black uppercase transition-all {{ $viewMode == 'all' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-400' }}">
                🌍 Complete Overview
            </button>
            <button wire:click="$set('viewMode', 'daily')"
                class="px-4 py-2 rounded-lg text-[10px] font-black uppercase transition-all {{ $viewMode == 'daily' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-400' }}">
                📅 Daily Filter
            </button>
        </div>

        @if ($viewMode == 'daily')
            <div class="flex items-center gap-2 bg-white p-2 rounded-2xl shadow-sm border border-slate-200">
                <div class="px-3">
                    <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest">Viewing Records
                        For:</label>
                    <input type="date" wire:model.live.debounce.300ms="filterDate"
                        class="text-sm font-bold text-blue-600 outline-none border-none p-0 focus:ring-0">
                </div>
                <button wire:click="$set('filterDate', '{{ now()->format('Y-m-d') }}')"
                    class="bg-slate-100 hover:bg-slate-200 p-2 rounded-xl transition-colors" title="Reset to Today">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
        @endif

        <!-- Search & Filter Controls -->
    <div class="flex items-center gap-3 w-full md:w-auto">
        <div class="relative flex-1 md:w-64">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <span class="text-slate-400 text-xs">🔍</span>
            </div>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="SEARCH SHADE CODE..."
                class="w-full h-11 pl-10 pr-4 bg-white border border-slate-200 rounded-2xl text-[11px] font-black uppercase tracking-tighter outline-none focus:ring-2 focus:ring-blue-500 transition-all shadow-sm"
            >
        </div>
    </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('export.stock') }}"
                class="flex items-center gap-2 bg-white border border-slate-200 px-3 py-2.5 rounded-xl text-[11px] font-black uppercase hover:bg-slate-50 transition-all shadow-sm">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
            <div class="flex items-center gap-2 bg-white p-3 rounded-2xl shadow-sm border border-slate-200">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <div class="text-right">
                    <div class="text-xs font-bold text-slate-400">Live · {{ now()->format('h:i:s A') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Stats Bar --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Ready Stock</p>
                <p class="text-2xl font-black text-slate-900 leading-tight">{{ number_format($kpis['total_cones']) }}</p>
                <p class="text-[10px] text-emerald-600 font-bold">cones in packaging</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pending Orders</p>
                <p class="text-2xl font-black {{ $kpis['pending_orders'] > 0 ? 'text-blue-600' : 'text-slate-900' }} leading-tight">{{ $kpis['pending_orders'] }}</p>
                <p class="text-[10px] text-slate-400 font-bold">awaiting fulfillment</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Dispatched Today</p>
                <p class="text-2xl font-black text-slate-900 leading-tight">{{ number_format($kpis['dispatched_today']) }}</p>
                <p class="text-[10px] text-purple-600 font-bold">cones shipped</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Faulty This Week</p>
                <p class="text-2xl font-black {{ $kpis['faulty_this_week'] > 0 ? 'text-red-600' : 'text-slate-900' }} leading-tight">{{ number_format($kpis['faulty_this_week']) }}</p>
                <p class="text-[10px] text-red-400 font-bold">rolls damaged</p>
            </div>
        </div>
    </div>

    <div
        class="relative overflow-x-auto overflow-y-auto max-h-[75vh] rounded-2xl border border-slate-800 shadow-2xl bg-white custom-scrollbar [scrollbar-gutter:stable]">
        <table class="w-full text-left border-collapse min-w-full">
            {{-- <thead> --}}
            <thead class="sticky top-0 z-40 bg-slate-900 text-white shadow-md">
                <tr class="text-[12px] uppercase tracking-widest font-black text-white">
                    {{-- <tr> --}}
                    <th class="p-4 sticky left-0 z-30 w-48 bg-slate-800 rounded-tl-2xl">Material</th>
                    <th colspan="4" class="p-2 bg-blue-600 text-center border-l border-blue-500">Zone A: Prep (Raw)
                    </th>
                    <th colspan="6" class="p-2 bg-purple-600 text-center border-l border-purple-500">Zone B:
                        Processing (Color)</th>
                    <th colspan="2" class="p-2 bg-green-600 text-center border-l border-green-500">Zone C: Finish
                    </th>
                    <th colspan="2" class="p-4 bg-slate-800 text-right rounded-tr-2xl border-l border-slate-700">
                        Inventory Total</th>
                </tr>
                <tr class="text-[10px] uppercase font-bold text-slate-500 bg-slate-50 border-b border-slate-200">
                    <th class="p-3 sticky left-0 z-30">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] uppercase font-bold text-slate-500">Thread & Shade</span>

                            <select wire:model.live="selectedThreadType"
                                class="bg-transparent text-[9px] font-black text-blue-600 border-none p-0 focus:ring-0 cursor-pointer uppercase">
                                <option value="all">Show All</option>
                                <option value="2/60">5000m Only</option>
                                <option value="3/68">400m Only</option>
                            </select>
                        </div>
                    </th>
                    <th class="p-2 text-center border-l border-slate-200">Raw</th>
                    <th class="p-2 text-center">Rewnd</th>
                    <th class="p-2 text-center text-red-500">Dmg</th>
                    <th class="p-2 text-center">Stk</th>
                    <th class="p-2 text-center border-l border-slate-200">Dyeing</th>
                    <th class="p-2 text-center">Wet</th>
                    <th class="p-2 text-center text-red-500">Flty</th>
                    <th class="p-1 text-center text-red-500">Fd Rewnd</th>
                    <th class="p-2 text-center text-red-500">Fd Stk</th>
                    <th class="p-2 text-center">Oven</th>
                    <th class="p-2 text-center border-l border-slate-200">Coning (Rolls)</th>
                    <th class="p-2 text-center">Pkg (Cones)</th>
                    <th class="p-3 text-right">WIP (RLS)</th>
                    <th class="p-3 text-right border-l border-slate-200">FG (CONES)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($stocks as $stock)
                    {{-- @php
                        $total =
                            $stock->raw_bal +
                            $stock->rewind_bal +
                            $stock->dmg_rew_bal +
                            $stock->rew_stk_bal +
                            $stock->dyeing_bal +
                            $stock->wet_stk_bal +
                            $stock->faulty_bal +
                            $stock->fd_rew_bal +
                            $stock->fd_rew_stk_bal +
                            $stock->oven_bal +
                            $stock->coning_bal +
                            $stock->pkg_bal;
                    @endphp --}}
                    <tr class=" group hover:bg-blue-50/50 transition-colors">
                        {{-- <td class="p-3"> --}}
                        <td
                            class="p-4 sticky left-0 w-48 bg-white z-10 border-r border-slate-100 group-hover:bg-blue-50">
                            <div class="font-black text-slate-800 text-sm">{{ $stock->thread_type === '2/60' ? '5000m' : '400m' }}</div>
                            <div
                                class="text-[10px] font-bold {{ $stock->shade_code == 'HW' ? 'text-slate-400' : 'text-blue-600' }}">
                                {{ $stock->shade_code }}
                            </div>
                        </td>
                        <td class="p-2 text-center text-xs font-bold">{{ number_format($stock->raw_bal, 0) ?: '-' }}
                        </td>
                        <td class="p-2 text-center text-xs font-bold">{{ number_format($stock->rewind_bal, 0) ?: '-' }}</td>
                        <td class="p-2 text-center text-xs font-bold text-red-400">{{ number_format($stock->dmg_rew_bal, 0) ?: '-' }}</td>
                        <td class="p-2 text-center text-xs font-bold">{{ number_format($stock->rew_stk_bal, 0) ?: '-' }}</td>
                        <td class="p-2 text-center text-xs font-bold bg-purple-50/30">{{ number_format($stock->dyeing_bal, 0) ?: '-' }}
                        </td>
                        <td class="p-2 text-center text-xs font-bold bg-purple-50/30">{{ number_format($stock->wet_stk_bal, 0) ?: '-' }}
                        </td>
                        <td class="p-2 text-center text-xs font-bold bg-purple-50/30 text-red-400">
                            {{ number_format($stock->faulty_bal, 0) ?: '-' }}</td>
                        <td class="p-2 text-center text-xs font-bold bg-purple-50/30 text-red-400">
                            {{ number_format($stock->fd_rew_bal, 0) ?: '-' }}</td>
                        <td class="p-2 text-center text-xs font-bold bg-purple-50/30 text-red-400">
                            {{ number_format($stock->fd_rew_stk_bal, 0) ?: '-' }}</td>
                        <td class="p-2 text-center text-xs font-bold bg-purple-50/30">{{ number_format($stock->oven_bal, 0) ?: '-' }}
                        </td>

                        {{-- <td class="p-2 text-center text-xs font-bold">{{ $stock->coning_bal ?: '-' }}</td> --}}
                        <td class="p-4 text-right bg-blue-50/50">
                            <span class="font-black text-blue-700">{{ number_format($stock->coning_bal, 0) }}</span>
                            <span class="text-[8px] font-black text-blue-300 ml-0.5">RLS</span>
                        </td>

                        {{-- <td class="p-2 text-center text-xs font-bold">{{ $stock->pkg_bal ?: '-' }}</td> --}}
                        <td class="p-4 text-right bg-emerald-50/50">
                            <span class="font-black text-emerald-700">{{ number_format($stock->pkg_bal, 1) }}</span>
                            <span class="text-[8px] font-black text-emerald-300 ml-0.5">CNS</span>
                        </td>

                        {{-- <td class="p-3 text-right font-black text-slate-900 bg-slate-50 border-l border-slate-200">
                            {{ number_format($total, 1) }}
                        </td> --}}
                        <td class="p-4 text-right bg-slate-50 font-black text-slate-900 border-l border-slate-100">
                            {{ number_format($stock->total_wip_rolls, 0) }}
                        </td>
                        <td class="p-4 text-right bg-emerald-50/30 font-black text-emerald-700">
                            {{ number_format($stock->total_finished_cones, 1) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-4">Recent System Logs</h3>
        <div class="bg-white rounded-xl border border-slate-200 p-2">
            {{-- @php $logs = \App\Models\AuditLog::latest()->take(5)->get(); @endphp --}}
            @forelse($logs as $log)
                <div class="p-3 border-b last:border-0 flex gap-4 items-center">
                    <span class="text-[10px] font-bold bg-red-100 text-red-600 px-2 py-1 rounded uppercase shrink-0">{{ $log->action }}</span>
                    <span class="text-xs text-slate-600 flex-1">{{ $log->details }}</span>
                    @if($log->user_name)
                        <span class="text-[10px] font-bold text-slate-500 shrink-0">by {{ $log->user_name }}</span>
                    @endif
                    <span class="text-[10px] font-bold text-slate-400 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <div class="p-4 text-center text-slate-400 text-xs italic">No activity logs found.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
    // Refresh the time every minute to prove the dashboard is live
    // setInterval(() => {
    //     location.reload();
    // }, 60000); // Auto-refresh the dashboard every 60 seconds
</script>
