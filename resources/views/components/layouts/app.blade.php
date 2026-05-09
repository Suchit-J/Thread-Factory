<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logo-favicon.png') }}" type="image/x-icon">
    <title>{{ $title ?? 'Thread Inventory' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {

            /* 1. Hide everything unnecessary */
            nav,
            .no-print,
            button,
            .entry-form-container,
            .alert-box {
                display: none !important;
            }

            /* 2. Reset layout for A4 Paper */
            body {
                background-color: white !important;
                margin: 0;
                padding: 0;
            }

            .container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* 3. Professional PDF Header (Only visible on Print) */
            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 2px solid #1e293b;
                padding-bottom: 10px;
            }

            /* 4. Table Polish */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 12px !important;
            }

            th {
                background-color: #f1f5f9 !important;
                color: black !important;
            }

            td,
            th {
                border: 1px solid #e2e8f0 !important;
                padding: 8px !important;
            }

            /* 5. Highlight Opening Balance in Grayscale for B&W Printers */
            .is-opening-row {
                background-color: #fafaf a !important;
                font-style: italic;
            }
        }

        /* Hide this header on the actual web screen */
        .print-header {
            display: none;
        }

        .custom-scrollbar::-webkit-scrollbar {
            height: 8px;
            /* Height of horizontal scroll */
            width: 8px;
            /* Width of vertical scroll */
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #0f172a;
            /* Slate-900 */
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #334155;
            /* Slate-700 */
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #475569;
            /* Slate-600 */
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            border-radius: 10px;
        }
    </style>

    @livewireStyles
</head>

<body class="bg-gray-100">
    <nav class="bg-slate-950 border-b border-slate-800 sticky top-0 z-50 shadow-2xl">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between mb-6">
                <a href="/" class="flex items-center gap-4 group">
                    <div class="bg-white p-1.5 rounded-xl shadow-lg group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/logo.png') }}" alt="BTW Logo" class="h-10 w-auto object-contain">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white font-black tracking-tighter text-2xl leading-none italic">FOUR
                            SQUARE®</span>
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em] mt-1.5">Bombay
                            Thread Works</span>
                    </div>
                </a>

                <div class="flex items-center gap-3">
                    <a href="/"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-2.5 rounded-xl font-black text-xs uppercase shadow-lg shadow-blue-500/20 transition-all active:scale-95">
                        Main Overview
                    </a>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between border-t border-slate-800/50 pt-4 gap-4">
                {{-- <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-[13px] font-black uppercase">
                    <div class="flex gap-5">
                        <a href="/ledger/raw_storage"
                        class="{{ request()->is('ledger/raw_storage') ? 'underline text-slate-400 hover:text-white' : 'text-slate-400 hover:text-white' }} transition-colors"
                        >Raw</a>
                        <a href="/ledger/raw_storage"
                            @class([
                                'px-3 py-2 text-sm font-medium rounded-md transition-all',
                                'text-slate-300 hover:text-white hover:bg-slate-800',
                                'text-white font-semibold border-b-2 border-white bg-slate-800/40' => request()->is('ledger/raw_storage'),
                            ])>
                        RAW
                        </a>
                        <a href="/ledger/rewind_process"
                            class="text-slate-400 hover:text-white transition-colors">Rewind</a>
                        <a href="/ledger/damaged_rewind"
                            class="text-red-500/80 hover:text-red-400 transition-colors">Dmg-Rew</a>
                        <a href="/ledger/rewind_storage"
                            class="text-slate-400 hover:text-white transition-colors">Rew-Stg</a>
                    </div>

                    <div class="flex gap-5 border-l border-slate-800 pl-6">
                        <a href="/ledger/dyeing"
                            class="text-purple-400 hover:text-purple-300 transition-colors">Dyeing</a>
                        <a href="/ledger/wet_storage"
                            class="text-slate-400 hover:text-white transition-colors">Wet-Stg</a>
                        <a href="/ledger/faulty_dyed"
                            class="text-red-500/80 hover:text-red-400 transition-colors">Dmg-Dye</a>
                        <a href="/ledger/fd_rewind_process"
                            class="text-purple-400/70 hover:text-purple-300 transition-colors">FD-Rew</a>
                        <a href="/ledger/fd_rewind_storage"
                            class="text-purple-400/70 hover:text-purple-300 transition-colors">FD-Stg</a>
                        <a href="/ledger/oven" class="text-orange-400 hover:text-orange-300 transition-colors">Oven</a>
                    </div>

                    <div class="flex gap-5 border-l border-slate-800 pl-6">
                        <a href="/ledger/coning" class="text-slate-400 hover:text-white transition-colors">Coning</a>
                        <a href="/ledger/packaging" class="text-slate-400 hover:text-white transition-colors">Pkg</a>
                        <a href="/ledger/dispatched"
                            class="text-green-500 font-black hover:text-green-400 transition-colors">Dispatch</a>
                    </div>
                </div> --}}
                @php
                    $link = 'px-1 pb-1 border-b-2 transition-all text-sm';
                @endphp

                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-[13px] uppercase">
                    {{-- GROUP 1 --}}
                    <div class="flex items-center gap-5">
                        <a href="/ledger/raw_storage" @class([
                            $link,
                            'text-slate-400 border-transparent hover:text-white hover:border-slate-600',
                            'text-white border-white font-semibold' => request()->is(
                                'ledger/raw_storage'),
                        ])>
                            RAW
                        </a>

                        <a href="/ledger/rewind_process" @class([
                            $link,
                            'text-slate-400 border-transparent hover:text-white hover:border-slate-600',
                            'text-white border-white font-semibold' => request()->is(
                                'ledger/rewind_process'),
                        ])>
                            REWIND
                        </a>

                        <a href="/ledger/damaged_rewind" @class([
                            $link,
                            'text-red-400/80 border-transparent hover:text-red-300 hover:border-red-400/50',
                            'text-red-300 !border-red-400 font-semibold' => request()->is(
                                'ledger/damaged_rewind'),
                        ])>
                            DMG-REW
                        </a>

                        <a href="/ledger/rewind_storage" @class([
                            $link,
                            'text-slate-400 border-transparent hover:text-white hover:border-slate-600',
                            'text-white border-white font-semibold' => request()->is(
                                'ledger/rewind_storage'),
                        ])>
                            REW-STG
                        </a>

                    </div>

                    {{-- GROUP 2 --}}
                    <div class="flex items-center gap-5 border-l border-slate-800 pl-6">

                        <a href="/ledger/dyeing" @class([
                            $link,
                            'text-purple-400 border-transparent hover:text-purple-300 hover:border-purple-400/50',
                            'text-purple-300 !border-purple-400 font-semibold' => request()->is(
                                'ledger/dyeing'),
                        ])>
                            DYEING
                        </a>

                        <a href="/ledger/wet_storage" @class([
                            $link,
                            'text-slate-400 border-transparent hover:text-white hover:border-slate-600',
                            'text-white border-white font-semibold' => request()->is(
                                'ledger/wet_storage'),
                        ])>
                            WET-STG
                        </a>

                        <a href="/ledger/faulty_dyed" @class([
                            $link,
                            'text-red-400/80 border-transparent hover:text-red-300 hover:border-red-400/50',
                            'text-red-300 !border-red-400 font-semibold' => request()->is(
                                'ledger/faulty_dyed'),
                        ])>
                            DMG-DYE
                        </a>

                        <a href="/ledger/fd_rewind_process" @class([
                            $link,
                            'text-purple-400/70 border-transparent hover:text-purple-300 hover:border-purple-400/50',
                            'text-purple-300 !border-purple-400 font-semibold' => request()->is(
                                'ledger/fd_rewind_process'),
                        ])>
                            FD-REW
                        </a>

                        <a href="/ledger/fd_rewind_storage" @class([
                            $link,
                            'text-purple-400/70 border-transparent hover:text-purple-300 hover:border-purple-400/50',
                            'text-purple-300 !border-purple-400 font-semibold' => request()->is(
                                'ledger/fd_rewind_storage'),
                        ])>
                            FD-STG
                        </a>

                        <a href="/ledger/oven" @class([
                            $link,
                            'text-orange-400 border-transparent hover:text-orange-300 hover:border-orange-400/50',
                            'text-orange-300 !border-orange-400 font-semibold' => request()->is(
                                'ledger/oven'),
                        ])>
                            OVEN
                        </a>

                    </div>

                    {{-- GROUP 3 --}}
                    <div class="flex items-center gap-5 border-l border-slate-800 pl-6">

                        <a href="/ledger/coning" @class([
                            $link,
                            'text-slate-400 border-transparent hover:text-white hover:border-slate-600',
                            'text-white border-white font-semibold' => request()->is('ledger/coning'),
                        ])>
                            CONING
                        </a>

                        <a href="/ledger/packaging" @class([
                            $link,
                            'text-slate-400 border-transparent hover:text-white hover:border-slate-600',
                            'text-white border-white font-semibold' => request()->is(
                                'ledger/packaging'),
                        ])>
                            PKG
                        </a>

                    </div>

                </div>

                <div class="flex items-center gap-3 pb-1">
                    <a href="{{ route('orders') }}"
                        class="flex items-center gap-3 p-3 rounded-xl transition-all {{ request()->routeIs('orders') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }}">
                        {{-- <svg ...> <!-- Icon --> </svg> --}}
                        <span class="text-xs font-black uppercase tracking-normal">Orders</span>
                    </a>
                    <a href="{{ route('customers') }}"
                        class="text-[11px] font-black {{ request()->routeIs('customers') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }} uppercase tracking-normal flex items-center gap-3 p-3 rounded-xl transition-all">
                        Customers
                    </a>
                    <a href="{{ route('dispatch.history') }}"
                        class="text-[11px] font-black {{ request()->routeIs('dispatch.history') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-100' }} uppercase tracking-normal flex items-center gap-3 p-3 rounded-xl transition-all">
                        📜 History
                    </a>
                    <a href="{{ route('dispatch') }}"
                        class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2 rounded-lg font-black text-[11px] uppercase shadow-lg shadow-emerald-500/10 transition-all active:scale-95 flex items-center gap-2">
                        <span>📦</span> NEW DISPATCH ORDER
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{ $slot }}

    @livewireScripts
</body>

</html>
