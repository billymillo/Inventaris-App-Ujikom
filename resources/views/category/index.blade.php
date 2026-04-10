@extends('layouts')

@section('title', 'Kategori')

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
                    <h1 class="text-3xl font-extrabold text-white">Daftar Kategori</h1>
                    <p class="text-slate-500 text-sm mt-1">Kelola data kategori inventaris Wikrama.</p>
                </div>
                <a href="{{ route('categories.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition-all flex items-center gap-2 active:scale-95 shadow-lg shadow-blue-600/20">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Kategori
                </a>
            </div>

            <div class="bg-slate-950/50 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">
                <table class="w-full text-left">
                    <thead>
                        <tr
                            class="bg-slate-900/80 border-b border-slate-800 text-[11px] uppercase tracking-widest text-slate-500 font-bold">
                            <th class="px-6 py-4 text-center w-16">#</th>
                            <th class="px-6 py-4">Nama Kategori</th>
                            <th class="px-6 py-4 text-center">Divisi</th>
                            <th class="px-6 py-4 text-center">Total Items</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50">
                        @forelse($categories as $index => $category)
                            <tr class="hover:bg-slate-800/30 transition-all group">
                                <td class="px-6 py-5 text-sm text-slate-500 text-center">{{ $index + 1 }}</td>
                                <td class="px-6 py-5 font-bold text-white group-hover:text-blue-400">
                                    {{ $category->name }}</td>
                                <td class="px-6 py-5 text-center">
                                    <span
                                        class="px-3 py-1 bg-slate-800 border border-slate-700 rounded-full text-[10px] font-bold text-slate-300 uppercase">
                                        {{ $category->division }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center text-slate-400">{{ $category->total_items }}</td>
                                <td class="px-6 py-5 text-right flex justify-end gap-2">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="p-2 bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white rounded-lg transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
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
