@extends('layouts')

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
