<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah Statistika - Portal Pembelajaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 min-h-screen flex flex-col justify-between">

    <!-- Header Navigation -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-sky-500 text-white p-2.5 rounded-2xl shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-slate-900 leading-tight">Portal Pembelajaran</h1>
                    <p class="text-xs text-sky-600 font-semibold tracking-wide uppercase">EKA APRIYANTHI</p>
                </div>
            </div>
            <!-- Menu Navigasi -->
            <div class="flex space-x-6 text-sm font-semibold">
                <a href="/" class="text-slate-500 hover:text-sky-600 transition">Beranda</a>
                <a href="/statistika" class="text-sky-600 border-b-2 border-sky-600 pb-1">Statistika</a>
            </div>
        </div>
    </header>

    <!-- Content utama Halaman Statistika -->
    <main class="max-w-6xl mx-auto px-6 py-10 w-full flex-grow">
        <!-- Banner Halaman -->
        <div class="bg-gradient-to-br from-indigo-900 via-slate-800 to-sky-900 text-white rounded-3xl p-8 md:p-12 shadow-xl mb-10">
            <span class="bg-indigo-500/30 text-indigo-200 text-xs font-semibold px-3 py-1.5 rounded-full inline-flex items-center mb-4 border border-indigo-400/30">
                📊 MATA KULIAH
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Statistika & Analisis Data</h2>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl leading-relaxed">
                Memahami konsep pengumpulan, pengolahan, penyajian, dan analisis data untuk pengambilan keputusan berbasis bukti empiris.
            </p>
        </div>

        <!-- Grid Modul / Materi Praktikum -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold mb-4">01</div>
                <h3 class="font-bold text-slate-900 mb-2">Statistika Deskriptif</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Pengukuran nilai tengah (mean, median, modus) serta penyebaran data (varians, standar deviasi).</p>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="w-10 h-10 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center font-bold mb-4">02</div>
                <h3 class="font-bold text-slate-900 mb-2">Probabilitas & Distribusi</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Konsep dasar peluang, distribusi normal, distribusi binomial, dan penerapannya.</p>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold mb-4">03</div>
                <h3 class="font-bold text-slate-900 mb-2">Uji Hipotesis</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Pengujian statistik parameter sampel menggunakan t-test, ANOVA, dan regresi linier.</p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-6">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500 gap-4">
            <div class="flex items-center space-x-2">
                <span class="bg-sky-100 text-sky-600 p-1.5 rounded-lg font-bold">MI</span>
                <span>Program Studi Manajemen Informatika</span>
            </div>
            <div class="text-center md:text-right">
                <p>Dosen Pengampu: <strong>Ni Putu Eka Apriyanthi, S.Kom., M.Kom</strong></p>
                <p class="mt-1">
                    © 2026 Portal Pembelajaran Kelas Virtual | 
                    <a href="/admin/login" class="text-sky-600 hover:underline font-bold">Login Admin</a>
                </p>
            </div>
        </div>
    </footer>

</body>
</html>