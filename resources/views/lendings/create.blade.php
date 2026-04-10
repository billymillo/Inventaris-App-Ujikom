<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Barang | InvMaster</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Memastikan library icon terload --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.0/umd/lucide.min.js"></script>
</head>

<body class="bg-slate-900 text-slate-200 antialiased min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-2xl my-10">
        {{-- Tombol Kembali --}}
        <a href="{{ route('lendings.index') }}"
            class="inline-flex items-center gap-2 text-slate-500 hover:text-white transition-colors mb-8 group">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            <span>Kembali ke Daftar</span>
        </a>

        <div class="bg-slate-950 border border-slate-800 rounded-[2.5rem] shadow-2xl overflow-hidden">
            {{-- Header --}}
            <div class="p-10 border-b border-slate-800 bg-slate-900/50">
                <h1 class="text-3xl font-bold text-white"> Peminjaman <span class="text-blue-400"> Barang</span></h1>
                <p class="text-slate-500 mt-2">Masukkan detail peminjaman barang inventaris.</p>
            </div>

            {{-- Form Start --}}
            <form action="{{ route('lendings.store') }}" method="POST" class="p-10 space-y-8">
                @csrf

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <strong class="font-bold">Gagal Simpan!</strong>
                        <ul class="mt-2 ml-4 list-disc text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{-- Input Nama Peminjam --}}
                <div class="space-y-3">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-[0.2em] ml-1">Nama
                        Peminjam</label>
                    <input type="text" name="borrower" required placeholder="Nama lengkap peminjam"
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                </div>

                {{-- Container untuk Dynamic Items --}}
                <div id="dynamic-items-container" class="space-y-6">
                    {{-- Baris Utama (Index 0) - Tidak bisa dihapus --}}
                    <div class="item-row relative bg-slate-900/30 p-8 rounded-3xl border border-slate-800/50">
                        <div class="grid grid-cols-12 gap-4">
                            <div class="col-span-8 space-y-3">
                                <label
                                    class="text-[10px] font-bold text-slate-600 uppercase tracking-widest ml-1">Barang</label>
                                <select name="items[0][item_id]" required
                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500">
                                    <option value="" disabled selected>Pilih Barang</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-4 space-y-3">
                                <label
                                    class="text-[10px] font-bold text-slate-600 uppercase tracking-widest ml-1">Total</label>
                                <input type="number" name="items[0][total]" required placeholder="0"
                                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500">

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol Tambah Barang (More) --}}
                <div class="flex justify-start">
                    <button type="button" id="add-more-item"
                        class="flex items-center gap-2 text-blue-400 hover:text-blue-300 font-bold text-sm transition-colors ml-1">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Tambah Barang Lagi</span>
                    </button>
                </div>

                {{-- Input Keterangan (Textarea) --}}
                <div class="space-y-3">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-[0.2em] ml-1">Keterangan</label>
                    <textarea name="description" rows="4" placeholder="Contoh: Pinjam untuk keperluan praktikum..."
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all resize-none"></textarea>
                </div>

                {{-- Tombol Submit --}}
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-extrabold py-5 rounded-2xl transition-all shadow-xl shadow-blue-600/20 active:scale-[0.98]">
                        Simpan Peminjaman Barang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const container = document.getElementById('dynamic-items-container');
        const addBtn = document.getElementById('add-more-item');

        // Fungsi sinkronisasi index agar items[0], items[1], dst tetap urut
        function updateIndices() {
            const rows = container.querySelectorAll('.item-row');
            rows.forEach((row, index) => {
                const select = row.querySelector('select');
                const input = row.querySelector('input[type="number"]');
                if (select) select.name = `items[${index}][item_id]`;
                if (input) input.name = `items[${index}][total]`;
            });
        }

        // Event Klik Tambah Barang
        addBtn.addEventListener('click', () => {
            const currentIndex = container.querySelectorAll('.item-row').length;
            const newRow = document.createElement('div');

            // Menggunakan 'relative' agar tombol X bisa diposisi 'absolute'
            newRow.className =
                'item-row relative bg-slate-900/30 p-8 rounded-3xl border border-slate-800/50 shadow-inner';

            newRow.innerHTML = `
                <button type="button" class="remove-item absolute -top-2 -right-2 bg-red-600 hover:bg-red-700 text-white p-1.5 rounded-lg shadow-lg z-50 transition-transform active:scale-90">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-8 space-y-3">
                        <label class="text-[10px] font-bold text-slate-600 uppercase tracking-widest ml-1">Barang</label>
                        <select name="items[${currentIndex}][item_id]" required 
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500">
                            <option value="" disabled selected>Pilih Barang</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-4 space-y-3">
                        <label class="text-[10px] font-bold text-slate-600 uppercase tracking-widest ml-1">Total</label>
                        <input type="number" name="items[${currentIndex}][total]" required placeholder="0" 
                            class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500">
                    </div>
                </div>
            `;

            container.appendChild(newRow);
            lucide.createIcons(); // Penting: render icon Lucide untuk element baru
        });

        // Event Klik Hapus (Delegasi)
        container.addEventListener('click', (e) => {
            if (e.target.closest('.remove-item')) {
                const row = e.target.closest('.item-row');
                row.remove(); // Hapus element secara instan
                updateIndices(); // Re-index name atribut
            }
        });

        // Render icon saat halaman pertama kali dimuat
        lucide.createIcons();
    </script>
</body>

</html>
