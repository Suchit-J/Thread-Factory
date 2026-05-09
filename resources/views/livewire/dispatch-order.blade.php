<div class="max-w-6xl mx-auto p-6 bg-slate-50 min-h-screen">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Selecting
                Dealer</label>
            <select wire:model.live="selected_customer"
                class="w-full h-12 bg-slate-50 border border-slate-200 rounded-xl px-4 font-bold text-blue-600 outline-none">
                <option value="">Choose Customer...</option>
                @foreach ($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Dispatch
                Date</label>
            <input type="date" wire:model="dispatch_date"
                class="w-full h-12 bg-slate-50 border border-slate-200 rounded-xl px-4 font-bold outline-none">
        </div>
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Thread
                Type</label>
            <div class="flex gap-2">
                <button wire:click="$set('thread_type', '2/60')"
                    class="flex-1 h-12 rounded-xl font-black text-xs {{ $thread_type == '2/60' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-500' }}">5000
                    MTR</button>
                <button wire:click="$set('thread_type', '3/68')"
                    class="flex-1 h-12 rounded-xl font-black text-xs {{ $thread_type == '3/68' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-500' }}">400
                    MTR</button>
            </div>
        </div>
        <div>
            <div class="flex items-end gap-2">
                <button wire:click="resetOrder"
                    class="h-12 px-4 bg-slate-100 text-slate-500 rounded-xl font-bold text-[10px] uppercase hover:bg-red-50 hover:text-red-600 transition-all">
                    Clear All
                </button>
            </div>
        </div>
    </div>

    @if (session()->has('error'))
        <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-4 text-red-700 font-bold animate-pulse">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
        <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <h3 class="font-black text-slate-800 uppercase text-xs tracking-tighter">Add Shades to Order</h3>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search Shade..."
                class="h-9 px-4 rounded-lg border border-slate-200 text-xs font-bold outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-400">
                <tr>
                    <th class="p-4">Shade</th>
                    <th class="p-4 w-32">Boxes</th>
                    <th class="p-4 w-32">Cones</th>
                    <th class="p-4 w-24"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach ($shades as $shade)
                    <tr x-data="{ b: 0, c: 0 }">
                        <td class="p-4 font-black text-slate-700">{{ $shade->code }}</td>
                        <td class="p-4"><input type="number" x-model="b"
                                class="w-full h-10 border border-slate-200 rounded-lg text-center font-bold"
                                min="0" onkeypress="return event.charCode != 45"></td>
                        <td class="p-4"><input type="number" x-model="c"
                                class="w-full h-10 border border-slate-200 rounded-lg text-center font-bold"
                                min="0" onkeypress="return event.charCode != 45"></td>
                        <td class="p-4">
                            <button @click="$wire.addItem('{{ $shade->code }}', b, c); b=0; c=0;"
                                class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg font-black text-[10px] hover:bg-blue-600 hover:text-white transition-all uppercase">Add</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if (count($items) > 0)
        <div class="bg-emerald-50 p-6 rounded-2xl border-2 border-emerald-100 shadow-xl shadow-emerald-100/20">
            <h2 class="font-black text-emerald-900 uppercase text-xs tracking-widest mb-4">Pending Dispatch List</h2>
            <div class="space-y-3">
                @foreach ($items as $index => $item)
                    <div
                        class="flex items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-emerald-200">
                        <div class="flex gap-4">
                            <span
                                class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg text-xs font-black">{{ $item['thread_type'] }}</span>
                            <span class="font-black text-slate-800">{{ $item['shade'] }}</span>
                        </div>
                        <div class="flex gap-8 items-center">
                            <div class="text-[10px] font-bold text-slate-400">BOXES: <span
                                    class="text-slate-800">{{ $item['boxes'] }}</span></div>
                            <div class="text-[10px] font-bold text-slate-400">CONES: <span
                                    class="text-slate-800">{{ $item['cones'] }}</span></div>
                            <div class="text-xs font-black text-emerald-600">TOTAL: {{ $item['total_qty'] }} units
                            </div>
                            <button wire:click="removeItem({{ $index }})"
                                class="text-red-400 hover:text-red-600 p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button wire:click="submitOrder" wire:loading.attr="disabled" wire:target="submitOrder"
                class="w-full mt-6 bg-emerald-600 h-14 rounded-2xl text-white font-black uppercase tracking-tighter shadow-lg shadow-emerald-200 hover:bg-emerald-700 disabled:opacity-60 disabled:cursor-not-allowed transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                <svg wire:loading wire:target="submitOrder" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
                <span wire:loading.remove wire:target="submitOrder">Complete Dispatch to Dealer</span>
                <span wire:loading wire:target="submitOrder">Processing…</span>
            </button>
        </div>
    @endif
</div>
