<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIMLAB UNY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#2563EB',
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                        },
                        sidebar: '#142B49',
                        secondary: '#0F172A',
                        bgmain: '#F5F7FB',
                        bordercol: '#E2E8F0',
                        txtmain: '#1E293B',
                        txtsec: '#64748B',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F5F7FB; color: #1E293B; }
        .sidebar-gradient {
            background: linear-gradient(180deg, #142B49 0%, #0D1F36 100%);
        }
        .banner-lab {
            background: linear-gradient(135deg, #E0EDFF 0%, #F0F6FF 65%, #DBEAFE 100%);
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    </style>
    @stack('styles')
</head>
<body class="h-full antialiased selection:bg-blue-600 selection:text-white"
      x-data="{
          sidebarCollapsed: false,
          mobileSidebarOpen: false,
          notifOpen: false,
          profileOpen: false,
          toastShow: {{ session('success') || session('error') || $errors->any() ? 'true' : 'false' }},
          confirmModal: { open: false, title: '', message: '', actionUrl: '', method: 'POST', btnText: 'Ya, Lanjutkan', btnClass: 'bg-blue-600 hover:bg-blue-700' },
          openConfirm(title, message, actionUrl, method = 'POST', btnText = 'Ya, Lanjutkan', btnClass = 'bg-blue-600 hover:bg-blue-700') {
              this.confirmModal = { open: true, title, message, actionUrl, method, btnText, btnClass };
          }
      }"
      x-init="setTimeout(() => { toastShow = false }, 6000)">

@php
    $currentUser = auth()->user();
    $notifikasiHeader = $currentUser ? \App\Services\NotifikasiService::getNotifikasiForUser($currentUser, 6) : [];
    $menungguVerifikasiCount = \App\Models\Peminjaman::where('status_peminjaman', 'menunggu_verifikasi')->count();
@endphp

<div class="min-h-screen flex flex-col lg:flex-row bg-[#F5F7FB]">

    <!-- Mobile Overlay -->
    <div x-show="mobileSidebarOpen" x-cloak
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

    <!-- SIDEBAR NAVIGATION -->
    <aside :class="[
                sidebarCollapsed ? 'lg:w-20' : 'lg:w-64',
                mobileSidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0'
           ]"
           class="fixed lg:sticky top-0 left-0 z-50 h-screen sidebar-gradient text-white flex flex-col justify-between transition-all duration-200 ease-in-out shrink-0 shadow-xl select-none">

        <!-- Top Brand Logo -->
        <div>
            <div class="h-18 px-4 py-4 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                    <div class="w-10 h-10 rounded-xl bg-blue-600/20 border border-blue-400/30 flex items-center justify-center shrink-0 text-blue-300 shadow-inner">
                        <i data-lucide="monitor-cog" class="w-6 h-6"></i>
                    </div>
                    <div x-show="!sidebarCollapsed" x-transition.opacity class="leading-tight">
                        <div class="text-lg font-extrabold tracking-tight text-white flex items-center gap-1.5">
                            SIMLAB
                            <span class="text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded bg-blue-500/30 text-blue-200 border border-blue-400/20">UNY</span>
                        </div>
                        <p class="text-[11px] text-slate-300/80 font-medium truncate max-w-[165px]">
                            Sistem Informasi Manajemen<br>Laboratorium Komputer
                        </p>
                    </div>
                </a>
                <button @click="mobileSidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Menu Based on Role -->
            <div class="px-3 py-4 space-y-1 overflow-y-auto max-h-[calc(100vh-175px)]">

                @if($currentUser->role === 'mahasiswa')
                    <!-- MENU MAHASISWA / PENGGUNA LAB -->
                    <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Menu Pengguna Lab</div>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dashboard</span>
                    </a>

                    <a href="{{ route('katalog.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('katalog.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="monitor" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Katalog Perangkat</span>
                    </a>

                    <a href="{{ route('peminjaman.create') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('peminjaman.create') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="calendar-plus" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Ajukan Peminjaman</span>
                    </a>

                    <a href="{{ route('peminjaman.my') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('peminjaman.my') || request()->routeIs('peminjaman.show') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="layers" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Transaksi Saya</span>
                    </a>

                    <a href="{{ route('pengembalian.mahasiswa') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pengembalian.mahasiswa') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="corner-up-left" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Pengembalian</span>
                    </a>

                    <a href="{{ route('peminjaman.riwayat') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('peminjaman.riwayat') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="history" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Riwayat Peminjaman</span>
                    </a>

                    <a href="{{ route('kms.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kms.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="book-open" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Knowledge Base (KMS)</span>
                    </a>

                @elseif($currentUser->role === 'petugas')
                    <!-- MENU PETUGAS LABORATORIUM -->
                    <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Operasional Lab (TPS)</div>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dashboard</span>
                    </a>

                    <a href="{{ route('inventaris.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('inventaris.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="database" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Inventaris Perangkat</span>
                    </a>

                    <a href="{{ route('peminjaman.verifikasi') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('peminjaman.verifikasi') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <div class="flex items-center gap-3 truncate">
                            <i data-lucide="clipboard-check" class="w-5 h-5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Pengajuan Peminjaman</span>
                        </div>
                        @if($menungguVerifikasiCount > 0)
                            <span x-show="!sidebarCollapsed" class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-500 text-slate-950">{{ $menungguVerifikasiCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('peminjaman.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('peminjaman.index') || request()->routeIs('peminjaman.create') || request()->routeIs('peminjaman.show') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="arrow-left-right" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Transaksi Peminjaman</span>
                    </a>

                    <a href="{{ route('pengembalian.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pengembalian.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="corner-up-left" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Pengembalian</span>
                    </a>

                    <a href="{{ route('pemeliharaan.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pemeliharaan.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="wrench" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Kerusakan & Pemeliharaan</span>
                    </a>

                    <div x-show="!sidebarCollapsed" class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Administrasi & Pengetahuan</div>

                    <a href="{{ route('oas.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('oas.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="file-text" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dokumen Administrasi (OAS)</span>
                    </a>

                    <a href="{{ route('kms.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kms.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="book-open" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Knowledge Base (KMS)</span>
                    </a>

                @elseif($currentUser->role === 'kepala_lab')
                    <!-- MENU KEPALA LABORATORIUM (MIS) -->
                    <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Manajerial (MIS)</div>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dashboard MIS</span>
                    </a>

                    <a href="{{ route('mis.inventaris') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('mis.inventaris') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="monitor-check" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Monitoring Inventaris</span>
                    </a>

                    <a href="{{ route('mis.transaksi') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('mis.transaksi') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="activity" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Monitoring Transaksi</span>
                    </a>

                    <a href="{{ route('mis.pemeliharaan') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('mis.pemeliharaan') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="shield-alert" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Monitoring Kerusakan</span>
                    </a>

                    <a href="{{ route('mis.laporan') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('mis.laporan*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Laporan Manajerial</span>
                    </a>

                    <div x-show="!sidebarCollapsed" class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Referensi OAS & KMS</div>

                    <a href="{{ route('oas.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('oas.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="folder-open" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Arsip Dokumen OAS</span>
                    </a>

                    <a href="{{ route('kms.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kms.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="book-open" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Knowledge Base (KMS)</span>
                    </a>

                @elseif($currentUser->role === 'admin')
                    <!-- MENU ADMIN SISTEM -->
                    <div x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Administrasi Sistem</div>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dashboard Admin</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.users.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="users" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Manajemen Pengguna</span>
                    </a>

                    <a href="{{ route('admin.rbac') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.rbac') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="shield-check" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Hak Akses (RBAC)</span>
                    </a>

                    <a href="{{ route('admin.kategori.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.kategori.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="boxes" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Data Master Kategori</span>
                    </a>

                    <a href="{{ route('kms.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('kms.*') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="book-open" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Knowledge Base (KMS)</span>
                    </a>

                    <a href="{{ route('admin.pengaturan') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.pengaturan') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                        <i data-lucide="settings" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Pengaturan Sistem</span>
                    </a>
                @endif

                <div x-show="!sidebarCollapsed" class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Akun & Notifikasi</div>

                <a href="{{ route('notifikasi') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('notifikasi') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                    <div class="flex items-center gap-3 truncate">
                        <i data-lucide="bell" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Notifikasi</span>
                    </div>
                    @if(count($notifikasiHeader) > 0)
                        <span x-show="!sidebarCollapsed" class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-blue-500/30 text-blue-200">{{ count($notifikasiHeader) }}</span>
                    @endif
                </a>

                <a href="{{ route('profil') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('profil') ? 'bg-[#2563EB] text-white shadow-md shadow-blue-600/25' : 'text-slate-200 hover:bg-white/10' }}">
                    <i data-lucide="user-circle" class="w-5 h-5 shrink-0"></i>
                    <span x-show="!sidebarCollapsed" class="truncate">Profil Saya</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="pt-1">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-rose-300 hover:bg-rose-500/20 hover:text-rose-200 transition-all">
                        <i data-lucide="log-out" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Bottom University Identity Badge -->
        <div class="p-3 border-t border-white/10">
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-white/5 border border-white/10">
                <div class="w-9 h-9 rounded-lg bg-amber-400/20 border border-amber-300/40 flex items-center justify-center shrink-0 text-amber-300 font-extrabold text-xs">
                    UNY
                </div>
                <div x-show="!sidebarCollapsed" class="overflow-hidden">
                    <p class="text-xs font-semibold text-white truncate">Universitas Negeri Yogyakarta</p>
                    <p class="text-[10px] text-slate-300 truncate">FT • Teknologi Informasi 2026</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOPBAR / HEADER -->
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur-md border-b border-[#E2E8F0] px-4 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 flex-1">
                <!-- Sidebar Toggle Button -->
                <button @click="sidebarCollapsed = !sidebarCollapsed"
                        class="hidden lg:flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition"
                        title="Perbesar/Perkecil Sidebar">
                    <i data-lucide="panel-left" class="w-4 h-4"></i>
                </button>
                <button @click="mobileSidebarOpen = true"
                        class="lg:hidden flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <!-- Global Quick Search Bar -->
                <form action="{{ $currentUser->role === 'mahasiswa' ? route('katalog.index') : ($currentUser->role === 'petugas' ? route('inventaris.index') : route('kms.index')) }}" method="GET" class="relative w-full max-w-md hidden sm:block">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari perangkat, kode inventaris, SOP, atau panduan... (Ctrl+K)"
                           class="w-full pl-10 pr-4 py-1.5 text-sm bg-slate-50 border border-slate-200 rounded-full focus:outline-none focus:border-blue-500 focus:bg-white transition">
                </form>
            </div>

            <!-- Right Controls: System Status, Notifications, User Profile -->
            <div class="flex items-center gap-3">
                <div class="hidden xl:flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    TPS • OAS • KMS • MIS Terintegrasi
                </div>

                <!-- Notification Bell Dropdown -->
                <div class="relative" @click.outside="notifOpen = false">
                    <button @click="notifOpen = !notifOpen"
                            class="relative w-10 h-10 rounded-full border border-slate-200 bg-slate-50 hover:bg-slate-100 flex items-center justify-center text-slate-700 transition">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        @if(count($notifikasiHeader) > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center shadow">
                                {{ count($notifikasiHeader) }}
                            </span>
                        @endif
                    </button>

                    <div x-show="notifOpen" x-cloak x-transition
                         class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                        <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">Pemberitahuan Sistem (OAS)</h4>
                                <p class="text-[11px] text-slate-500">Pembaruan otomatis dari aktivitas transaksi TPS</p>
                            </div>
                            <a href="{{ route('notifikasi') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Semua</a>
                        </div>
                        <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                            @forelse($notifikasiHeader as $notif)
                                <a href="{{ $notif['url'] }}" class="block px-4 py-3 hover:bg-slate-50 transition">
                                    <div class="flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5
                                            {{ $notif['tipe'] === 'danger' ? 'bg-rose-100 text-rose-600' : ($notif['tipe'] === 'warning' ? 'bg-amber-100 text-amber-600' : ($notif['tipe'] === 'success' ? 'bg-emerald-100 text-emerald-600' : 'bg-blue-100 text-blue-600')) }}">
                                            <i data-lucide="{{ $notif['ikon'] }}" class="w-4 h-4"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-bold text-slate-800 truncate">{{ $notif['judul'] }}</p>
                                            <p class="text-xs text-slate-600 line-clamp-2 mt-0.5">{{ $notif['pesan'] }}</p>
                                            <p class="text-[10px] text-slate-400 mt-1">{{ \Carbon\Carbon::parse($notif['waktu'])->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="py-8 text-center text-xs text-slate-400">
                                    Belum ada pemberitahuan terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- User Profile Dropdown -->
                <div class="relative" @click.outside="profileOpen = false">
                    <button @click="profileOpen = !profileOpen"
                            class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-full border border-slate-200 hover:bg-slate-50 transition">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr($currentUser->nama, 0, 2)) }}
                        </div>
                        <div class="hidden md:block text-left leading-tight">
                            <p class="text-xs font-bold text-slate-800 truncate max-w-[140px]">{{ $currentUser->nama }}</p>
                            <p class="text-[10px] font-medium text-slate-500">{{ $currentUser->role_label }}</p>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                    </button>

                    <div x-show="profileOpen" x-cloak x-transition
                         class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-bold text-slate-800">{{ $currentUser->nama }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $currentUser->email }}</p>
                            <span class="inline-block mt-1.5 px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $currentUser->role_label }}
                            </span>
                        </div>
                        <a href="{{ route('profil') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            <i data-lucide="user" class="w-4 h-4 text-slate-400"></i> Profil & Keamanan Akun
                        </a>
                        <a href="{{ route('notifikasi') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            <i data-lucide="bell" class="w-4 h-4 text-slate-400"></i> Semua Pemberitahuan
                        </a>
                        <div class="border-t border-slate-100 mt-1 pt-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                    <i data-lucide="log-out" class="w-4 h-4"></i> Keluar dari SIMLAB
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- BREADCRUMB & PAGE CONTENT -->
        <main class="flex-1 px-4 lg:px-8 py-6 max-w-[1600px] w-full mx-auto space-y-6">

            <!-- Toast Notification for Flash Messages -->
            @if(session('success') || session('error') || $errors->any())
                <div x-show="toastShow" x-transition
                     class="rounded-2xl border p-4 shadow-sm flex items-start justify-between gap-4
                     {{ session('success') ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-200 text-rose-900' }}">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ session('success') ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                            <i data-lucide="{{ session('success') ? 'check-circle-2' : 'alert-octagon' }}" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold">{{ session('success') ? 'Berhasil!' : 'Perhatian / Validasi Gagal' }}</h4>
                            @if(session('success'))
                                <p class="text-xs mt-0.5">{{ session('success') }}</p>
                            @endif
                            @if(session('error'))
                                <p class="text-xs mt-0.5">{{ session('error') }}</p>
                            @endif
                            @if($errors->any())
                                <ul class="list-disc list-inside text-xs mt-1 space-y-0.5">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                    <button @click="toastShow = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            @endif

            @hasSection('breadcrumb')
                <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-600 flex items-center gap-1">
                        <i data-lucide="home" class="w-3.5 h-3.5"></i> Beranda
                    </a>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
                    @yield('breadcrumb')
                </nav>
            @endif

            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="px-4 lg:px-8 py-4 bg-white border-t border-slate-200 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>
                <strong>SIMLAB</strong> — Sistem Informasi Manajemen Laboratorium Komputer • Integrasi TPS, OAS, KMS &amp; MIS
            </div>
            <div>
                Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta &copy; 2026
            </div>
        </footer>
    </div>
</div>

<!-- GLOBAL CONFIRMATION MODAL -->
<div x-show="confirmModal.open" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div @click.outside="confirmModal.open = false"
         class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900" x-text="confirmModal.title">Konfirmasi Tindakan</h3>
                <p class="text-xs text-slate-500">Pastikan data sudah benar sebelum melanjutkan.</p>
            </div>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed" x-text="confirmModal.message"></p>
        <div class="flex items-center justify-end gap-2 pt-2">
            <button type="button" @click="confirmModal.open = false"
                    class="px-4 py-2 rounded-xl text-xs font-semibold border border-slate-200 text-slate-600 hover:bg-slate-50">
                Batal
            </button>
            <form :action="confirmModal.actionUrl" method="POST">
                @csrf
                <template x-if="confirmModal.method !== 'POST'">
                    <input type="hidden" name="_method" :value="confirmModal.method">
                </template>
                <button type="submit"
                        :class="confirmModal.btnClass"
                        class="px-4 py-2 rounded-xl text-xs font-semibold text-white shadow-sm transition"
                        x-text="confirmModal.btnText">
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
@stack('scripts')
</body>
</html>
