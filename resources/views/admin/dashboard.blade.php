<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Portal Pembelajaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <!-- Navbar Admin -->
    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="bg-indigo-600 text-white p-2 rounded-xl text-sm font-bold">AP</div>
            <span class="font-bold text-slate-800">Admin Dashboard</span>
        </div>
        <div class="flex items-center space-x-4">
            <a href="/" target="_blank" class="text-xs text-indigo-600 font-medium hover:underline">Lihat Web Utama ↗</a>
            <form action="/admin/logout" method="POST">
                @csrf
                <button type="submit" class="bg-rose-50 text-rose-600 text-xs font-bold px-4 py-2 rounded-xl hover:bg-rose-100 transition">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Konten Utama Dashboard -->
    <main class="max-w-6xl mx-auto p-6">
        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl text-sm mb-6 border border-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        <!-- Card Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Komentar</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ count($comments) }}</h3>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Status Sistem</p>
                <h3 class="text-xl font-bold text-emerald-600 mt-2">Aktif (SQLite)</h3>
            </div>
        </div>

        <!-- Tabel Kelola Komentar -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="font-bold text-slate-800">Kelola Komentar & Diskusi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase border-b border-slate-100">
                            <th class="p-4">No</th>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Komentar</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @forelse($comments as $index => $c)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4 font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="p-4 font-bold text-slate-800">{{ $c->name }}</td>
                                <td class="p-4">{{ $c->text }}</td>
                                <td class="p-4 text-xs text-slate-400">{{ $c->created_at->format('d M Y H:i') }}</td>
                                <td class="p-4 text-center">
                                    <form action="/admin/comments/{{ $c->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-semibold text-xs bg-rose-50 px-3 py-1.5 rounded-lg border border-rose-100">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-slate-400 italic">Belum ada komentar tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>