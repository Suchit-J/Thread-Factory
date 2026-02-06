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
                    <div class="hidden md:flex flex-col items-end mr-4 border-r border-slate-800 pr-4">
                        <span class="text-[10px] font-black text-slate-500 uppercase">System Status</span>
                        <span class="text-xs font-bold text-green-500 flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> ONLINE
                        </span>
                    </div>
                    <a href="/"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-2.5 rounded-xl font-black text-xs uppercase shadow-lg shadow-blue-500/20 transition-all active:scale-95">
                        Main Overview
                    </a>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between border-t border-slate-800/50 pt-4 gap-4">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-[13px] font-black uppercase">
                    <div class="flex gap-5">
                        <a href="/ledger/raw_storage" class="text-slate-400 hover:text-white transition-colors">Raw</a>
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
                        {{-- <a href="/ledger/dispatched"
                            class="text-green-500 font-black hover:text-green-400 transition-colors">Dispatch</a> --}}
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <a href="{{ route('customers') }}"
                        class="text-[11px] font-black text-slate-500 hover:text-white uppercase tracking-widest transition-colors">
                        Customers
                    </a>
                    <a href="{{ route('dispatch.history') }}"
                        class="text-[11px] font-black text-slate-500 hover:text-white uppercase tracking-widest transition-colors">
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
