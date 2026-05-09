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
    @php
        $zoneAActive = request()->is('ledger/raw_storage', 'ledger/rewind_process', 'ledger/damaged_rewind', 'ledger/rewind_storage');
        $zoneBActive = request()->is('ledger/dyeing', 'ledger/wet_storage', 'ledger/faulty_dyed', 'ledger/fd_rewind_process', 'ledger/fd_rewind_storage', 'ledger/oven');
        $zoneCActive = request()->is('ledger/coning', 'ledger/packaging');

        $dropdownLink = 'flex items-center gap-2.5 px-4 py-2 text-sm transition-colors rounded-lg mx-1.5';
        $dropdownLinkDefault = 'text-slate-400 hover:text-white hover:bg-slate-800/70';
        $dropdownLinkActive = 'text-white bg-slate-800';
        $dropdownLinkDamage = 'text-red-400/80 hover:text-red-300 hover:bg-slate-800/70';
        $dropdownLinkDamageActive = 'text-red-300 bg-slate-800';
    @endphp

    <nav class="bg-slate-950 border-b border-slate-800 sticky top-0 z-50 shadow-2xl" x-data="{ mobileOpen: false }">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="flex items-center justify-between h-[60px] gap-4">

                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3 group shrink-0">
                    <div class="bg-white p-1.5 rounded-xl shadow-lg group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/logo.png') }}" alt="BTW Logo" class="h-8 w-auto object-contain">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white font-black tracking-tighter text-[19px] leading-none italic">FOUR SQUARE®</span>
                        <span class="text-[8.5px] font-bold text-slate-500 uppercase tracking-[0.3em] mt-1">Bombay Thread Works</span>
                    </div>
                </a>

                {{-- Hamburger (mobile only) --}}
                <button @click="mobileOpen = !mobileOpen" class="md:hidden flex items-center justify-center w-9 h-9 rounded-xl bg-slate-800 hover:bg-slate-700 transition-colors">
                    <svg x-show="!mobileOpen" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                {{-- Center nav --}}
                <div class="hidden md:flex items-center gap-1 flex-1 justify-center">

                    {{-- Overview --}}
                    <a href="/" @class([
                        'px-3.5 py-2 text-[11px] font-black uppercase tracking-wider rounded-lg transition-all',
                        'text-slate-400 hover:text-white hover:bg-slate-800',
                        'text-white bg-slate-800' => request()->is('/'),
                    ])>
                        Overview
                    </a>

                    {{-- Divider --}}
                    <div class="w-px h-4 bg-slate-800 mx-1"></div>

                    {{-- Zone A dropdown --}}
                    <div class="relative group">
                        <button @class([
                            'flex items-center gap-1.5 px-3.5 py-2 text-[11px] font-black uppercase tracking-wider rounded-lg transition-all cursor-default',
                            'text-blue-400/80 hover:text-blue-300 hover:bg-blue-500/10',
                            'text-blue-300 bg-blue-500/15' => $zoneAActive,
                        ])>
                            Zone A
                            <svg class="w-3 h-3 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-52 bg-slate-900 border border-slate-700/60 rounded-2xl shadow-2xl shadow-black/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 py-2">
                            <div class="px-4 pt-1 pb-2 mb-1 border-b border-slate-800">
                                <span class="text-[9px] font-black uppercase tracking-widest text-blue-400/70">Prep · Raw</span>
                            </div>
                            <a href="/ledger/raw_storage" @class([$dropdownLink, request()->is('ledger/raw_storage') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span> Raw Storage
                            </a>
                            <a href="/ledger/rewind_process" @class([$dropdownLink, request()->is('ledger/rewind_process') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span> Rewind Process
                            </a>
                            <a href="/ledger/damaged_rewind" @class([$dropdownLink, request()->is('ledger/damaged_rewind') ? $dropdownLinkDamageActive : $dropdownLinkDamage])>
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span> Damaged Rewind
                            </a>
                            <a href="/ledger/rewind_storage" @class([$dropdownLink, request()->is('ledger/rewind_storage') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span> Rewind Storage
                            </a>
                        </div>
                    </div>

                    {{-- Zone B dropdown --}}
                    <div class="relative group">
                        <button @class([
                            'flex items-center gap-1.5 px-3.5 py-2 text-[11px] font-black uppercase tracking-wider rounded-lg transition-all cursor-default',
                            'text-purple-400/80 hover:text-purple-300 hover:bg-purple-500/10',
                            'text-purple-300 bg-purple-500/15' => $zoneBActive,
                        ])>
                            Zone B
                            <svg class="w-3 h-3 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-56 bg-slate-900 border border-slate-700/60 rounded-2xl shadow-2xl shadow-black/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 py-2">
                            <div class="px-4 pt-1 pb-2 mb-1 border-b border-slate-800">
                                <span class="text-[9px] font-black uppercase tracking-widest text-purple-400/70">Processing · Color</span>
                            </div>
                            <a href="/ledger/dyeing" @class([$dropdownLink, request()->is('ledger/dyeing') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-400 shrink-0"></span> Dyeing
                            </a>
                            <a href="/ledger/wet_storage" @class([$dropdownLink, request()->is('ledger/wet_storage') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-400 shrink-0"></span> Wet Storage
                            </a>
                            <a href="/ledger/faulty_dyed" @class([$dropdownLink, request()->is('ledger/faulty_dyed') ? $dropdownLinkDamageActive : $dropdownLinkDamage])>
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span> Damaged Dye
                            </a>
                            <a href="/ledger/fd_rewind_process" @class([$dropdownLink, request()->is('ledger/fd_rewind_process') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-400/60 shrink-0"></span> FD Rewind Process
                            </a>
                            <a href="/ledger/fd_rewind_storage" @class([$dropdownLink, request()->is('ledger/fd_rewind_storage') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-400/60 shrink-0"></span> FD Rewind Storage
                            </a>
                            <a href="/ledger/oven" @class([$dropdownLink, request()->is('ledger/oven') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-400 shrink-0"></span> Oven
                            </a>
                        </div>
                    </div>

                    {{-- Zone C dropdown --}}
                    <div class="relative group">
                        <button @class([
                            'flex items-center gap-1.5 px-3.5 py-2 text-[11px] font-black uppercase tracking-wider rounded-lg transition-all cursor-default',
                            'text-emerald-400/80 hover:text-emerald-300 hover:bg-emerald-500/10',
                            'text-emerald-300 bg-emerald-500/15' => $zoneCActive,
                        ])>
                            Zone C
                            <svg class="w-3 h-3 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-44 bg-slate-900 border border-slate-700/60 rounded-2xl shadow-2xl shadow-black/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 py-2">
                            <div class="px-4 pt-1 pb-2 mb-1 border-b border-slate-800">
                                <span class="text-[9px] font-black uppercase tracking-widest text-emerald-400/70">Finish</span>
                            </div>
                            <a href="/ledger/coning" @class([$dropdownLink, request()->is('ledger/coning') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span> Coning
                            </a>
                            <a href="/ledger/packaging" @class([$dropdownLink, request()->is('ledger/packaging') ? $dropdownLinkActive : $dropdownLinkDefault])>
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span> Packaging
                            </a>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="w-px h-4 bg-slate-800 mx-1"></div>

                    {{-- Orders --}}
                    <a href="{{ route('orders') }}" @class([
                        'px-3.5 py-2 text-[11px] font-black uppercase tracking-wider rounded-lg transition-all',
                        'text-slate-400 hover:text-white hover:bg-slate-800',
                        'text-white bg-slate-800' => request()->routeIs('orders'),
                    ])>
                        Orders
                    </a>

                    {{-- Customers --}}
                    <a href="{{ route('customers') }}" @class([
                        'px-3.5 py-2 text-[11px] font-black uppercase tracking-wider rounded-lg transition-all',
                        'text-slate-400 hover:text-white hover:bg-slate-800',
                        'text-white bg-slate-800' => request()->routeIs('customers'),
                    ])>
                        Customers
                    </a>

                    {{-- History --}}
                    <a href="{{ route('dispatch.history') }}" @class([
                        'px-3.5 py-2 text-[11px] font-black uppercase tracking-wider rounded-lg transition-all',
                        'text-slate-400 hover:text-white hover:bg-slate-800',
                        'text-white bg-slate-800' => request()->routeIs('dispatch.history'),
                    ])>
                        History
                    </a>

                </div>

                {{-- Right: Dispatch CTA + User Menu --}}
                <div class="shrink-0 flex items-center gap-3">

                    {{-- Low stock alert badge --}}
                    @if(!empty($stockAlerts))
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false"
                                class="relative flex items-center gap-1.5 bg-red-500/10 hover:bg-red-500/20 border border-red-500/30 text-red-400 px-3 py-2 rounded-xl text-[11px] font-black uppercase tracking-wide transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                Low Stock
                                <span class="bg-red-500 text-white text-[9px] font-black rounded-full w-4 h-4 flex items-center justify-center">{{ count($stockAlerts) }}</span>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                class="absolute right-0 top-full mt-2 w-64 bg-slate-900 border border-red-500/20 rounded-2xl shadow-2xl shadow-black/50 py-3 z-50">
                                <p class="text-[9px] font-black uppercase tracking-widest text-red-400/70 px-4 mb-2">Packaging Stock Alert</p>
                                @foreach($stockAlerts as $alert)
                                    <div class="px-4 py-2 flex items-center justify-between">
                                        <span class="text-white text-xs font-bold">{{ $alert['type'] === '2/60' ? '5000m (2/60)' : '400m (3/68)' }}</span>
                                        <span class="text-red-400 text-xs font-black">{{ number_format($alert['balance'], 0) }} <span class="text-red-600">/ {{ $alert['threshold'] }} cones</span></span>
                                    </div>
                                @endforeach
                                <div class="border-t border-slate-800 mt-2 pt-2 px-4">
                                    <a href="/ledger/packaging" class="text-[10px] font-black text-blue-400 hover:text-blue-300 uppercase tracking-wider">View Packaging →</a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('dispatch') }}"
                        class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-wide shadow-lg shadow-emerald-500/20 transition-all active:scale-95 flex items-center gap-2 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        New Dispatch
                    </a>

                    {{-- User dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 px-3 py-2 rounded-xl transition-all">
                            <div class="w-7 h-7 rounded-lg bg-blue-600 flex items-center justify-center text-white font-black text-xs">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="flex flex-col items-start leading-none">
                                <span class="text-white text-[11px] font-bold">{{ auth()->user()->name }}</span>
                                <span @class([
                                    'text-[9px] font-black uppercase tracking-wider mt-0.5',
                                    'text-blue-400'   => auth()->user()->isAdmin(),
                                    'text-slate-500'  => !auth()->user()->isAdmin(),
                                ])>{{ auth()->user()->role }}</span>
                            </div>
                            <svg class="w-3 h-3 text-slate-500 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 top-full mt-2 w-44 bg-slate-900 border border-slate-700/60 rounded-2xl shadow-2xl shadow-black/50 py-2 z-50">
                            <div class="px-4 pt-1 pb-2 mb-1 border-b border-slate-800">
                                <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</p>
                                <p class="text-slate-500 text-[10px] truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-slate-800/70 rounded-lg mx-0 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Mobile menu panel --}}
        <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="md:hidden border-t border-slate-800 bg-slate-950 px-4 pb-4 pt-2 space-y-1">

            <a href="/" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-bold {{ request()->is('/') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">Overview</a>

            <p class="text-[9px] font-black uppercase tracking-widest text-blue-400/60 px-3 pt-2 pb-1">Zone A · Prep</p>
            <a href="/ledger/raw_storage" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/raw_storage') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span> Raw Storage</a>
            <a href="/ledger/rewind_process" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/rewind_process') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span> Rewind Process</a>
            <a href="/ledger/damaged_rewind" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/damaged_rewind') ? 'text-red-300 bg-slate-800' : 'text-red-400/80 hover:text-red-300 hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span> Damaged Rewind</a>
            <a href="/ledger/rewind_storage" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/rewind_storage') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span> Rewind Storage</a>

            <p class="text-[9px] font-black uppercase tracking-widest text-purple-400/60 px-3 pt-2 pb-1">Zone B · Processing</p>
            <a href="/ledger/dyeing" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/dyeing') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-purple-400 shrink-0"></span> Dyeing</a>
            <a href="/ledger/wet_storage" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/wet_storage') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-purple-400 shrink-0"></span> Wet Storage</a>
            <a href="/ledger/faulty_dyed" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/faulty_dyed') ? 'text-red-300 bg-slate-800' : 'text-red-400/80 hover:text-red-300 hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span> Damaged Dye</a>
            <a href="/ledger/fd_rewind_process" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/fd_rewind_process') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-purple-400/60 shrink-0"></span> FD Rewind Process</a>
            <a href="/ledger/fd_rewind_storage" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/fd_rewind_storage') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-purple-400/60 shrink-0"></span> FD Rewind Storage</a>
            <a href="/ledger/oven" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/oven') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-orange-400 shrink-0"></span> Oven</a>

            <p class="text-[9px] font-black uppercase tracking-widest text-emerald-400/60 px-3 pt-2 pb-1">Zone C · Finish</p>
            <a href="/ledger/coning" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/coning') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span> Coning</a>
            <a href="/ledger/packaging" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ request()->is('ledger/packaging') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span> Packaging</a>

            <div class="border-t border-slate-800 pt-2 mt-2 grid grid-cols-3 gap-2">
                <a href="{{ route('orders') }}" class="px-3 py-2.5 rounded-xl text-xs font-black uppercase text-center {{ request()->routeIs('orders') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">Orders</a>
                <a href="{{ route('customers') }}" class="px-3 py-2.5 rounded-xl text-xs font-black uppercase text-center {{ request()->routeIs('customers') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">Customers</a>
                <a href="{{ route('dispatch.history') }}" class="px-3 py-2.5 rounded-xl text-xs font-black uppercase text-center {{ request()->routeIs('dispatch.history') ? 'text-white bg-slate-800' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">History</a>
            </div>
        </div>
    </nav>

    {{ $slot }}

    @livewireScripts
</body>

</html>
