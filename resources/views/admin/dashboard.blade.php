<?php if (function_exists('requireAdmin')) requireAdmin(); ?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dasbor Admin Eksekutif Nusaflight</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-secondary": "#ffffff",
                    "tertiary-fixed": "#eddcff",
                    "surface-container": "#eeedf4",
                    "surface-container-high": "#e9e7ef",
                    "secondary": "#555d7e",
                    "outline": "#757682",
                    "on-secondary-container": "#555e7f",
                    "on-primary-container": "#90a8ff",
                    "tertiary-fixed-dim": "#d7baff",
                    "secondary-fixed": "#dce1ff",
                    "primary-fixed": "#dce1ff",
                    "on-tertiary-container": "#c298ff",
                    "surface-dim": "#dad9e1",
                    "surface": "#faf8ff",
                    "tertiary": "#3c0079",
                    "primary-container": "#1e3a8a",
                    "primary": "#00236f",
                    "on-surface-variant": "#444651",
                    "on-secondary-fixed": "#111a37",
                    "on-tertiary-fixed-variant": "#600cb9",
                    "tertiary-container": "#5800ae",
                    "inverse-on-surface": "#f1f0f7",
                    "inverse-primary": "#b6c4ff",
                    "on-primary-fixed": "#00164e",
                    "on-error-container": "#93000a",
                    "surface-bright": "#faf8ff",
                    "background": "#faf8ff",
                    "on-surface": "#1a1b21",
                    "error": "#ba1a1a",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary": "#ffffff",
                    "on-primary": "#ffffff",
                    "on-error": "#ffffff",
                    "inverse-surface": "#2f3036",
                    "surface-container-low": "#f4f3fa",
                    "on-tertiary-fixed": "#280056",
                    "surface-container-highest": "#e3e1e9",
                    "surface-variant": "#e3e1e9",
                    "secondary-fixed-dim": "#bdc5eb",
                    "error-container": "#ffdad6",
                    "on-background": "#1a1b21",
                    "surface-tint": "#4059aa",
                    "on-secondary-fixed-variant": "#3d4565",
                    "secondary-container": "#d0d8ff",
                    "primary-fixed-dim": "#b6c4ff",
                    "on-primary-fixed-variant": "#264191",
                    "outline-variant": "#c5c5d3"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "fontFamily": {
                    "headline": ["Plus Jakarta Sans"],
                    "body": ["Plus Jakarta Sans"],
                    "label": ["Plus Jakarta Sans"]
            }
          },
        },
      }
    </script>
<style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(24px);
        }
    </style>
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
@include('components.admin-sidebar')
<!-- Main Content Area -->
<main class="flex-1 flex flex-col min-w-0">
<!-- TopAppBar Component -->
<header class="flex justify-between items-center w-full px-8 h-20 bg-[#faf8ff] sticky top-0 z-30 shadow-[0px_24px_48px_rgba(0,35,111,0.06)]">
<div class="flex items-center gap-4 flex-1">
<div class="relative w-96">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
<input class="w-full bg-surface-container-low border-none rounded-xl py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-tertiary transition-all" placeholder="Cari penerbangan, manifes, atau aset..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex gap-4 items-center">
<button class="material-symbols-outlined text-slate-500 hover:bg-blue-50/50 p-2 rounded-full transition-all" title="Notifikasi">notifications</button>
<button class="material-symbols-outlined text-slate-500 hover:bg-blue-50/50 p-2 rounded-full transition-all" title="Pengaturan">settings</button>
<button class="material-symbols-outlined text-slate-500 hover:bg-blue-50/50 p-2 rounded-full transition-all" title="Bantuan">help</button>
</div>
<div class="h-8 w-[1px] bg-outline-variant/30"></div>
<div class="flex items-center gap-3">
<div class="text-right">
<p class="text-sm font-bold text-[#1E3A8A]">Kapten Aris</p>
<p class="text-[10px] uppercase tracking-widest text-slate-500">Direktur Armada</p>
</div>
<img alt="Executive Admin Portrait" class="w-10 h-10 rounded-xl object-cover shadow-sm" data-alt="Professional portrait of a mature executive male with salt and pepper hair in a sharp navy suit against a soft office background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB_Jj3Ir_lpTwy7g6c1cmExGr_2vBTpy_g9ix0uu4Uw_9GEfF0IegKxhsIQ4vk13pB6l0uG7UiU2D9WLNsGCM_9lXunxJmICVMkIHbbyU5Q3A6ZK53cDnpCBjvODAAMBm-ymA3O80CN9Cqf0ylLMmFghkO3QLg_Spc7J-U1BZDjc4A2R14Awv3J41hQ7qZMexZ7oAETUsxuSIIqp_o288TynniOIFjqJam1WAfYB6lQ1fCzw6TsqRpTutcJvKqTcHnbhylk_GOS4Q"/>
</div>
</div>
</header>
<!-- Dashboard Canvas -->
<div class="p-8 space-y-8 overflow-y-auto no-scrollbar">
<!-- Page Header -->
<div class="flex justify-between items-end">
<div>
<h2 class="text-3xl font-extrabold text-primary font-headline tracking-tight">Dasbor Eksekutif</h2>
<p class="text-on-surface-variant font-body">Ikhtisar performa dan logistik Nusaflight.</p>
</div>
<div class="flex gap-3">
<div class="bg-surface-container-low px-4 py-2 rounded-xl flex items-center gap-2 text-sm font-medium">
<span class="material-symbols-outlined text-sm">calendar_today</span>
<span>12 Okt - 11 Nov, 2023</span>
</div>
</div>
</div>
<!-- Bento Grid Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm space-y-4">
<div class="flex justify-between items-start">
<div class="bg-primary-container/10 p-2 rounded-lg">
<span class="material-symbols-outlined text-primary">account_balance_wallet</span>
</div>
<span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md">+12.4%</span>
</div>
<div>
<p class="text-sm font-label text-slate-500 uppercase tracking-widest">Total Pendapatan</p>
<h3 class="text-2xl font-black text-primary">IDR 8.42B</h3>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm space-y-4">
<div class="flex justify-between items-start">
<div class="bg-tertiary-container/10 p-2 rounded-lg">
<span class="material-symbols-outlined text-tertiary">flight_takeoff</span>
</div>
<span class="text-xs font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-md">Stabil</span>
</div>
<div>
<p class="text-sm font-label text-slate-500 uppercase tracking-widest">Penerbangan Aktif</p>
<h3 class="text-2xl font-black text-primary">142</h3>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm space-y-4">
<div class="flex justify-between items-start">
<div class="bg-secondary-container/20 p-2 rounded-lg">
<span class="material-symbols-outlined text-secondary">person_pin_circle</span>
</div>
<span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md">+4.1%</span>
</div>
<div>
<p class="text-sm font-label text-slate-500 uppercase tracking-widest">Penumpang</p>
<h3 class="text-2xl font-black text-primary">3,890</h3>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm space-y-4">
<div class="flex justify-between items-start">
<div class="bg-outline-variant/20 p-2 rounded-lg">
<span class="material-symbols-outlined text-outline">airline_seat_recline_extra</span>
</div>
<span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-md">-0.8%</span>
</div>
<div>
<p class="text-sm font-label text-slate-500 uppercase tracking-widest">Rata-rata Okupansi</p>
<h3 class="text-2xl font-black text-primary">88.4%</h3>
</div>
</div>
</div>
<!-- Main Dashboard Content Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Revenue Trends Chart (Large) -->
<div class="lg:col-span-2 bg-surface-container-lowest p-8 rounded-xl shadow-sm">
<div class="flex justify-between items-center mb-8">
<h4 class="text-lg font-bold text-primary font-headline">Tren Pendapatan</h4>
<div class="flex gap-2">
<button class="text-xs font-bold px-3 py-1 bg-primary text-white rounded-md">Harian</button>
<button class="text-xs font-bold px-3 py-1 text-slate-500 hover:bg-slate-100 rounded-md">Mingguan</button>
</div>
</div>
<!-- Mock Line Chart Visualization -->
<div class="relative h-64 w-full">
<div class="absolute inset-0 flex items-end justify-between px-2">
<div class="w-2 bg-primary/10 h-[30%] rounded-t-sm"></div>
<div class="w-2 bg-primary/10 h-[45%] rounded-t-sm"></div>
<div class="w-2 bg-primary/10 h-[40%] rounded-t-sm"></div>
<div class="w-2 bg-primary/20 h-[55%] rounded-t-sm"></div>
<div class="w-2 bg-primary/20 h-[50%] rounded-t-sm"></div>
<div class="w-2 bg-primary/40 h-[65%] rounded-t-sm"></div>
<div class="w-2 bg-primary/30 h-[60%] rounded-t-sm"></div>
<div class="w-2 bg-primary/50 h-[75%] rounded-t-sm"></div>
<div class="w-2 bg-primary/60 h-[85%] rounded-t-sm"></div>
<div class="w-2 bg-primary/40 h-[70%] rounded-t-sm"></div>
<div class="w-2 bg-primary/80 h-[90%] rounded-t-sm"></div>
<div class="w-2 bg-primary/100 h-[95%] rounded-t-sm"></div>
</div>
<!-- SVG Line Overlay -->
<svg class="absolute inset-0 h-full w-full" preserveaspectratio="none" viewbox="0 0 100 100">
<path d="M0,70 L10,55 L20,60 L30,45 L40,50 L50,35 L60,40 L70,25 L80,15 L90,30 L100,5" fill="none" stroke="#00236f" stroke-width="2" vector-effect="non-scaling-stroke"></path>
</svg>
<div class="absolute bottom-[-24px] w-full flex justify-between text-[10px] text-slate-400 font-label">
<span>01 OCT</span>
<span>08 OCT</span>
<span>15 OCT</span>
<span>22 OCT</span>
<span>29 OCT</span>
<span>05 NOV</span>
</div>
</div>
</div>
<!-- Recent Bookings List -->
<div class="bg-surface-container-low p-8 rounded-xl space-y-6">
<div class="flex justify-between items-center">
<h4 class="text-lg font-bold text-primary font-headline">Pemesanan Terbaru</h4>
<span class="material-symbols-outlined text-slate-400 cursor-pointer">more_horiz</span>
</div>
<div class="space-y-4">
<div class="flex items-center gap-4 p-3 bg-white rounded-xl shadow-sm">
<div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center font-bold text-xs text-primary">JD</div>
<div class="flex-1">
<p class="text-sm font-bold text-on-surface">James D'Angelo</p>
<p class="text-[10px] text-slate-500 uppercase">First Class • NF-402</p>
</div>
<div class="text-xs font-bold text-green-600">TERKONFIRMASI</div>
</div>
<div class="flex items-center gap-4 p-3 bg-white rounded-xl shadow-sm">
<div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center font-bold text-xs text-primary">ST</div>
<div class="flex-1">
<p class="text-sm font-bold text-on-surface">Sarah Tan</p>
<p class="text-[10px] text-slate-500 uppercase">Executive • NF-118</p>
</div>
<div class="text-xs font-bold text-amber-600">MENUNGGU</div>
</div>
<div class="flex items-center gap-4 p-3 bg-white rounded-xl shadow-sm">
<div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center font-bold text-xs text-primary">RK</div>
<div class="flex-1">
<p class="text-sm font-bold text-on-surface">Rohan Kapoor</p>
<p class="text-[10px] text-slate-500 uppercase">Jet Pribadi • PJ-002</p>
</div>
<div class="text-xs font-bold text-green-600">TERKONFIRMASI</div>
</div>
<div class="flex items-center gap-4 p-3 bg-white rounded-xl shadow-sm">
<div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center font-bold text-xs text-primary">ML</div>
<div class="flex-1">
<p class="text-sm font-bold text-on-surface">Marc LeBlanc</p>
<p class="text-[10px] text-slate-500 uppercase">Executive • NF-992</p>
</div>
<div class="text-xs font-bold text-red-600">DIBATALKAN</div>
</div>
</div>
<button class="w-full text-xs font-bold text-primary hover:underline transition-all">Lihat Semua Reservasi</button>
</div>
</div>
<!-- Live Flight Status Table Section -->
<section class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm">
<div class="p-8 border-b border-outline-variant/10 flex justify-between items-center">
<div>
<h4 class="text-xl font-extrabold text-primary font-headline">Status Penerbangan Langsung</h4>
<p class="text-sm text-slate-500">Telemetri waktu nyata dan pelacakan manifes.</p>
</div>
<div class="flex gap-4">
<div class="flex items-center gap-2 px-3 py-1.5 border border-outline-variant/30 rounded-lg text-xs font-medium">
<div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                            Pembaruan Langsung
                        </div>
<button class="bg-primary text-white text-xs font-bold px-4 py-2 rounded-lg">Ekspor CSV</button>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container-low text-slate-500 font-label text-[10px] uppercase tracking-widest">
<th class="px-8 py-4">Nomor Penerbangan</th>
<th class="px-8 py-4">Rute</th>
<th class="px-8 py-4">Status</th>
<th class="px-8 py-4 text-center">Faktor Muat</th>
<th class="px-8 py-4 text-right">Gerbang</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/5">
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-8 py-5 font-bold text-primary">NF-402</td>
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<span class="text-sm font-bold">CGK</span>
<span class="material-symbols-outlined text-xs text-slate-300">east</span>
<span class="text-sm font-bold">SIN</span>
</div>
</td>
<td class="px-8 py-5">
<span class="px-3 py-1 bg-green-50 text-green-700 text-[10px] font-black rounded-full uppercase">Tepat Waktu</span>
</td>
<td class="px-8 py-5">
<div class="flex items-center justify-center gap-3">
<div class="flex-1 max-w-[100px] bg-slate-100 h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[94%]"></div>
</div>
<span class="text-xs font-bold text-on-surface">94%</span>
</div>
</td>
<td class="px-8 py-5 text-right font-mono text-sm">G24</td>
</tr>
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-8 py-5 font-bold text-primary">NF-118</td>
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<span class="text-sm font-bold">DPS</span>
<span class="material-symbols-outlined text-xs text-slate-300">east</span>
<span class="text-sm font-bold">CGK</span>
</div>
</td>
<td class="px-8 py-5">
<span class="px-3 py-1 bg-blue-50 text-blue-700 text-[10px] font-black rounded-full uppercase">Masuk Pesawat</span>
</td>
<td class="px-8 py-5">
<div class="flex items-center justify-center gap-3">
<div class="flex-1 max-w-[100px] bg-slate-100 h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[82%]"></div>
</div>
<span class="text-xs font-bold text-on-surface">82%</span>
</div>
</td>
<td class="px-8 py-5 text-right font-mono text-sm">A03</td>
</tr>
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-8 py-5 font-bold text-primary">NF-992</td>
<td class="px-8 py-5">
<div class="flex items-center gap-3">
<span class="text-sm font-bold">KUL</span>
<span class="material-symbols-outlined text-xs text-slate-300">east</span>
<span class="text-sm font-bold">CGK</span>
</div>
</td>
<td class="px-8 py-5">
<span class="px-3 py-1 bg-amber-50 text-amber-700 text-[10px] font-black rounded-full uppercase">Terlambat</span>
</td>
<td class="px-8 py-5">
<div class="flex items-center justify-center gap-3">
<div class="flex-1 max-w-[100px] bg-slate-100 h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[67%]"></div>
</div>
<span class="text-xs font-bold text-on-surface">67%</span>
</div>
</td>
<td class="px-8 py-5 text-right font-mono text-sm">B12</td>
</tr>
</tbody>
</table>
</div>
<div class="p-6 bg-surface-container-low text-center">
<button class="text-xs font-bold text-primary uppercase tracking-widest hover:tracking-[0.2em] transition-all">Lihat Semua Rute Aktif</button>
</div>
</section>
</div>
</main>
<!-- FAB Action (Suppressed on Admin Dashboard as per relevance rules but added contextually for quick alert) -->
<button class="fixed bottom-8 right-8 bg-tertiary-container text-white p-4 rounded-xl shadow-2xl scale-95 active:scale-90 transition-transform flex items-center gap-3">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add_alert</span>
<span class="text-xs font-bold uppercase tracking-widest">Kirim Peringatan Sistem</span>
</button>
</body></html>