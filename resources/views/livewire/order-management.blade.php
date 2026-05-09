<div class="p-6 space-y-8">
    {{-- <div class="relative"> --}}
    @if (session()->has('success') || session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            class="fixed top-5 right-5 z-50 p-4 rounded-lg shadow-xl text-white font-bold {{ session('success') ? 'bg-green-600' : 'bg-red-600' }}">
            {{ session('success') ?? session('error') }}
        </div>
    @endif
    {{-- </div> --}}

    <!-- TOP SECTION: NEW ORDER FORM -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-visible mt-0">
        <div class="p-4 bg-slate-50 border-b border-slate-200">
            <h2 class="text-xs font-black uppercase tracking-widest text-slate-500">Create New Order</h2>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-3">
                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Customer</label>
                <select wire:model="customer_id"
                    class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold">
                    <option value="">WALK-IN</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Type</label>
                <select wire:model="new_thread_type"
                    class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold">
                    <option value="2/60">2/60</option>
                    <option value="3/68">3/68</option>
                </select>
            </div>
            <div class="md:col-span-3 flex flex-col relative" x-data="{
                open: false,
                search: @entangle('new_shade_code'),
                shades: {{ json_encode($availableShades) }},
                get filteredShades() {
                    if (this.search === '') return [];
                    return this.shades.filter(i => i.startsWith(this.search.toUpperCase())).slice(0, 10);
                }
            }">
                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Shade</label>
                <div class="flex gap-1">
                    <input type="text" x-model="search" @focus="open = true" @click.away="open = false"
                        wire:model="new_shade_code" placeholder="SEARCH SHADE..."
                        class="flex-1 h-11 bg-slate-50 border border-slate-200 rounded-l-xl px-3 text-sm font-bold uppercase outline-none focus:ring-2 focus:ring-blue-500">

                    <!-- Quick Add Button for New Shades during ordering -->
                    <button type="button" wire:click="addNewShade"
                        class="h-11 px-3 bg-slate-100 border border-l-0 border-slate-200 rounded-r-xl hover:bg-blue-600 hover:text-white transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </button>
                </div>
                <div x-show="open && filteredShades.length > 0"
                    class="absolute z-50 w-full bg-white border border-slate-200 top-full mt-2 rounded-xl shadow-2xl max-h-52 overflow-y-auto">
                    <template x-for="shade in filteredShades" :key="shade">
                        <button type="button" @click="search = shade; open = false;"
                            class="w-full text-left p-3 hover:bg-blue-50 border-b border-slate-50 last:border-0 font-bold text-slate-800">
                            <span x-text="shade"></span>
                        </button>
                    </template>
                </div>
                {{-- <input type="text" x-model="search" @focus="open = true" @click.away="open = false"
                    wire:model="new_shade_code" placeholder="Enter Shade"
                    class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold uppercase"> --}}
            </div>
            <div class="md:col-span-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Cones</label>
                <input type="number" wire:model="new_qty_cones"
                    class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold">
            </div>
            <div class="md:col-span-2">
                <button wire:click="addItem"
                    class="w-full h-11 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all uppercase text-xs">+
                    Add Item</button>
            </div>
        </div>

        @if (count($items) > 0)
            <div class="px-6 pb-6">
                <div class="bg-blue-50 rounded-2xl p-4">
                    <table class="w-full text-xs font-bold">
                        @foreach ($items as $index => $item)
                            <tr class="border-b border-blue-100 last:border-0">
                                <td class="py-2">{{ $item['thread_type'] }}</td>
                                <td class="py-2 text-blue-600">{{ $item['shade_code'] }}</td>
                                <td class="py-2">{{ $item['qty_cones'] }} Cones</td>
                                <td class="py-2 text-right">
                                    <button wire:click="removeItem({{ $index }})"
                                        class="text-red-500">REMOVE</button>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                    <button wire:click="saveOrder"
                        class="mt-4 w-full bg-slate-800 text-white py-3 rounded-xl font-black uppercase text-xs tracking-widest">Confirm
                        & Save Entire Order</button>
                </div>
            </div>
        @endif
    </div>

    <!-- BOTTOM SECTION: MASTER REQUIREMENT TABLE -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 bg-slate-800 flex justify-between items-center">
            <h2 class="text-xs font-black uppercase tracking-widest text-white italic">Net Production Requirement</h2>
            {{-- <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter italic">Live Math Logic: Orders --}}
            {{-- - (Ready + WIP)</span> --}}
        </div>
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-400 border-b">
                <tr>
                    <th class="p-4">Material</th>
                    <th class="p-4">Ordered</th>
                    <th class="p-4">Ready (Pkg)</th>
                    <th class="p-4">In Production (WIP)</th>
                    <th class="p-4 text-blue-600">Shortfall / Needed</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($requirements as $req)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 font-black text-slate-700">{{ $req->thread_type }} <span
                                class="text-blue-600 ml-2">{{ $req->shade_code }}</span></td>
                        <td class="p-4 font-bold">{{ number_format($req->total_ordered) }}</td>
                        <td class="p-4 text-green-600 font-bold">{{ number_format($req->ready) }}</td>
                        <td class="p-4 text-orange-400 font-bold italic">{{ number_format($req->wip) }}</td>
                        <td class="p-4">
                            @if ($req->shortfall > 0)
                                <span
                                    class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter italic">
                                    NEED {{ number_format($req->shortfall) }} CONES
                                </span>
                            @else
                                <span
                                    class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter italic">
                                    STOCK READY
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- INDIVIDUAL PENDING ORDERS LIST -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mt-8">
        <div class="p-4 bg-slate-100 border-b border-slate-200">
            <h2 class="text-xs font-black uppercase tracking-widest text-slate-500">Live Pending Orders</h2>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse(\App\Models\Order::where('status', 'pending')->with('items', 'customer')->latest()->get() as $order)
                <div class="p-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-black text-slate-800">#{{ $order->order_number }}</span>
                            <span
                                class="bg-blue-100 text-blue-700 text-[9px] px-2 py-0.5 rounded-full font-bold uppercase">
                                {{ $order->customer->name ?? 'WALK-IN' }}
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500 font-medium">
                            @foreach ($order->items as $item)
                                {{ $item->qty_cones }}x {{ $item->shade_code }}
                                ({{ $item->thread_type }}){{ !$loop->last ? ' • ' : '' }}
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center gap-2 w-full md:w-auto">
                        {{-- DELIVERY COMPLETE BUTTON --}}
                        <button wire:click="completeOrder({{ $order->id }})"
                            wire:confirm="Mark this order as fully delivered? This will remove items from production requirements."
                            class="flex-1 md:flex-none h-10 px-4 bg-green-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-green-700 transition-all flex items-center justify-center gap-2">
                            ✅ COMPLETE
                        </button>

                        {{-- TRASH BUTTON --}}
                        <button wire:click="deleteOrder({{ $order->id }})"
                            wire:confirm="Are you sure? This will permanently delete this order."
                            class="h-10 px-4 bg-slate-100 text-slate-400 rounded-xl hover:bg-red-50 hover:text-red-600 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400 text-xs font-bold uppercase italic">No pending orders found.
                    Factory is at rest.</div>
            @endforelse
        </div>
    </div>
</div>
