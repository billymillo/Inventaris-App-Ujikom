<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Items | InvMaster</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.0/umd/lucide.min.js"></script>
</head>

<body class="bg-slate-900 text-slate-200 antialiased min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-2xl">
        <a href="{{ route('items.index') }}"
            class="inline-flex items-center gap-2 text-slate-500 hover:text-white transition-colors mb-8 group">
            <i data-lucide="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform"></i>
            <span>Batal Edit</span>
        </a>

        <div class="bg-slate-950 border border-slate-800 rounded-[2.5rem] shadow-2xl overflow-hidden">
            <div class="p-10 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-white">Edit <span class="text-blue-400">Items</span></h1>
                    <p class="text-slate-500 mt-2">Memperbarui data: {{ $items->name }}</p>
                </div>
                <div class="p-4 bg-blue-500/10 rounded-2xl">
                    <i data-lucide="edit-3" class="w-8 h-8 text-blue-500"></i>
                </div>
            </div>

            <form action="{{ route('items.update', $items->id) }}" method="POST" class="p-10 space-y-8">
                @csrf
                @method('PUT')

                <div class="space-y-3">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-[0.2em] ml-1">Nama
                        Items</label>
                    <input type="text" name="name" value="{{ $items->name }}" required
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                </div>

                <div class="space-y-3">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-[0.2em] ml-1">Kategori
                        Barang</label>
                    <select name="category_id" required
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-6 py-4 text-white outline-none focus:border-blue-500 transition-all appearance-none">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $items->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-3">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-[0.2em] ml-1">Total Barang</label>
                    <input type="number" name="total" value="{{ $items->total }}" required
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                </div>

                <div class="space-y-3">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-[0.2em] ml-1">Barang Rusak
                        <span class="text-yellow-500">(saat ini : {{ $items->repair }})</span></label>
                    <input type="number" name="repair" value=""
                        class="w-full bg-slate-900 border border-slate-800 rounded-2xl px-6 py-4 text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                </div>

                <div class="pt-4 flex gap-4">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-extrabold py-5 rounded-2xl transition-all shadow-xl shadow-blue-600/20">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
