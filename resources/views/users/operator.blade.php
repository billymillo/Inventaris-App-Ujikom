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
                                    <form action="{{ route('users.resetPassword', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin mereset password user ini?')">
                                        @csrf
                                        <button type="submit"
                                            class="p-2 bg-yellow-500/10 text-yellow-400 hover:bg-yellow-500 hover:text-white rounded-lg transition-all">
                                            <p>Reset Password</p>
                                        </button>
                                    </form>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition-all">
                                            <p>Delete</p>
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
