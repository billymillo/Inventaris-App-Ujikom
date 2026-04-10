<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InvMaster | Enterprise Inventory Solution</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.0/umd/lucide.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body x-data="{ loginModal: {{ $errors->has('loginError') ? 'true' : 'false' }} }" class="bg-slate-900 text-white antialiased">

    <div x-show="loginModal" x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100">

        <div @click.away="loginModal = false"
            class="bg-slate-900 border border-slate-800 w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden relative"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">

            <button @click="loginModal = false"
                class="absolute top-6 right-6 text-slate-500 hover:text-white transition">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>

            <div class="p-10">
                <div class="text-center mb-8">
                    <div
                        class="w-16 h-16 bg-gradient-to-tr from-blue-600 to-blue-400 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20 mx-auto mb-4">
                        <i data-lucide="lock" class="w-8 h-8 text-white"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Selamat Datang</h2>
                    <p class="text-slate-500 text-sm mt-1">Masuk ke dashboard InvMaster Anda</p>
                </div>

                @if ($errors->has('loginError'))
                    <div
                        class="mb-6 p-4 bg-red-500/10 border border-red-500/20 text-red-400 rounded-2xl text-xs flex items-center gap-3">
                        <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                        {{ $errors->first('loginError') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 px-1">Email
                            Address</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                            placeholder="admin@wikrama.com"
                            class="w-full bg-slate-800/50 border border-slate-700 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 px-1">Password</label>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="w-full bg-slate-800/50 border border-slate-700 rounded-2xl px-5 py-4 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-600/25 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                            Masuk Sekarang <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>

                <p class="text-center mt-8 text-sm text-slate-500">
                    Lupa password? <a href="#" class="text-blue-400 hover:underline">Hubungi IT Support</a>
                </p>
            </div>
        </div>
    </div>

    <nav
        class="flex items-center justify-between px-8 py-6 bg-slate-900/80 backdrop-blur-xl sticky top-0 z-50 border-b border-slate-800">
        <div class="flex items-center gap-2">
            <div
                class="w-10 h-10 bg-gradient-to-tr from-blue-600 to-blue-400 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                <i data-lucide="layers" class="text-white w-6 h-6"></i>
            </div>
            <span
                class="text-xl font-bold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">
                InvMaster
            </span>
        </div>
        <div class="hidden md:flex gap-8 text-sm font-medium text-slate-400">
            <a href="#" class="hover:text-blue-400 transition flex items-center gap-2">Fitur</a>
            <a href="#" class="hover:text-blue-400 transition flex items-center gap-2">Solusi</a>
            <a href="#" class="hover:text-blue-400 transition flex items-center gap-2">Harga</a>
        </div>
        <div class="flex items-center gap-4">
            <button @click="loginModal = true"
                class="bg-blue-600 hover:bg-blue-700 px-6 py-2.5 rounded-full text-sm font-semibold transition shadow-lg shadow-blue-500/25 flex items-center gap-2">
                Login <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        </div>
    </nav>

    <header class="relative px-8 py-24 lg:py-32 overflow-hidden">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute top-1/2 -right-24 w-80 h-80 bg-purple-600/10 rounded-full blur-[120px]"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h1 class="text-5xl lg:text-7xl font-extrabold mb-6 leading-tight tracking-tight">
                Kendali Penuh Atas <span
                    class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-emerald-400">Aset
                    Bisnis</span> Anda.
            </h1>
            <p class="text-slate-400 text-lg lg:text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
                Platform manajemen inventaris cerdas yang membantu efisiensi operasional, meminimalisir kehilangan stok,
                dan mengoptimalkan keuntungan.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <button @click="loginModal = true"
                    class="bg-white text-slate-900 px-8 py-4 rounded-2xl font-bold flex items-center gap-2 hover:bg-blue-50 transition transform hover:-translate-y-1">
                    Mulai Uji Coba
                </button>
                <button
                    class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 px-8 py-4 rounded-2xl font-bold hover:bg-slate-700 transition flex items-center gap-2">
                    <i data-lucide="play-circle" class="w-5 h-5 text-slate-400"></i> Tonton Demo
                </button>
            </div>
        </div>
    </header>

    <section class="px-8 py-24 max-w-[1600px] mx-auto">
        <div class="mb-16 text-center">
            <h2 class="text-3xl font-bold mb-4 text-white uppercase tracking-wider">Our System Flow</h2>
            <p class="text-slate-400">Alur kerja sistem inventaris kami yang terintegrasi dan efisien.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="flex flex-col group">
                <div
                    class="aspect-square rounded-[2.5rem] bg-[#010134] border border-slate-700 flex items-center justify-center p-10 hover:border-blue-500/50 transition-all duration-300 shadow-xl shadow-black/20">
                    <div class="transform group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="package" class="w-16 h-16 text-blue-400"></i>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <h3 class="text-lg font-bold text-white mb-2">Items Data</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Manajemen katalog barang terpusat dengan detail
                        spesifikasi lengkap.</p>
                </div>
            </div>

            <div class="flex flex-col group">
                <div
                    class="aspect-square rounded-[2.5rem] bg-[#010134] border border-slate-700 flex items-center justify-center p-10 hover:border-blue-500/50 transition-all duration-300 shadow-xl shadow-black/20">
                    <div class="transform group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="wrench" class="w-16 h-16 text-blue-400"></i>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <h3 class="text-lg font-bold text-white mb-2">Management Technician</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Pantau pemeliharaan dan teknisi yang bertanggung
                        jawab atas aset barang.</p>
                </div>
            </div>

            <div class="flex flex-col group">
                <div
                    class="aspect-square rounded-[2.5rem] bg-[#010134] border border-slate-700 flex items-center justify-center p-10 hover:border-blue-500/50 transition-all duration-300 shadow-xl shadow-black/20">
                    <div class="transform group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="clipboard-check" class="w-16 h-16 text-blue-400"></i>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <h3 class="text-lg font-bold text-white mb-2">Managed Lending</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Sistem peminjaman barang yang terdata rapi
                        beserta status pengembaliannya</p>
                </div>
            </div>

            <div class="flex flex-col group">
                <div
                    class="aspect-square rounded-[2.5rem] bg-[#010134] border border-slate-700 flex items-center justify-center p-10 hover:border-blue-500/50 transition-all duration-300 shadow-xl shadow-black/20">
                    <div class="transform group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="users" class="w-16 h-16 text-blue-400"></i>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <h3 class="text-lg font-bold text-white mb-2">All Can Borrow</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Aksesibilitas bagi seluruh civitas untuk
                        melakukan request peminjaman secara mandiri.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-950 border-t border-slate-800 pt-20 pb-10 px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="layers" class="text-white w-4 h-4"></i>
                    </div>
                    <span class="text-xl font-bold">InvMaster</span>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">
                    Solusi manajemen inventaris terbaik untuk mengoptimalkan efisiensi rantai pasok dan pertumbuhan
                    bisnis Anda.
                </p>
                <div class="flex gap-4">
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center hover:bg-blue-600 transition text-slate-400 hover:text-white">
                        <i data-lucide="twitter" class="w-4 h-4"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center hover:bg-blue-600 transition text-slate-400 hover:text-white">
                        <i data-lucide="linkedin" class="w-4 h-4"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center hover:bg-blue-600 transition text-slate-400 hover:text-white">
                        <i data-lucide="github" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="font-bold mb-6 text-white uppercase text-xs tracking-[0.2em]">Produk</h4>
                <ul class="space-y-4 text-sm text-slate-500">
                    <li><a href="#" class="hover:text-blue-400 transition">Manajemen Stok</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Pelaporan Bisnis</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Manajemen Gudang</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Sistem Barcode</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold mb-6 text-white uppercase text-xs tracking-[0.2em]">Perusahaan</h4>
                <ul class="space-y-4 text-sm text-slate-500">
                    <li><a href="#" class="hover:text-blue-400 transition">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Karir</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Blog</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold mb-6 text-white uppercase text-xs tracking-[0.2em]">Berlangganan</h4>
                <p class="text-sm text-slate-500 mb-4">Dapatkan update terbaru mengenai fitur dan tips bisnis.</p>
                <form class="relative">
                    <input type="email" placeholder="Email Anda"
                        class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500 transition">
                    <button class="absolute right-2 top-2 bg-blue-600 p-1.5 rounded-lg hover:bg-blue-700 transition">
                        <i data-lucide="send" class="w-4 h-4 text-white"></i>
                    </button>
                </form>
            </div>
        </div>

        <div
            class="max-w-7xl mx-auto border-t border-slate-900 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-slate-600 text-xs">
            <p>&copy; 2026 InvMaster Enterprise System. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-slate-400 transition underline underline-offset-4">Syarat &
                    Ketentuan</a>
                <a href="#" class="hover:text-slate-400 transition underline underline-offset-4">Pusat
                    Bantuan</a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
