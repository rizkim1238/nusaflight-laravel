<?php if (function_exists('requireAdmin')) requireAdmin(); ?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Admin Eksekutif Nusaflight - Manajemen Penerbangan</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(24px);
        }
    </style>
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
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
@include('components.admin-sidebar')
<main class="flex-1 flex flex-col min-w-0">
<!-- TopAppBar Component -->
<header class="flex justify-between items-center w-full px-8 h-20 bg-[#faf8ff] dark:bg-slate-950 shadow-[0px_24px_48px_rgba(0,35,111,0.06)] z-10 sticky top-0">
<div class="flex items-center gap-8">
<span class="text-xl font-bold tracking-tighter text-[#1E3A8A] dark:text-blue-200">Nusaflight Executive</span>
<div class="hidden md:flex items-center bg-surface-container-low px-4 py-2 rounded-xl">
<span class="material-symbols-outlined text-outline text-xl" data-icon="search">search</span>
<input class="bg-transparent border-none focus:ring-0 text-sm font-medium w-64" placeholder="Cari logistik..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-2">
<button class="p-2 text-slate-500 hover:bg-blue-50/50 dark:hover:bg-blue-900/20 rounded-lg transition-all duration-300 active:scale-90">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="p-2 text-slate-500 hover:bg-blue-50/50 dark:hover:bg-blue-900/20 rounded-lg transition-all duration-300 active:scale-90">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
</button>
<button class="p-2 text-slate-500 hover:bg-blue-50/50 dark:hover:bg-blue-900/20 rounded-lg transition-all duration-300 active:scale-90">
<span class="material-symbols-outlined" data-icon="help">help</span>
</button>
</div>
<div class="h-10 w-[1px] bg-outline-variant opacity-20"></div>
<div class="flex items-center gap-3 group cursor-pointer">
<div class="text-right">
<p class="text-sm font-bold text-primary">Admin Terminal</p>
<p class="text-[10px] text-slate-400">Shift Pagi</p>
</div>
<img class="w-10 h-10 rounded-xl object-cover ring-2 ring-primary/10 group-hover:ring-primary/30 transition-all" data-alt="Executive Admin Portrait professional headshot of a senior logistics manager in a modern office setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDXfcIUzl_e97H_Fz6d9uANv2Bdr6mhPNtYwkQDAOxY0dQAvm1wc7opBgbVTOxeVpliAVN5019Eqcq37DtoE4apbqf1Rauuux7smHOGg5t1cnWCH1beXLwi7bFMXMTXBrXVk2ddJxqnILZvq6X-mZDegJWvJqV2iXq3Rti67lwHzwIFWEunHZ-Uh4DywGLcXp_-9KI5vtHBZT-RZeTi6gD5bi1DxskdxG_s0GkRtJshlNJzsXZmdpZEDLmmUuY3TL-Sp7F1xEGkYg"/>
</div>
</div>
</header>
<!-- Content Area -->
<section class="p-8 space-y-8 animate-in fade-in duration-700">
<!-- Header Section -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
<div>
<h2 class="text-3xl font-extrabold tracking-tight text-primary">Manajemen Logistik Penerbangan</h2>
<p class="text-on-surface-variant mt-1 font-medium">Kontrol dan penjadwalan armada eksekutif secara waktu nyata.</p>
</div>
<button class="flex items-center gap-2 px-6 py-3.5 bg-gradient-to-r from-primary to-primary-container text-white rounded-xl font-bold shadow-xl shadow-primary/10 hover:shadow-primary/20 transition-all active:scale-95">
<span class="material-symbols-outlined" data-icon="add" style="font-variation-settings: 'wght' 600;">add</span>
                    Tambah Penerbangan Baru
                </button>
</div>
<!-- Stats Bento Grid (Visual Interest) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-primary/5 transition-all">
<p class="text-label-md uppercase tracking-widest text-slate-400 text-[10px] font-bold mb-2">Penerbangan Aktif</p>
<div class="flex items-end gap-3">
<span class="text-3xl font-black text-primary">24</span>
<span class="text-xs text-green-600 font-bold mb-1.5">+3 dari sebelumnya</span>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-primary/5 transition-all">
<p class="text-label-md uppercase tracking-widest text-slate-400 text-[10px] font-bold mb-2">Performa Tepat Waktu</p>
<div class="flex items-end gap-3">
<span class="text-3xl font-black text-primary">98.2%</span>
<span class="text-xs text-slate-400 font-bold mb-1.5">Memimpin Industri</span>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-primary/5 transition-all">
<p class="text-label-md uppercase tracking-widest text-slate-400 text-[10px] font-bold mb-2">Izin Tertunda</p>
<div class="flex items-end gap-3">
<span class="text-3xl font-black text-tertiary">05</span>
<span class="text-xs text-tertiary font-bold mb-1.5">Prioritas Mendesak</span>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-transparent hover:border-primary/5 transition-all">
<p class="text-label-md uppercase tracking-widest text-slate-400 text-[10px] font-bold mb-2">Pemanfaatan Bahan Bakar</p>
<div class="flex items-end gap-3">
<span class="text-3xl font-black text-primary">84%</span>
<span class="text-xs text-slate-400 font-bold mb-1.5">Teroptimasi</span>
</div>
</div>
</div>
<!-- Filters Area -->
<div class="bg-surface-container-low rounded-2xl p-6 flex flex-wrap items-center gap-6">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary" data-icon="filter_list">filter_list</span>
<span class="text-sm font-extrabold text-primary uppercase tracking-wider">Filter</span>
</div>
<div class="flex-1 flex flex-wrap gap-4">
<div class="relative min-w-[180px]">
<span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 text-sm" data-icon="calendar_month">calendar_month</span>
<select class="w-full pl-10 pr-4 py-2.5 bg-surface-container-lowest border-none rounded-xl text-sm font-bold text-on-surface focus:ring-2 focus:ring-primary/20 appearance-none">
<option>Hari Ini, 24 Okt</option>
<option>Besok, 25 Okt</option>
<option>Minggu Mendatang</option>
</select>
</div>
<div class="relative min-w-[220px]">
<span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 text-sm" data-icon="map">map</span>
<select class="w-full pl-10 pr-4 py-2.5 bg-surface-container-lowest border-none rounded-xl text-sm font-bold text-on-surface focus:ring-2 focus:ring-primary/20 appearance-none">
<option>Semua Rute (Global)</option>
<option>JKT - SIN (Hub)</option>
<option>DXB - LHR (Eksekutif)</option>
</select>
</div>
<div class="relative min-w-[200px]">
<span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 text-sm" data-icon="flight">flight</span>
<select class="w-full pl-10 pr-4 py-2.5 bg-surface-container-lowest border-none rounded-xl text-sm font-bold text-on-surface focus:ring-2 focus:ring-primary/20 appearance-none">
<option>Semua Jenis Pesawat</option>
<option>Gulfstream G650</option>
<option>Bombardier Global 7500</option>
<option>Cessna Citation</option>
</select>
</div>
</div>
<button class="px-5 py-2.5 text-sm font-bold text-primary hover:bg-white rounded-xl transition-colors">
                    Atur Ulang Semua
                </button>
</div>
<!-- Main Data Table Container -->
<div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-[0px_24px_48px_rgba(0,35,111,0.06)] border border-surface-container-high">
<table class="w-full border-collapse">
<thead>
<tr class="bg-surface-container-low text-left border-none">
<th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">ID PENERBANGAN</th>
<th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">JENIS PESAWAT</th>
<th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">RUTE</th>
<th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">TERJADWAL</th>
<th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">AKTUAL</th>
<th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">STATUS</th>
<th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.15em] text-slate-400 text-right">AKSI</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
<!-- Flight Row 1 -->
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<span class="font-black text-primary tracking-tighter">NF-882</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-on-surface">Gulfstream G650ER</span>
<span class="text-[10px] text-slate-400 font-medium">REG: PK-EXE</span>
</div>
</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<span class="font-bold text-sm">JKT</span>
<span class="material-symbols-outlined text-primary text-xs" data-icon="trending_flat">trending_flat</span>
<span class="font-bold text-sm">SIN</span>
</div>
</td>
<td class="px-6 py-5 text-sm font-medium">08:30 Pagi</td>
<td class="px-6 py-5 text-sm font-medium">08:32 Pagi</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-green-50 text-green-700 text-[10px] font-black uppercase rounded-full tracking-wider">Di Udara</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:text-primary transition-colors" title="Edit Schedule">
<span class="material-symbols-outlined" data-icon="edit_calendar">edit_calendar</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="Manage Crew">
<span class="material-symbols-outlined" data-icon="badge">badge</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="View Details">
<span class="material-symbols-outlined" data-icon="info">info</span>
</button>
</div>
</td>
</tr>
<!-- Flight Row 2 -->
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<span class="font-black text-primary tracking-tighter">NF-401</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-on-surface">Bombardier 7500</span>
<span class="text-[10px] text-slate-400 font-medium">REG: PK-SKY</span>
</div>
</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<span class="font-bold text-sm">DXB</span>
<span class="material-symbols-outlined text-primary text-xs" data-icon="trending_flat">trending_flat</span>
<span class="font-bold text-sm">LHR</span>
</div>
</td>
<td class="px-6 py-5 text-sm font-medium">11:15 Pagi</td>
<td class="px-6 py-5 text-sm font-medium text-slate-300">--:--</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-blue-50 text-blue-700 text-[10px] font-black uppercase rounded-full tracking-wider">Terjadwal</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:text-primary transition-colors" title="Edit Schedule">
<span class="material-symbols-outlined" data-icon="edit_calendar">edit_calendar</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="Manage Crew">
<span class="material-symbols-outlined" data-icon="badge">badge</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="View Details">
<span class="material-symbols-outlined" data-icon="info">info</span>
</button>
</div>
</td>
</tr>
<!-- Flight Row 3 -->
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<span class="font-black text-primary tracking-tighter">NF-112</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-on-surface">Cessna Citation</span>
<span class="text-[10px] text-slate-400 font-medium">REG: PK-LTX</span>
</div>
</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<span class="font-bold text-sm">HKG</span>
<span class="material-symbols-outlined text-primary text-xs" data-icon="trending_flat">trending_flat</span>
<span class="font-bold text-sm">SYD</span>
</div>
</td>
<td class="px-6 py-5 text-sm font-medium">02:45 Sore</td>
<td class="px-6 py-5 text-sm font-medium text-slate-300">--:--</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-amber-50 text-amber-700 text-[10px] font-black uppercase rounded-full tracking-wider">Terlambat</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:text-primary transition-colors" title="Edit Schedule">
<span class="material-symbols-outlined" data-icon="edit_calendar">edit_calendar</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="Manage Crew">
<span class="material-symbols-outlined" data-icon="badge">badge</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="View Details">
<span class="material-symbols-outlined" data-icon="info">info</span>
</button>
</div>
</td>
</tr>
<!-- Flight Row 4 -->
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<span class="font-black text-primary tracking-tighter">NF-990</span>
</td>
<td class="px-6 py-5">
<div class="flex flex-col">
<span class="text-sm font-bold text-on-surface">Gulfstream G650ER</span>
<span class="text-[10px] text-slate-400 font-medium">REG: PK-VIP</span>
</div>
</td>
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<span class="font-bold text-sm">SIN</span>
<span class="material-symbols-outlined text-primary text-xs" data-icon="trending_flat">trending_flat</span>
<span class="font-bold text-sm">HND</span>
</div>
</td>
<td class="px-6 py-5 text-sm font-medium">06:00 Sore</td>
<td class="px-6 py-5 text-sm font-medium text-slate-300">--:--</td>
<td class="px-6 py-5">
<span class="px-3 py-1 bg-blue-50 text-blue-700 text-[10px] font-black uppercase rounded-full tracking-wider">Terjadwal</span>
</td>
<td class="px-6 py-5 text-right">
<div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 hover:text-primary transition-colors" title="Edit Schedule">
<span class="material-symbols-outlined" data-icon="edit_calendar">edit_calendar</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="Manage Crew">
<span class="material-symbols-outlined" data-icon="badge">badge</span>
</button>
<button class="p-2 hover:text-primary transition-colors" title="View Details">
<span class="material-symbols-outlined" data-icon="info">info</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
<!-- Table Footer/Pagination -->
<div class="px-6 py-5 bg-surface-container-low/50 flex justify-between items-center">
<p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Menampilkan 1-4 dari 24 Penerbangan Eksekutif</p>
<div class="flex gap-2">
<button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-white text-primary transition-colors border border-transparent hover:border-primary/5">
<span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-10 h-10 flex items-center justify-center rounded-xl bg-primary text-white font-bold text-xs shadow-md shadow-primary/20">1</button>
<button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-white text-primary font-bold text-xs">2</button>
<button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-white text-primary font-bold text-xs">3</button>
<button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-white text-primary transition-colors border border-transparent hover:border-primary/5">
<span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Contextual Card / Timeline Hint (Editorial Pattern) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<div class="md:col-span-2 bg-gradient-to-br from-primary-container to-primary p-8 rounded-3xl text-white relative overflow-hidden group">
<div class="relative z-10 flex flex-col h-full justify-between">
<div>
<h3 class="text-2xl font-bold tracking-tight mb-2">Mesin Optimasi Armada</h3>
<p class="text-on-primary-container max-w-md font-medium text-sm leading-relaxed">
                                AI perutean prediktif baru kami telah merekomendasikan pengurangan pembakaran bahan bakar sebesar 12% untuk koridor Singapura - Tokyo hari ini.
                            </p>
</div>
<button class="mt-8 self-start px-6 py-3 bg-white text-primary rounded-xl font-black text-xs uppercase tracking-widest active:scale-95 transition-all">
                            Tinjau Analisis AI
                        </button>
</div>
<!-- Decorative Background Element -->
<div class="absolute right-[-10%] top-[-10%] w-64 h-64 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-all duration-700"></div>
<span class="absolute right-8 bottom-8 material-symbols-outlined text-white/10 text-[120px]" data-icon="auto_awesome">auto_awesome</span>
</div>
<div class="bg-surface-container-low p-8 rounded-3xl flex flex-col items-center text-center">
<div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-6 shadow-sm">
<span class="material-symbols-outlined text-primary text-3xl" data-icon="support_agent">support_agent</span>
</div>
<h4 class="text-lg font-extrabold text-primary mb-2">Dukungan Eksekutif</h4>
<p class="text-sm text-slate-500 font-medium mb-6">Butuh bantuan dengan perutean ulang yang kompleks atau ketersediaan kru?</p>
<button class="w-full py-3.5 border-2 border-primary/10 rounded-xl font-bold text-primary hover:bg-primary hover:text-white transition-all text-xs uppercase tracking-widest">
                        Buka Saluran Dukungan
                    </button>
</div>
</div>
</section>
</main>
</body></html>