<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke SIMLAB — Sistem Informasi Manajemen Laboratorium Komputer UNY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F5F7FB; color: #1E293B; }
        .hero-bg {
            background: linear-gradient(145deg, #142B49 0%, #1E3A8A 55%, #0F172A 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 lg:p-8 bg-[#F5F7FB]"
      x-data="{
          showPass: false,
          loginVal: '{{ old('login') }}',
          passVal: '',
          fillDemo(email, pass) {
              this.loginVal = email;
              this.passVal = pass;
          }
      }">

<div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

    <!-- Left Column: Brand & Academic Project Identity -->
    <div class="lg:col-span-6 hero-bg text-white p-8 lg:p-10 flex flex-col justify-between relative overflow-hidden">
        <div class="relative z-10 space-y-6">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-300 shadow-lg">
                    <i data-lucide="monitor-cog" class="w-7 h-7"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl font-extrabold tracking-tight">SIMLAB</h1>
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-md bg-blue-500/30 text-blue-200 border border-blue-400/30">FT UNY 2026</span>
                    </div>
                    <p class="text-xs text-blue-200/90 font-medium">Sistem Informasi Manajemen Laboratorium Komputer</p>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <h2 class="text-xl lg:text-2xl font-bold leading-snug">
                    Integrasi Pengelolaan Operasional, Dokumen, Pengetahuan &amp; Analitik Laboratorium
                </h2>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Platform terpadu berbasis web untuk mendukung aktivitas inventaris perangkat fisik, transaksi peminjaman &amp; pengembalian, otomasi dokumen, basis pengetahuan teknis, serta pelaporan manajerial secara real-time.
                </p>
            </div>

            <!-- 4 Integrated Subsystems Badges -->
            <div class="grid grid-cols-2 gap-3 pt-2">
                <div class="p-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-xs">
                    <div class="flex items-center gap-2 text-blue-300 text-xs font-bold">
                        <i data-lucide="cpu" class="w-4 h-4"></i> Modul TPS
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1">Inventaris unit fisik, verifikasi peminjaman, pengembalian &amp; pemeliharaan.</p>
                </div>
                <div class="p-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-xs">
                    <div class="flex items-center gap-2 text-emerald-300 text-xs font-bold">
                        <i data-lucide="file-check-2" class="w-4 h-4"></i> Modul OAS
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1">Otomasi dokumen bukti transaksi PDF, arsip SOP &amp; pemberitahuan.</p>
                </div>
                <div class="p-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-xs">
                    <div class="flex items-center gap-2 text-amber-300 text-xs font-bold">
                        <i data-lucide="book-open-check" class="w-4 h-4"></i> Modul KMS
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1">Basis pengetahuan SOP laboratorium, panduan perangkat &amp; troubleshooting.</p>
                </div>
                <div class="p-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-xs">
                    <div class="flex items-center gap-2 text-purple-300 text-xs font-bold">
                        <i data-lucide="bar-chart-big" class="w-4 h-4"></i> Modul MIS
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1">Dashboard eksekutif, grafik analitik, pendukung keputusan &amp; 7 laporan.</p>
                </div>
            </div>
        </div>

        <div class="relative z-10 pt-8 border-t border-white/10 mt-6 flex items-center justify-between text-xs text-slate-300">
            <div>
                <p class="font-bold text-white">Project-Based Learning (PBL) — Manajemen Sistem Informasi</p>
                <p class="text-[11px] text-slate-400">Program Studi Teknologi Informasi • Fakultas Teknik • Universitas Negeri Yogyakarta</p>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold">Kelompok 5</span>
        </div>
    </div>

    <!-- Right Column: Login Form & Development Demo Accounts -->
    <div class="lg:col-span-6 p-8 lg:p-10 flex flex-col justify-between bg-white">
        <div class="space-y-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Autentikasi Terpusat SIMLAB
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900 mt-2">Masuk ke Akun Anda</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Masukkan Email, Username, atau NIM/NIP terdaftar. Sistem akan mengarahkan Anda ke dashboard sesuai role pada database.
                </p>
            </div>

            @if(session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <i data-lucide="x-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="login" class="block text-xs font-bold text-slate-700 mb-1.5">Email / Username / NIM / NIP</label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" id="login" name="login" x-model="loginVal" required autofocus
                               placeholder="Contoh: mahasiswa@simlab.test atau 24051130086"
                               class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi (Password)</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input :type="showPass ? 'text' : 'password'" id="password" name="password" x-model="passVal" required
                               placeholder="Masukkan kata sandi akun..."
                               class="w-full pl-10 pr-11 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                        <button type="button" @click="showPass = !showPass"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1"
                                title="Tampilkan/Sembunyikan Password">
                            <i x-show="!showPass" data-lucide="eye" class="w-4 h-4"></i>
                            <i x-show="showPass" data-lucide="eye-off" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>Ingat sesi masuk saya</span>
                    </label>
                    <span class="text-slate-400">Keamanan Hash Bcrypt</span>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white font-bold text-sm shadow-lg shadow-blue-600/25 flex items-center justify-center gap-2 transition">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk ke Sistem SIMLAB</span>
                </button>
            </form>
        </div>

        <!-- Demo Accounts Box (Development Environment Only) -->
        @if(app()->environment('local', 'development', 'testing'))
            <div class="mt-6 pt-5 border-t border-slate-200">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                        <i data-lucide="terminal" class="w-3.5 h-3.5 text-blue-600"></i>
                        Akun Demo Lingkungan Pengembangan (Klik untuk Isi)
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">4 Role RBAC</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <button type="button" @click="fillDemo('mahasiswa@simlab.test', 'Mahasiswa123!')"
                            class="text-left p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-blue-700">1. Mahasiswa / Pengguna</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 font-semibold">Mahasiswa</span>
                        </div>
                        <p class="text-[11px] text-slate-500 truncate mt-0.5">mahasiswa@simlab.test • Mahasiswa123!</p>
                    </button>

                    <button type="button" @click="fillDemo('petugas@simlab.test', 'Petugas123!')"
                            class="text-left p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-blue-700">2. Petugas Laboratorium</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 font-semibold">Petugas</span>
                        </div>
                        <p class="text-[11px] text-slate-500 truncate mt-0.5">petugas@simlab.test • Petugas123!</p>
                    </button>

                    <button type="button" @click="fillDemo('kepala@simlab.test', 'Kepala123!')"
                            class="text-left p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-blue-700">3. Kepala Laboratorium</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-purple-100 text-purple-700 font-semibold">Kepala Lab</span>
                        </div>
                        <p class="text-[11px] text-slate-500 truncate mt-0.5">kepala@simlab.test • Kepala123!</p>
                    </button>

                    <button type="button" @click="fillDemo('admin@simlab.test', 'Admin123!')"
                            class="text-left p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-blue-700">4. Admin Sistem</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">Admin</span>
                        </div>
                        <p class="text-[11px] text-slate-500 truncate mt-0.5">admin@simlab.test • Admin123!</p>
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
</body>
</html>
