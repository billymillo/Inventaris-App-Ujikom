<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | InvMaster</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.0/umd/lucide.min.js"></script>
</head>

<body
    class="bg-slate-900 text-slate-200 antialiased h-screen flex items-center justify-center overflow-hidden font-sans">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-purple-600/10 rounded-full blur-[120px]"></div>
    </div>

    <div class="text-center relative z-10 px-6">
        <div class="relative inline-block mb-8">
            <h1 class="text-[150px] font-black text-slate-800 leading-none select-none">404</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="bg-blue-600 p-5 rounded-3xl shadow-2xl shadow-blue-600/40 animate-bounce">
                    <i data-lucide="search-x" class="w-12 h-12 text-white"></i>
                </div>
            </div>
        </div>

        <h2 class="text-3xl font-bold text-white mb-4">Waduh! Halaman Hilang</h2>
        <p class="text-slate-400 max-w-md mx-auto mb-10 leading-relaxed">
            Maaf, halaman yang Anda cari tidak ditemukan atau telah dipindahkan ke dimensi lain. Silakan kembali ke
            jalan yang benar.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ url()->previous() }}"
                class="w-full sm:w-auto px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-2xl transition-all flex items-center justify-center gap-2 border border-slate-700">
                <i data-lucide="arrow-left" class="w-5 h-5"></i> Kembali
            </a>
            <a href="{{ route('login') }}"
                class="w-full sm:w-auto px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl transition-all shadow-lg shadow-blue-600/20 flex items-center justify-center gap-2">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Ke Halaman Utama
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
