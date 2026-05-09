<div class="p-6 bg-gray-50 min-h-screen">
    <div class="relative">
        @if (session()->has('success') || session()->has('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-5 right-5 z-50 p-4 rounded-lg shadow-xl text-white font-bold {{ session('success') ? 'bg-green-600' : 'bg-red-600' }}">
                {{ session('success') ?? session('error') }}
            </div>
        @endif
    </div>
    <div class="flex flex-wrap justify-between items-center mb-4 px-2 gap-4">
        <h2 class="text-2xl font-bold mb-4 uppercase">{{ Str::replace('_', ' ', $currentDept) }} Ledger</h2>

        <div class="flex items-center gap-4 bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex bg-slate-100 p-1 rounded-xl">
                <button wire:click="$set('viewMode', 'all')"
                    class="px-4 py-1.5 rounded-lg text-[10px] font-black uppercase transition-all {{ $viewMode == 'all' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-400' }}">
                    📜 All Records
                </button>
                <button wire:click="$set('viewMode', 'daily')"
                    class="px-4 py-1.5 rounded-lg text-[10px] font-black uppercase transition-all {{ $viewMode == 'daily' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-400' }}">
                    📅 Daily View
                </button>
            </div>

            @if ($viewMode == 'daily')
                <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-xl border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 px-2 uppercase">Filter Date:</span>
                    <input type="date" wire:model.live="filterDate"
                        class="bg-white border-none text-xs font-bold text-blue-600 rounded-lg py-1 px-2 shadow-sm focus:ring-0">
                    <button wire:click="$set('filterDate', '{{ now()->format('Y-m-d') }}')"
                        class="text-[10px] font-bold text-slate-400 hover:text-blue-600 px-2 uppercase transition-colors">
                        Today
                    </button>
                </div>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <button onclick="printLedger()"
                class="flex items-center gap-2 bg-white border border-slate-200 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase hover:bg-slate-50 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Print PDF
            </button>
        </div>
    </div>

    <div class="entry-form-container bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">

            <div class="md:col-span-2 flex flex-col">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Type</label>
                <select wire:model="thread_type"
                    class="h-11 w-full bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Type...</option>
                    <option value="2/60">2/60</option>
                    <option value="3/68">3/68</option>
                </select>
            </div>

            {{-- <div class="md:col-span-4 flex flex-col relative" x-data="{ open: true }">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">
                    Shade {{ $this->isShadeRequired() ? '(Required)' : '(Default: RAW)' }}
                </label>
                <div class="flex gap-1">
                    <input type="text" wire:model.live="shade_code" {{ $this->isShadeRequired() ? '' : 'disabled' }}
                        placeholder="{{ $this->isShadeRequired() ? 'SEARCH SHADE' : 'RAW/WHITE' }}" @focus="open = true"
                        class="flex-1 h-11 {{ $this->isShadeRequired() ? 'bg-slate-50' : 'bg-slate-200 cursor-not-allowed' }} border border-slate-200 rounded-l-xl px-3 text-sm font-bold uppercase outline-none focus:ring-2 focus:ring-blue-500">
                    @if ($this->isShadeRequired())
                        <button type="button" wire:click="addNewShade"
                            class="h-11 px-3 bg-slate-100 border border-l-0 border-slate-200 rounded-r-xl hover:bg-blue-600 hover:text-white transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                    @endif
                </div>
                @if ($this->isShadeRequired() && count($suggestedShades) > 0)
                    <div x-show="open" @click.away="open = false"
                        class="absolute z-50 w-full bg-white border border-slate-200 top-full mt-2 rounded-xl shadow-2xl max-h-52 overflow-y-auto">
                        @foreach ($suggestedShades as $s)
                            <button type="button" wire:click="$set('shade_code', '{{ $s->code }}')"
                                @click="open = false"
                                class="w-full text-left p-3 hover:bg-blue-50 border-b border-slate-50 last:border-0 font-bold text-slate-800">{{ $s->code }}</button>
                        @endforeach
                    </div>
                @endif
            </div> --}}

            {{-- <div class="md:col-span-4 flex flex-col relative" x-data="{
                open: false,
                search: @entangle('shade_code'),
                shades: {{ json_encode($allShades) }},
                get filteredShades() {
                    if (this.search === '') return [];
                    return this.shades.filter(i => i.startsWith(this.search.toUpperCase())).slice(0, 10);
                }
            }">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Shade</label>

                <div class="flex gap-1">
                    <input type="text" x-model="search" @focus="open = true" @click.away="open = false"
                        {{ $this->isShadeRequired() ? '' : 'disabled' }}
                        placeholder="{{ $this->isShadeRequired() ? 'SEARCH SHADE' : 'HW' }}"
                        class="flex-1 h-11 {{ $this->isShadeRequired() ? 'bg-slate-50' : 'bg-slate-200' }} border border-slate-200 rounded-l-xl px-3 text-sm font-bold uppercase outline-none focus:ring-2 focus:ring-blue-500">


                    <button type="button" wire:click="addNewShade"
                        class="h-11 px-3 bg-slate-100 border border-l-0 border-slate-200 rounded-r-xl hover:bg-blue-600 hover:text-white transition-all"
                        {{ $this->isShadeRequired() ? '' : 'disabled' }}>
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
             </div> --}}

            @php
                // Define the departments that only allow HW or WHITE
                $isRawDept = in_array($currentDept, ['raw_storage', 'rewind_process', 'damaged_rewind']);

                // Filter the initial list based on the department
                $availableShades = $isRawDept ? ['HW', 'WHITE'] : $allShades;
            @endphp

            <div class="md:col-span-4 flex flex-col relative" x-data="{
                open: false,
                search: @entangle('shade_code'),
                shades: {{ json_encode($availableShades) }},
                isRaw: {{ $isRawDept ? 'true' : 'false' }},
                get filteredShades() {
                    // For Raw Depts, show all options if search is empty to help the user
                    if (this.search === '' && this.isRaw) return this.shades;
                    if (this.search === '') return [];
                    return this.shades.filter(i => i.startsWith(this.search.toUpperCase())).slice(0, 10);
                }
            }">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Shade</label>

                <div class="flex gap-1">
                    {{-- The search is now always enabled for Raw Depts because they have a choice (HW vs WHITE) --}}
                    <input type="text" x-model="search" @focus="open = true" @click.away="open = false"
                        placeholder="{{ $isRawDept ? 'PICK HW OR WHITE' : ($this->isShadeRequired() ? 'SEARCH SHADE' : 'HW') }}"
                        class="flex-1 h-11 bg-slate-50 border border-slate-200 rounded-l-xl px-3 text-sm font-bold uppercase outline-none focus:ring-2 focus:ring-blue-500 transition-all">

                    {{-- We block the 'Add New' button for Raw Depts to prevent them from adding random colors to storage --}}
                    <button type="button" wire:click="addNewShade"
                        class="h-11 px-3 bg-slate-100 border border-l-0 border-slate-200 rounded-r-xl hover:bg-blue-600 hover:text-white transition-all disabled:opacity-50 disabled:hover:bg-slate-100 disabled:hover:text-current"
                        {{ $this->isShadeRequired() && !$isRawDept ? '' : 'disabled' }}>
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
            </div>

            <div class="md:col-span-2 flex flex-col">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Qty</label>
                {{-- Avoid negative values in qty --}}
                <input type="number" wire:model="qty" placeholder="0.00" min="0" onkeypress="return event.charCode != 45"
                    class="h-11 w-full bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2 flex flex-col">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Mode</label>
                <select wire:model.live="type"
                    class="h-11 w-full bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold outline-none {{ $type == 'out' ? 'text-orange-600 font-black' : '' }}">
                    <option value="in">Inward</option>
                    <option value="out">Outward</option>
                    <option value="start">⭐ Opening Balance</option>
                </select>
            </div>

            <div class="md:col-span-2 flex flex-col">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">
                    @if ($type == 'out')
                        Destination
                    @endif
                    @if ($type == 'in')
                        Source
                    @endif
                </label>
                @if ($type == 'out')
                    <select wire:model="targetDept"
                        class="h-11 w-full bg-blue-50 border-2 border-blue-400 rounded-xl px-3 text-xs font-black text-blue-700 outline-none">
                        <option value="">Select...</option>
                        @foreach (App\Models\Ledger::FLOW_RULES[$currentDept] ?? [] as $opt)
                            <option value="{{ $opt }}">{{ strtoupper(str_replace('_', ' ', $opt)) }}</option>
                        @endforeach
                    </select>
                @elseif ($type == 'in')
                    <select wire:model="targetDept"
                        class="h-11 w-full bg-blue-50 border-2 border-blue-400 rounded-xl px-3 text-xs font-black text-blue-700 outline-none">
                        <option value="">Select...</option>
                        @foreach (App\Models\Ledger::INWARD_RULES[$currentDept] ?? [] as $opt)
                            <option value="{{ $opt }}">{{ strtoupper(str_replace('_', ' ', $opt)) }}</option>
                        @endforeach
                    </select>
                @else
                    <div
                        class="h-11 w-full bg-slate-100 rounded-xl border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 font-bold italic">
                        - NA -</div>
                @endif
            </div>

            <div class="md:col-span-3 flex flex-col">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Date</label>
                <input type="date" wire:model="entry_date"
                    class="h-11 w-full bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-semibold outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="md:col-span-3 flex flex-col">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 px-1">Time</label>
                <input type="time" wire:model="entry_time"
                    class="h-11 w-full bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-semibold outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="md:col-span-6 flex gap-2">
                <button wire:click="resetForm"
                    class="h-11 flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold text-xs uppercase transition-all active:scale-95">
                    Clear Form
                </button>

                <button wire:click="addEntry" wire:loading.attr="disabled" wire:target="addEntry"
                    class="h-11 flex-[2] bg-blue-600 hover:bg-blue-700 disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-xl font-black text-sm shadow-lg shadow-blue-200 transition-all active:scale-95 uppercase flex items-center justify-center gap-2">
                    <svg wire:loading wire:target="addEntry" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span wire:loading.remove wire:target="addEntry">Add Entry</span>
                    <span wire:loading wire:target="addEntry">Saving…</span>
                </button>
            </div>
        </div>
    </div>

    @error('thread_type')
        <span class="text-[10px] text-red-500 font-bold px-1">{{ $message }}</span>
    @enderror

    @error('qty')
        <span class="text-[10px] text-red-500 font-bold px-1">{{ $message }}</span>
    @enderror

    @error('shade_code')
        <span class="text-[10px] text-red-500 font-bold px-1">{{ $message }}</span>
    @enderror


    @if (session()->has('error'))
        <div class="text-red-600 mb-4">{{ session('error') }}</div>
    @endif

    <div class="print-header">
        <h1 style="font-size: 24px; font-weight: 900; margin: 0;">FOUR SQUARE® THREADS</h1>
        <p style="font-size: 10px; text-transform: uppercase; letter-spacing: 2px; margin: 5px 0;">Bombay Thread Works
            - Daily Department Ledger</p>
        <div
            style="display: flex; justify-content: space-between; margin-top: 15px; font-weight: bold; font-size: 12px;">
            <span>DEPARTMENT: {{ strtoupper(str_replace('_', ' ', $currentDept)) }}</span>
            <span>DATE: {{ \Carbon\Carbon::parse($filterDate)->format('d-M-Y') }}</span>
        </div>
    </div>
    <table class="w-full bg-white rounded-lg overflow-hidden shadow-sm">
        <thead class="bg-gray-800 text-white text-sm">
            <tr>
                <th class="p-4 text-left">Date</th>
                <th class="p-4 text-left">Description</th>
                <th class="p-4 text-right">Inward</th>
                <th class="p-4 text-right">Outward</th>
                <th class="p-4 text-right"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($entries as $entry)
                <tr
                    class="{{ $entry->is_opening ? 'bg-amber-50/50 border-l-4 border-l-amber-400' : 'hover:bg-slate-50/50' }} transition-colors">
                    <td class="p-4 text-xs text-gray-500">
                        @if ($entry->is_opening)
                            <span class="text-amber-600">⭐ START</span>
                        @else
                            {{ $entry->entry_date }} {{ $entry->entry_time }}
                        @endif
                    </td>
                    <td class="p-4 font-medium">
                        {{ $entry->thread_type }} - {{ $entry->shade_code }}
                        @if ($entry->additional_info)
                            <div class="text-xs text-blue-500 italic">{{ $entry->additional_info }}</div>
                        @endif
                    </td>
                    <td class="p-4 text-right text-green-600 font-bold">{{ $entry->qty_in ?: '-' }}</td>
                    <td class="p-4 text-right text-red-600 font-bold">{{ $entry->qty_out ?: '-' }}</td>

                    <td class="p-4 text-right">
                        <button wire:click="confirmDelete({{ $entry->id }})"
                            class="text-red-500 hover:text-red-700 p-1" title="Delete Entry">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-12 text-center text-slate-400 text-xs italic font-medium">
                        No entries found for {{ \Carbon\Carbon::parse($filterDate)->format('d M, Y') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot class="bg-slate-100 border-t-2 border-slate-300">
            <tr class="font-black text-slate-800">
                <td colspan="2" class="p-4 text-right uppercase tracking-wider">Total Daily Volume:</td>
                <td class="p-4 text-right text-green-400 text-lg">
                    {{ number_format($entries->where('is_opening', false)->sum('qty_in'), 1) }}
                </td>
                <td class="p-4 text-right text-red-400 text-lg">
                    {{ number_format($entries->sum('qty_out'), 1) }}
                </td>
                <td> </td>
            </tr>
        </tfoot>
    </table>
    @if ($showConversionModal)
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-xl shadow-2xl max-w-sm w-full mx-4">
                <div class="text-center mb-5">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Conversion Check</h3>
                    <p class="text-slate-500 mt-2 text-sm">
                        <span class="font-bold text-slate-700">{{ $qty }} rolls</span> are moving to Packaging.<br>
                        How many cones were successfully produced?
                    </p>
                </div>
                <div class="mb-5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">
                        Converted Cones
                    </label>
                    <input type="number" wire:model="converted_qty" placeholder="Enter cone count" min="0.1" step="any"
                        onkeypress="return event.charCode != 45"
                        class="h-11 w-full bg-slate-50 border border-slate-200 rounded-xl px-3 text-sm font-bold outline-none focus:ring-2 focus:ring-blue-500"
                        autofocus>
                    @error('converted_qty')
                        <span class="text-[10px] text-red-500 font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex gap-3">
                    <button wire:click="cancelConversion"
                        class="flex-1 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition">
                        Cancel
                    </button>
                    <button wire:click="confirmConversion"
                        class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if ($showDeleteModal)
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-xl shadow-2xl max-w-sm w-full mx-4">
                <div class="text-center">
                    <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Confirm Deletion</h3>
                    <p class="text-slate-500 mt-2">Warning: This will also remove any linked transfers in the next
                        department. This action cannot be undone.</p>
                </div>
                <div class="mt-6 flex gap-3">
                    <button wire:click="cancelDelete"
                        class="flex-1 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition">Cancel</button>
                    <button wire:click="deleteEntry"
                        class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function printLedger() {
        // 1. Capture the current title
        const originalTitle = document.title;

        // 2. Build the new filename: BTW_Dept_Date
        const dept = "{{ strtoupper(str_replace('_', ' ', $currentDept)) }}";
        const date = "{{ $filterDate }}";
        const fileName = `BTW_Ledger_${dept}_${date}`;

        // 3. Set the title (Browser uses this as the default PDF name)
        document.title = fileName;

        // 4. Print
        setTimeout(() => {
            window.print();

            // 5. Restore original title after a slight delay
            setTimeout(() => {
                document.title = originalTitle;
            }, 1000);
        }, 100);
    }
</script>
