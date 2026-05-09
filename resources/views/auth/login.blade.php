<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logo-favicon.png') }}" type="image/x-icon">
    <title>Login — Four Square® Thread Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-sm">

        {{-- Logo --}}
        <div class="flex flex-col items-center mb-8">
            <div class="bg-white p-3 rounded-2xl shadow-2xl shadow-black/50 mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Four Square Logo" class="h-12 w-auto object-contain">
            </div>
            <h1 class="text-white font-black text-2xl tracking-tight italic">FOUR SQUARE®</h1>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Bombay Thread Works · Inventory</p>
        </div>

        {{-- Card --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl shadow-black/40 p-8">

            <h2 class="text-white font-bold text-lg mb-1">Sign in</h2>
            <p class="text-slate-500 text-sm mb-6">Enter your credentials to continue.</p>

            {{-- Error --}}
            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-xl px-4 py-3 mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-slate-400 text-xs font-semibold uppercase tracking-wider mb-1.5">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full bg-slate-800 border border-slate-700 text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                        placeholder="you@bombaythread.com"
                    >
                </div>

                <div>
                    <label class="block text-slate-400 text-xs font-semibold uppercase tracking-wider mb-1.5">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full bg-slate-800 border border-slate-700 text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                        placeholder="••••••••"
                    >
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded accent-blue-500">
                    <label for="remember" class="text-slate-400 text-sm select-none cursor-pointer">Keep me signed in</label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm transition-all shadow-lg shadow-blue-500/20 mt-2"
                >
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-slate-700 text-xs mt-6">
            © {{ date('Y') }} Bombay Thread Works. Internal use only.
        </p>
    </div>

</body>
</html>
