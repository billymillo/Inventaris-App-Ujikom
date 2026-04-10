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
