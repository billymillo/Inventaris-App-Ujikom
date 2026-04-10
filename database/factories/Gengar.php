<!-- @extends('layouts')

@section('title', 'Items')

@section('content')

    <div class="max-w-7xl mx-auto">
        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center gap-3 text-sm font-medium">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-10 flex items-center justify-between border-b border-slate-800 pb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-white">Daftar Items</h1>
                <p class="text-slate-500 text-sm mt-1">Kelola data items inventaris Wikrama.</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('items.export') }}"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl transition-all flex items-center gap-2 active:scale-95 shadow-lg shadow-emerald-600/20">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                    Export Excel
                </a>

                <a href="{{ route('items.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition-all flex items-center gap-2 active:scale-95 shadow-lg shadow-blue-600/20">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    Tambah Barang
                </a>
            </div>
        </div>

        <div class="bg-slate-950/50 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead>
                    <tr
                        class="bg-slate-900/80 border-b border-slate-800 text-[11px] uppercase tracking-widest text-slate-500 font-bold">
                        <th class="px-6 py-4 text-center w-16">#</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4 ">Total</th>
                        @if (Auth::user()->role == 'admin')
                            <th class="px-6 py-4 ">Repair</th>
                        @endif
                        <th class="px-6 py-4 ">Total Lending</th>
                        @if (Auth::user()->role == 'operator')
                            <th class="px-6 py-4 ">Available</th>
                        @endif
                        @if (Auth::user()->role == 'admin')
                            <th class="px-6 py-4 text-right">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/50">
                    @forelse($items as $index => $items)
                        <tr class="hover:bg-slate-800/30 transition-all group">
                            <td class="px-6 py-5 text-sm text-slate-500 text-center">{{ $index + 1 }}</td>
                            <td class="px-6 py-5 font-bold text-white group-hover:text-blue-400">
                                {{ $items->category->name ?? 'No Category' }}</td>
                            <td class="px-6 py-5 font-bold text-white group-hover:text-blue-400">
                                {{ $items->name }}</td>
                            <td class="px-6 py-5 font-bold text-white group-hover:text-blue-400">
                                {{ $items->total }}</td>
                            @if (Auth::user()->role == 'admin')
                                <td class="px-6 py-5 font-bold text-white group-hover:text-blue-400">
                                    {{ $items->repair }}</td>
                            @endif
                            <td class="px-6 py-5 text-center text-slate-400">
                                @if ($items->lending > 0)
                                    <a href="{{ route('lendings.index', ['item_id' => $items->id]) }}"
                                        class="text-blue-400 hover:text-blue-300 underline decoration-blue-500/30 underline-offset-4 font-semibold transition-colors">
                                        {{ $items->lending }}
                                    </a>
                                @else
                                    {{ $items->lending }}
                                @endif
                            </td>
                            @if (Auth::user()->role == 'operator')
                                <td class="px-6 py-5 text-center text-slate-400">
                                    {{ $items->total - ($items->lending + $items->repair) }}</td>
                            @endif
                            @if (Auth::user()->role == 'admin')
                                <td class="px-6 py-5 text-right flex justify-end gap-2">
                                    <a href="{{ route('items.edit', $items->id) }}"
                                        class="p-2 bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white rounded-lg transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-slate-600">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection






@extends('layouts')

@section('title', 'Peminjaman')

@section('content')

    <div class="max-w-7xl mx-auto">
        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center gap-3 text-sm font-medium">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-10 flex items-center justify-between border-b border-slate-800 pb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-white">Daftar Peminjaman</h1>
                <p class="text-slate-500 text-sm mt-1">Kelola data peminjaman inventaris Wikrama.</p>
            </div>
            <a href="{{ route('lendings.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition-all flex items-center gap-2 active:scale-95 shadow-lg shadow-blue-600/20">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Peminjaman
            </a>
        </div>

        {{-- Wrapper untuk scroll horizontal --}}
        <div class="bg-slate-950/50 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                {{-- min-w-[1200px] memaksa tabel untuk melebar sehingga scroll muncul di layar kecil --}}
                <table class="w-full text-left min-w-[1100px] border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-900/80 border-b border-slate-800 text-[11px] uppercase tracking-widest text-slate-500 font-bold">
                            <th class="px-6 py-4 text-center w-16">#</th>
                            <th class="px-6 py-4">Item</th>
                            <th class="px-6 py-4 text-center">Total</th>
                            <th class="px-6 py-4 text-center">Name</th>
                            <th class="px-6 py-4 text-center">Ket.</th>
                            <th class="px-6 py-4 text-center">Date</th>
                            {{-- Memberikan width spesifik pada status agar lebih lebar --}}
                            <th class="px-6 py-4 text-center w-48">Status</th>
                            <th class="px-6 py-4 text-center">Edited By</th>
                            @if (Auth::user()->role == 'operator')
                                <th class="px-6 py-4 text-right">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50">
                        @forelse($lendings as $index => $lending)
                            <tr class="hover:bg-slate-800/30 transition-all group">
                                <td class="px-6 py-5 text-sm text-slate-500 text-center">{{ $index + 1 }}</td>
                                <td class="px-6 py-5 font-bold text-white group-hover:text-blue-400">
                                    {{ $lending->item->name ?? 'No Item' }}
                                </td>
                                <td class="px-6 py-5 text-center font-bold text-white">{{ $lending->total }}</td>
                                <td class="px-6 py-5 text-center font-bold text-white">{{ $lending->borrower }}</td>
                                <td class="px-6 py-5 text-center font-bold text-white">{{ $lending->description }}</td>
                                <td class="px-6 py-5 text-center font-bold text-white">
                                    {{ $lending->created_at->format('d F, Y') }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span
                                        class="inline-block px-4 py-2 rounded-xl text-[10px] uppercase tracking-wider font-extrabold border transition-all whitespace-nowrap
                                        {{ $lending->status == 'borrowed'
                                            ? 'bg-orange-500/10 border-orange-500/20 text-orange-400'
                                            : 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' }}">
                                        {{ $lending->status == 'borrowed' ? 'Not Returned' : 'Returned: ' . $lending->updated_at->format('d F, Y') }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span
                                        class="text-xs font-bold text-slate-200 bg-slate-800/50 px-3 py-1 rounded-lg border border-slate-700">
                                        {{ $lending->edited_by ?? 'System' }}
                                    </span>
                                </td>
                                @if (Auth::user()->role == 'operator')
                                    <td class="px-6 py-5">
                                        <div class="flex justify-end gap-2">
                                            @if ($lending->status == 'borrowed')
                                                <form action="{{ route('lendings.update', $lending->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="returned">
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-yellow-500/10 text-yellow-500 hover:bg-yellow-500 hover:text-white rounded-xl text-xs font-bold transition-all border border-yellow-500/20 active:scale-95 whitespace-nowrap">
                                                        Return
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('lendings.destroy', $lending->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-xl transition-all border border-red-500/20 active:scale-95">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-20 text-center text-slate-600">
                                    <div class="flex flex-col items-center gap-2">
                                        <i data-lucide="inbox" class="w-10 h-10 opacity-20"></i>
                                        <p>Belum ada data peminjaman.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection



@extends('layouts')

@section('title', 'Users')

@section('content')

    <section class="flex-1 overflow-y-auto">
        <div class="max-w-7xl mx-auto">
            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center gap-3 text-sm font-medium">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-10 flex items-center justify-between border-b border-slate-800 pb-6">
                <div>
                    <h1 class="text-3xl font-extrabold text-white">Daftar Users</h1>
                    <p class="text-slate-500 text-sm mt-1">Kelola data user inventaris Wikrama.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('users.export') }}"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl transition-all flex items-center gap-2 active:scale-95 shadow-lg shadow-emerald-600/20">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                        Export Excel
                    </a>

                    <a href="{{ route('users.create') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition-all flex items-center gap-2 active:scale-95 shadow-lg shadow-blue-600/20">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        Tambah User
                    </a>
                </div>
            </div>

            <div class="bg-slate-950/50 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">
                <table class="w-full text-left">
                    <thead>
                        <tr
                            class="bg-slate-900/80 border-b border-slate-800 text-[11px] uppercase tracking-widest text-slate-500 font-bold">
                            <th class="px-6 py-4 text-center w-16">#</th>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4 text-center">Email</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50">
                        @forelse($users as $index => $user)
                            <tr class="hover:bg-slate-800/30 transition-all group">
                                <td class="px-6 py-5 text-sm text-slate-500 text-center">{{ $index + 1 }}</td>
                                <td class="px-6 py-5 font-bold text-white group-hover:text-blue-400">
                                    {{ $user->name }}</td>
                                <td class="px-6 py-5 text-center">
                                    <span
                                        class="px-3 py-1 bg-slate-800 border border-slate-700 rounded-full text-[10px] font-bold text-slate-300 uppercase">
                                        {{ $user->email }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right flex justify-end gap-2">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                        class="p-2 bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white rounded-lg transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>

                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-10 text-center text-slate-600">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    </main>

@endsection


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

</html> -->


