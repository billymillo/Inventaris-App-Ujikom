<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | InvMaster Enterprise</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.0/umd/lucide.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Custom Scrollbar Styling */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }

        body {
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-slate-900 text-slate-200 antialiased h-screen flex font-sans overflow-hidden">

    <aside class="w-72 h-screen bg-slate-950 flex flex-col z-30 border-r border-slate-800 flex-shrink-0">
        <div class="p-6 flex items-center gap-3 bg-slate-900 border-b border-slate-800 flex-shrink-0">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                <i data-lucide="layers" class="w-6 h-6 text-white"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xl font-bold tracking-tight text-white">InvMaster</span>
                <span class="text-[11px] text-slate-500 font-medium tracking-wide uppercase">Wikrama Inventory</span>
            </div>
        </div>

        <nav class="flex-1 px-3 pt-6 space-y-6 overflow-y-auto custom-scrollbar">
            <div class="space-y-1.5">
                <p class="px-3 text-[10px] font-bold text-slate-600 uppercase tracking-[0.2em]">Main Menu</p>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-slate-800 border border-slate-700 text-blue-400 font-semibold shadow-lg' : 'hover:bg-slate-800 hover:text-white group text-slate-400' }}">
                    <i data-lucide="layout-dashboard"
                        class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-blue-400' : 'text-slate-500 group-hover:text-white' }}"></i>
                    Dashboard
                </a>
            </div>

            <div class="space-y-1.5">
                <p class="px-3 text-[10px] font-bold text-slate-600 uppercase tracking-[0.2em]">Data Barang</p>
                <a href="{{ route('items.index') }}"
                    class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('items.*') ? 'bg-slate-800 border border-slate-700 text-blue-400 font-semibold' : 'hover:bg-slate-800 hover:text-white group text-slate-400' }}">
                    <i data-lucide="box"
                        class="w-5 h-5 {{ request()->routeIs('items.*') ? 'text-blue-400' : 'text-slate-500 group-hover:text-white' }}"></i>
                    Manajemen Barang
                </a>
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('categories.index') }}"
                        class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('categories.*') ? 'bg-slate-800 border border-slate-700 text-blue-400 font-semibold' : 'hover:bg-slate-800 hover:text-white group text-slate-400' }}">
                        <i data-lucide="tags"
                            class="w-5 h-5 {{ request()->routeIs('categories.*') ? 'text-blue-400' : 'text-slate-500 group-hover:text-white' }}"></i>
                        Kategori
                    </a>
                @endif
                @if (Auth::user()->role === 'operator')
                    <a href="{{ route('lendings.index') }}"
                        class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-all {{ request()->routeIs('lendings.*') ? 'bg-slate-800 border border-slate-700 text-blue-400 font-semibold' : 'hover:bg-slate-800 hover:text-white group text-slate-400' }}">
                        <i data-lucide="refresh-cw"
                            class="w-5 h-5 {{ request()->routeIs('lendings.*') ? 'text-blue-400' : 'text-slate-500 group-hover:text-white' }}"></i>
                        Peminjaman
                    </a>
                @endif
            </div>

            <div class="space-y-1.5" x-data="{ open: {{ request()->routeIs('users.*') ? 'true' : 'false' }} }">
                <p class="px-3 text-[10px] font-bold text-slate-600 uppercase tracking-[0.2em]">Accounts</p>

                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3.5 py-3 rounded-xl transition-all group {{ request()->routeIs('users.*') ? 'bg-slate-800/50 text-blue-400' : 'hover:bg-slate-800 text-slate-400' }}">
                    <div class="flex items-center gap-3.5">
                        <i data-lucide="users"
                            class="w-5 h-5 {{ request()->routeIs('users.*') ? 'text-blue-400' : 'text-slate-500 group-hover:text-white' }}"></i>
                        <span class="text-sm font-medium">Manajemen User</span>
                    </div>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-300"
                        :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="ml-9 mt-1 space-y-1 border-l border-slate-800">
                    @if (Auth::user()->role == 'admin')
                        <a href="{{ route('users.index') }}"
                            class="flex items-center gap-3 py-2.5 px-4 text-sm transition-colors {{ request()->routeIs('users.index') ? 'text-blue-400 font-bold' : 'text-slate-500 hover:text-slate-200' }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('users.index') ? 'bg-blue-400 shadow-[0_0_8px_#3b82f6]' : 'bg-slate-700' }}"></span>
                            Admin
                        </a>

                        <a href="{{ route('users.operator') }}"
                            class="flex items-center gap-3 py-2.5 px-4 text-sm transition-colors {{ request()->routeIs('users.operator') ? 'text-blue-400 font-bold' : 'text-slate-500 hover:text-slate-200' }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('users.operator') ? 'bg-blue-400 shadow-[0_0_8px_#3b82f6]' : 'bg-slate-700' }}"></span>
                            Operator
                        </a>
                    @endif
                    @if (Auth::user()->role == 'operator')
                        <a href="{{ route('users.edit', Auth::user()->id) }}"
                            class="flex items-center gap-3 py-2.5 px-4 text-sm transition-colors {{ request()->routeIs('users.edit') ? 'text-blue-400 font-bold' : 'text-slate-500 hover:text-slate-200' }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('users.edit') ? 'bg-blue-400 shadow-[0_0_8px_#3b82f6]' : 'bg-slate-700' }}"></span>
                            Edit Profil
                        </a>
                    @endif
                </div>
            </div>
        </nav>

        <div class="p-4 border-t border-slate-800 bg-slate-900 mt-auto flex-shrink-0 space-y-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-400 hover:bg-red-500/10 hover:text-red-400 border border-transparent hover:border-red-500/20 transition-all group">
                    <i data-lucide="log-out" class="w-5 h-5 group-hover:-translate-x-1 transition-transform"></i>
                    <span class="font-semibold text-sm">Keluar Akun</span>
                </button>
            </form>
            <p class="text-[9px] text-slate-600 text-center uppercase tracking-widest font-mono">
                v1.1.2 stable | 2026
            </p>
        </div>
    </aside>

    <main class="flex-1 h-screen flex flex-col overflow-hidden bg-slate-900">

        <header class="flex flex-col flex-shrink-0 z-20 shadow-xl shadow-slate-950/20">
            <div
                class="flex items-center justify-between px-10 h-20 bg-slate-950/80 backdrop-blur-md border-b border-slate-800">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-bold text-white tracking-tight">
                        Selamat Datang, <span class="text-blue-400">{{ Auth::user()->name ?? 'Admin Wikrama' }}</span>
                    </h2>
                </div>
                <div
                    class="flex items-center gap-3 bg-slate-900 px-5 py-3 rounded-full border border-slate-800 shadow-inner">
                    <i data-lucide="calendar" class="w-4 h-4 text-blue-500"></i>
                    <p class="text-sm font-medium text-slate-300">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</p>
                </div>
            </div>

            <div
                class="flex items-center justify-between h-14 px-10 bg-slate-900/50 backdrop-blur-sm border-b border-slate-800">
                <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-800/50 border border-slate-700 rounded-full">
                    <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sistem Inventaris
                        Aktif</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-white leading-tight">
                            {{ Auth::user()->name ?? 'Administrator' }}</p>
                        <p class="text-[9px] text-blue-500 uppercase font-bold tracking-wider">
                            {{ Auth::user()->role ?? 'Super Admin' }}</p>
                    </div>
                    <div
                        class="w-10 h-10 bg-slate-800 border border-slate-700 rounded-xl flex items-center justify-center font-bold text-blue-400 shadow-lg">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                </div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-10 custom-scrollbar">
            @yield('content')
            <div class="h-20"></div>
        </section>

    </main>

    <script>
        // Inisialisasi Icon Lucide
        lucide.createIcons();
    </script>
</body>

</html>
