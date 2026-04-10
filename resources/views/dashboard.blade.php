@extends('layouts')

@section('title', 'Kategori')

@section('content')

    <main class="flex-1 flex flex-col overflow-hidden relative z-10 bg-slate-900">
        <section class="flex-1 overflow-y-auto custom-scrollbar">
            <div class="max-w-7xl">
                <div class="mb-10 flex items-center justify-between gap-6 pb-6 border-b border-slate-800/80">
                    <div>
                        <h1 class="text-3xl font-extrabold tracking-tight text-white">Main Dashboard</h1>
                        <p class="text-slate-500 mt-1.5 italic">Gunakan menu di sidebar untuk mengelola data inventaris.
                        </p>
                    </div>
                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition-all shadow-lg flex items-center gap-2 active:scale-95">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Barang
                    </button>
                </div>

                <div
                    class="p-10 border-2 border-dashed border-slate-800 rounded-3xl flex flex-col items-center justify-center text-slate-700 text-center shadow-inner">
                    <i data-lucide="monitor-off" class="w-16 h-16 mb-5 opacity-20"></i>
                    <p class="font-bold uppercase tracking-widest text-xs opacity-30">Content Area Placeholder</p>
                </div>
            </div>
        </section>

    </main>
@endsection
