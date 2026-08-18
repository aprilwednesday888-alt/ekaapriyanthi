<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Beranda - Portal Pembelajaran Kelas Virtual</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            900: '#0c4a6e',
                        },
                        accent: {
                            500: '#10b981',
                            600: '#059669',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-ring': 'pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'shimmer': 'shimmer 2s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-15px)' },
                        },
                        'pulse-ring': {
                            '0%': { boxShadow: '0 0 0 0 rgba(16, 185, 129, 0.5)' },
                            '70%': { boxShadow: '0 0 0 20px rgba(16, 185, 129, 0)' },
                            '100%': { boxShadow: '0 0 0 0 rgba(16, 185, 129, 0)' },
                        },
                        shimmer: {
                            '100%': { transform: 'translateX(100%)' }
                        }
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .editable-active {
            outline: 2px dashed #f59e0b;
            outline-offset: 4px;
            border-radius: 4px;
            background-color: rgba(245, 158, 11, 0.05);
            transition: all 0.2s;
        }
        .editable-active:focus {
            outline: 2px solid #f59e0b;
            background-color: rgba(245, 158, 11, 0.1);
        }
        .preserve-3d {
            transform-style: preserve-3d;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-500 selection:text-white flex flex-col min-h-screen relative">

    <!-- Admin Floating Bar -->
    <div id="admin-bar" class="hidden fixed top-0 inset-x-0 z-[60] bg-amber-500 text-amber-950 font-bold text-xs py-2 px-4 flex justify-between items-center shadow-lg">
        <div class="flex items-center gap-2">
            <span class="animate-pulse">🔴</span>
            <span>MODE ADMIN AKTIF: Anda dapat mengedit teks halaman secara langsung dan menghapus komentar pengunjung.</span>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="saveContent()" class="px-3 py-1 bg-amber-900 text-amber-100 rounded hover:bg-amber-950 transition-colors">Simpan Konten</button>
            <button onclick="logoutAdmin()" class="px-3 py-1 bg-amber-100 text-amber-900 rounded hover:bg-white transition-colors">Keluar Mode Admin</button>
        </div>
    </div>

    <!-- Navbar / Header -->
<header class="bg-white border-b border-slate-100 sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="bg-sky-500 text-white p-2.5 rounded-2xl shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <h1 class="font-bold text-lg text-slate-900 leading-tight">Portal Pembelajaran</h1>
                <p class="text-xs text-sky-600 font-semibold tracking-wide uppercase">EKA APRIYANTHI</p>
            </div>
        </div>
        <!-- Link Navigasi -->
        <div class="flex space-x-6 text-sm font-semibold">
            <a href="/" class="text-sky-600 border-b-2 border-sky-600 pb-1">Beranda</a>
            <a href="/statistika" class="text-slate-500 hover:text-sky-600 transition">Statistika</a>
        </div>
    </div>
</header>

    <main class="flex-grow">
        <!-- Hero Welcome Section -->
        <section class="relative bg-gradient-to-br from-slate-900 via-brand-900 to-indigo-950 text-white overflow-hidden py-20 md:py-28">
            <div class="absolute inset-0 bg-pattern"></div>
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-brand-500/20 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-indigo-500/20 blur-3xl"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm mb-6">
                        <span class="text-xl">👋</span>
                        <span class="text-xs font-bold tracking-wider text-brand-100 uppercase editable" id="txt-hero-badge">Selamat Datang di Ruang Kelas Virtual</span>
                    </div>
                    
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-tight mb-6 text-white drop-shadow-[0_4px_4px_rgba(0,0,0,0.6)]">
                        <span class="editable block" id="txt-hero-title1">Eksplorasi Pembelajaran</span> 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-yellow-200 to-cyan-300 drop-shadow-md editable block mt-2" id="txt-hero-title2">Interaktif & Aplikatif</span>
                    </h2>
                    
                    <p class="text-base md:text-lg text-slate-100 leading-relaxed mb-8 max-w-2xl font-light editable drop-shadow-sm" id="txt-hero-desc1">
                        Di era transformasi digital saat ini, kemampuan mengelola informasi, merancang sistem, dan menciptakan konten multimedia yang komunikatif adalah kompetensi kunci yang sangat dibutuhkan oleh industri. 
                    </p>
                    
                    <div class="p-5 bg-white/10 border border-white/20 rounded-2xl backdrop-blur-md max-w-2xl shadow-xl">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-10 h-10 rounded-full bg-brand-500/30 flex items-center justify-center border border-brand-400/30">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-brand-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-base mb-1.5 editable" id="txt-hero-box-title">Tujuan Kelas Virtual</h3>
                                <p class="text-sm text-slate-200 leading-relaxed editable" id="txt-hero-box-desc">
                                    Website ini dirancang agar Anda dapat mengakses materi secara terstruktur dan fleksibel. Melalui portal ini, kita tidak hanya mempelajari teori, tetapi fokus pada <strong>studi kasus nyata dan penyelesaian praktikum</strong> yang relevan dengan tuntutan dunia kerja.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Learning Guide Section -->
        <section class="py-20 bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="text-brand-600 font-bold text-sm tracking-wider uppercase mb-2 block editable" id="txt-guide-badge">Metode Pembelajaran</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight editable" id="txt-guide-title">📌 Panduan & Cara Belajar</h2>
                    <p class="mt-4 text-slate-600 text-sm leading-relaxed editable" id="txt-guide-desc">Agar proses belajar Anda terarah dan mendapatkan hasil yang maksimal, silakan ikuti 4 pilar alur pembelajaran berikut pada setiap sesi perkuliahan.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Step 1 -->
                    <div class="relative bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:border-brand-300 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="absolute -top-5 -right-5 text-8xl font-black text-slate-200 opacity-50 group-hover:text-brand-100 transition-colors">1</div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 bg-brand-100 text-brand-600 rounded-2xl flex items-center justify-center mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-3 leading-snug editable" id="txt-step1-title">Eksplorasi Materi <br><span class="text-brand-600 text-sm font-semibold">(Asinkronus)</span></h3>
                            <p class="text-sm text-slate-600 leading-relaxed editable" id="txt-step1-desc">Pilih mata kuliah di menu. Pelajari materi pembuka, modul, dan simulasi interaktif yang disediakan <strong>sebelum</strong> sesi kelas sinkronus dimulai.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:border-indigo-300 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="absolute -top-5 -right-5 text-8xl font-black text-slate-200 opacity-50 group-hover:text-indigo-100 transition-colors">2</div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-3 leading-snug editable" id="txt-step2-title">Sesi Diskusi <br><span class="text-indigo-600 text-sm font-semibold">(Sinkronus)</span></h3>
                            <p class="text-sm text-slate-600 leading-relaxed editable" id="txt-step2-desc">Gunakan waktu di dalam kelas (Tatap Muka/Virtual) untuk berdiskusi. Fokus kelas adalah problem-solving, bukan sekadar mendengarkan ceramah.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:border-amber-300 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="absolute -top-5 -right-5 text-8xl font-black text-slate-200 opacity-50 group-hover:text-amber-100 transition-colors">3</div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-3 leading-snug editable" id="txt-step3-title">Pengerjaan Tugas <br><span class="text-amber-600 text-sm font-semibold">(Hands-On)</span></h3>
                            <p class="text-sm text-slate-600 leading-relaxed editable" id="txt-step3-desc">Periksa instruksi penugasan di akhir modul. Praktikkan langsung merancang sistem, mockup antarmuka, atau laporan strategi multimedia.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative bg-slate-50 rounded-3xl p-8 border border-slate-100 hover:border-accent-300 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="absolute -top-5 -right-5 text-8xl font-black text-slate-200 opacity-50 group-hover:text-accent-100 transition-colors">4</div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 bg-accent-100 text-accent-600 rounded-2xl flex items-center justify-center mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-3 leading-snug editable" id="txt-step4-title">Evaluasi & Simpan <br><span class="text-accent-600 text-sm font-semibold">(Pengumpulan)</span></h3>
                            <p class="text-sm text-slate-600 leading-relaxed editable" id="txt-step4-desc">Kirim hasil kesimpulan/karya Anda secara digital atau unggah ke dalam Google Drive Kelas sebelum batas waktu (deadline) berakhir.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Commitment Section -->
        <section class="py-20 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl">
                    <div class="grid grid-cols-1 lg:grid-cols-2">
                        <div class="p-10 md:p-16 flex flex-col justify-center">
                            <div class="inline-flex items-center gap-2 mb-6 text-brand-400 font-bold uppercase tracking-wider text-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                                </svg>
                                <span class="editable" id="txt-commit-badge">Etika Akademik</span>
                            </div>
                            <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-6 editable" id="txt-commit-title">⚖️ Komitmen Kelas</h2>
                            <p class="text-slate-400 leading-relaxed mb-8 editable" id="txt-commit-desc">
                                Jadikan website ini sebagai pusat navigasi utama Anda selama satu semester ke depan. Mari kita bersama-sama membangun ruang belajar yang menjunjung tinggi etika.
                            </p>
                            
                            <div class="space-y-6">
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="w-8 h-8 rounded-full bg-rose-500/20 flex items-center justify-center border border-rose-500/50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-rose-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-bold text-base editable" id="txt-commit-p1-title">Integritas Akademik</h4>
                                        <p class="text-sm text-slate-400 mt-1 editable" id="txt-commit-p1-desc">Hindari segala bentuk plagiarisme. Pemikiran analitis dan kerja keras Anda jauh lebih dihargai daripada hasil salin-tempel yang sempurna.</p>
                                    </div>
                                </div>
                                
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="w-8 h-8 rounded-full bg-brand-500/20 flex items-center justify-center border border-brand-500/50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-bold text-base editable" id="txt-commit-p2-title">Komunikasi Proaktif</h4>
                                        <p class="text-sm text-slate-400 mt-1 editable" id="txt-commit-p2-desc">Jika Anda menemukan kendala teknis pada materi atau instruksi tugas, jangan ragu untuk segera menghubungi dosen pengampu atau berdiskusi di grup kelas.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Visual Right Side (Video Embed) -->
                        <div class="hidden lg:flex relative bg-brand-900 border-l border-white/10 overflow-hidden items-center justify-center p-8">
                            <div class="absolute top-10 left-10 w-32 h-32 bg-brand-500/20 rounded-full blur-2xl animate-pulse"></div>
                            <div class="absolute bottom-10 right-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-2xl animate-pulse" style="animation-delay: 1s;"></div>
                            
                            <div class="relative z-10 w-full aspect-video rounded-2xl overflow-hidden shadow-2xl border border-white/20 bg-slate-900">
                                <iframe src="https://drive.google.com/file/d/1-e-u8u6NX9pVBk4lXCGb4stWT_g4-ugo/preview" class="w-full h-full border-0" allow="autoplay" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Comments Section -->
        <section class="py-16 bg-white border-t border-slate-200">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3 mb-8">
                    <span class="text-3xl">💬</span>
                    <h3 class="text-2xl font-extrabold text-slate-900 editable" id="txt-comment-title">Ruang Diskusi & Komentar</h3>
                </div>
                
                <!-- Comment Form -->
                <form id="comment-form" onsubmit="addComment(event)" class="mb-10 bg-slate-50 p-6 md:p-8 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Nama Pengunjung</label>
                        <input type="text" id="comment-name" required placeholder="Masukkan nama Anda..." class="w-full md:w-1/2 px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-all text-sm">
                    </div>
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Pesan / Pertanyaan</label>
                        <textarea id="comment-text" required rows="3" placeholder="Tuliskan komentar, masukan, atau pertanyaan terkait kelas di sini..." class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-all text-sm resize-y"></textarea>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold rounded-xl transition-all shadow-md flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Kirim Komentar
                    </button>
                </form>

                <!-- Comments List -->
                <div id="comments-container" class="space-y-4">
                    <p class="text-slate-500 italic text-sm py-4">Memuat komentar...</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white py-10 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                    </svg>
                </div>
                <span class="font-bold text-slate-800 text-sm editable" id="txt-footer-dept">Program Studi Manajemen Informatika</span>
            </div>
            
            <div class="text-center md:text-right">
                <p class="text-sm font-semibold text-slate-700 editable" id="txt-footer-dosen">Dosen Pengampu: Ni Putu Eka Apriyanthi, S.Kom., M.Kom</p>
                <div class="flex items-center justify-center md:justify-end gap-3 mt-1.5">
                    <p class="text-[11px] text-slate-500">© 2026 Portal Pembelajaran Kelas Virtual.</p>
                    <span class="text-slate-300">|</span>
                     <a href="/admin/login" class="text-xs text-slate-400 hover:text-indigo-600 font-semibold">Login Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Admin Login Modal -->
   


<!-- Container Tempat Komentar Ditampilkan -->
<div id="comments-container" class="space-y-3 mt-6"></div>
    </div>

    <!-- Application Logic (Firebase & Admin Settings) -->
    <script>
    window.isAdmin = false;

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof loadSavedContent === 'function') loadSavedContent();
        fetchComments();
    });

    // Ambil Data Komentar dari Backend Laravel
    function fetchComments() {
        fetch('/api/comments')
            .then(res => res.json())
            .then(data => renderComments(data))
            .catch(err => {
                console.error("Error fetching comments:", err);
                const container = document.getElementById('comments-container');
                if (container) {
                    container.innerHTML = '<p class="text-rose-500 text-sm py-2">Gagal memuat komentar dari database.</p>';
                }
            });
    }

    // Tampilkan Komentar ke Halaman Web
    function renderComments(comments) {
        const container = document.getElementById('comments-container');
        if (!container) return;

        if (!comments || comments.length === 0) {
            container.innerHTML = '<p class="text-slate-500 italic text-sm py-4">Belum ada komentar. Jadilah yang pertama memberikan masukan!</p>';
            return;
        }

        container.innerHTML = comments.map(c => `
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex justify-between items-start">
                <div>
                    <h4 class="text-sm font-bold text-slate-900">${escapeHTML(c.name || 'Anonim')}</h4>
                    <p class="text-xs text-slate-600 mt-1">${escapeHTML(c.text || '')}</p>
                </div>
                ${window.isAdmin ? `<button onclick="deleteComment(${c.id})" class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>` : ''}
            </div>
        `).join('');
    }

    // Tambahkan Komentar Baru ke Backend
    function addComment(e) {
        e.preventDefault();
        const nameInput = document.getElementById('comment-name');
        const textInput = document.getElementById('comment-text');

        if (!nameInput || !textInput) return;

        const name = nameInput.value.trim();
        const text = textInput.value.trim();

        if (!name || !text) return;

        fetch('/api/comments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name: name, text: text })
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal menyimpan');
            return res.json();
        })
        .then(data => {
            nameInput.value = '';
            textInput.value = '';
            fetchComments(); // Reload otomatis setelah berhasil simpan
        })
        .catch(err => {
            console.error(err);
            alert('Gagal mengirim komentar!');
        });
    }

    function deleteComment(id) {
        if (!window.isAdmin) return;
        fetch(`/api/comments/${id}`, { method: 'DELETE' })
            .then(() => fetchComments())
            .catch(err => alert('Gagal menghapus komentar!'));
    }

    function escapeHTML(str) {
        return String(str).replace(/[&<>'"]/g, tag => 
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag])
        );
    }
</script>
</body>
</html>