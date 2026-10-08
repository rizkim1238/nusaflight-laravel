<?php if (function_exists('requireAdmin')) requireAdmin(); ?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Laporan Keuangan | Nusaflight Eksekutif</title>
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
                        "inverse-on-surface": "#f1f0f7",
                        "tertiary-container": "#5800ae",
                        "secondary-container": "#d0d8ff",
                        "surface": "#faf8ff",
                        "surface-container-highest": "#e3e1e9",
                        "surface-bright": "#faf8ff",
                        "outline": "#757682",
                        "on-tertiary-fixed-variant": "#600cb9",
                        "primary-fixed-dim": "#b6c4ff",
                        "on-tertiary-fixed": "#280056",
                        "surface-container-high": "#e9e7ef",
                        "surface-container-low": "#f4f3fa",
                        "on-secondary-container": "#555e7f",
                        "background": "#faf8ff",
                        "on-primary-fixed-variant": "#264191",
                        "surface-variant": "#e3e1e9",
                        "secondary": "#555d7e",
                        "on-surface-variant": "#444651",
                        "secondary-fixed": "#dce1ff",
                        "primary-fixed": "#dce1ff",
                        "on-error-container": "#93000a",
                        "on-primary-fixed": "#00164e",
                        "on-secondary-fixed-variant": "#3d4565",
                        "tertiary": "#3c0079",
                        "error-container": "#ffdad6",
                        "primary": "#00236f",
                        "tertiary-fixed-dim": "#d7baff",
                        "surface-tint": "#4059aa",
                        "surface-container-lowest": "#ffffff",
                        "primary-container": "#1e3a8a",
                        "secondary-fixed-dim": "#bdc5eb",
                        "inverse-surface": "#2f3036",
                        "on-error": "#ffffff",
                        "on-surface": "#1a1b21",
                        "error": "#ba1a1a",
                        "on-primary": "#ffffff",
                        "surface-dim": "#dad9e1",
                        "inverse-primary": "#b6c4ff",
                        "on-secondary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed": "#eddcff",
                        "on-background": "#1a1b21",
                        "outline-variant": "#c5c5d3",
                        "on-tertiary-container": "#c298ff",
                        "on-secondary-fixed": "#111a37",
                        "on-primary-container": "#90a8ff",
                        "surface-container": "#eeedf4"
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .executive-gradient {
            background: linear-gradient(135deg, #00236f 0%, #1e3a8a 100%);
        }
    </style>
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
@include('components.admin-sidebar')
<main class="flex-1 flex flex-col min-h-screen min-w-0">
<!-- TopNavBar Anchor -->
<header class="w-full h-16 sticky top-0 z-50 bg-[#faf8ff] dark:bg-slate-950 flex justify-between items-center px-8 border-b border-opacity-20 border-[#c5c5d3]">
<div class="flex items-center gap-4">
<div class="relative group">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-slate-400 text-sm" data-icon="search">search</span>
</span>
<input class="bg-surface-container-low border-none rounded-xl pl-10 pr-4 py-2 text-sm w-64 focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Cari akun, transaksi..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<button class="flex items-center gap-2 text-slate-500 hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
<span class="text-sm font-medium">Dukungan</span>
</button>
<button class="relative text-slate-500 hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute -top-1 -right-1 w-2 h-2 bg-error rounded-full"></span>
</button>
<div class="flex items-center gap-3 pl-4 border-l border-outline-variant/20">
<div class="text-right">
<p class="text-xs font-bold text-primary leading-none">Jameson Sterling</p>
<p class="text-[10px] text-slate-500 font-medium">Direktur Keuangan</p>
</div>
<img alt="Executive Admin Profile" class="w-9 h-9 rounded-full object-cover ring-2 ring-primary/10" data-alt="close up professional headshot of a mature executive male with short gray hair and sharp suit in high key studio lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOos6fH0JVmcJ0pkIhTNueBe_IhjdxYTsIOyno9biUoZHY-J_z5arxmuZMEmig9CWIBuTnwRJ7maBhlShySJHblA6aiZZ0OdUIuwJZ_T0DKZlG9sD_hJ9AeNDkwZjmbJIPRpmDWQogADZk1BxaV0zbv-pD9VpggWSK4BHtOrGmbsZV3QlEPI6x1bQkxKBoB_WPJBuX_EPMsRV1MD6L3AaK21It4Q3qXY1wWnecxBlHp_v1itKAqwz8gkQWoJbWbaGdJvSeM4jvtw"/>
</div>
</div>
</header>
<!-- Dashboard Content -->
<div class="p-10 space-y-10">
<!-- Page Header -->
<div class="flex justify-between items-end">
<div>
<h2 class="text-4xl font-extrabold text-primary tracking-tighter">Penatalayanan Keuangan</h2>
<p class="text-on-surface-variant font-medium mt-1">Ikhtisar Strategis &amp; Alokasi Sumber Daya Q3 FY24</p>
</div>
<div class="flex gap-3">
<button class="px-5 py-2.5 bg-surface-container-low text-primary font-bold text-sm rounded-md hover:bg-surface-container-high transition-all flex items-center gap-2">
<span class="material-symbols-outlined text-lg" data-icon="download">download</span>
                        Ekspor Laporan
                    </button>
<button class="px-5 py-2.5 executive-gradient text-white font-bold text-sm rounded-md shadow-lg shadow-primary/20 flex items-center gap-2 active:scale-95 transition-all">
<span class="material-symbols-outlined text-lg" data-icon="add">add</span>
                        Entri Baru
                    </button>
</div>
</div>
<!-- Financial Summary Cards (Editorial Bento) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="p-8 bg-surface-container-lowest rounded-xl shadow-[0px_24px_48px_rgba(0,35,111,0.04)] group hover:translate-y-[-4px] transition-all duration-300">
<div class="flex justify-between items-start mb-6">
<div class="p-3 bg-primary/5 rounded-lg text-primary">
<span class="material-symbols-outlined" data-icon="account_balance_wallet">account_balance_wallet</span>
</div>
<span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded">+12.4%</span>
</div>
<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Total Pendapatan</p>
<h3 class="text-3xl font-extrabold text-primary tracking-tight">$4,852,900</h3>
</div>
<div class="p-8 bg-surface-container-lowest rounded-xl shadow-[0px_24px_48px_rgba(0,35,111,0.04)] group hover:translate-y-[-4px] transition-all duration-300">
<div class="flex justify-between items-start mb-6">
<div class="p-3 bg-tertiary/5 rounded-lg text-tertiary">
<span class="material-symbols-outlined" data-icon="trending_down">trending_down</span>
</div>
<span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded">Stabil</span>
</div>
<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Beban Operasional</p>
<h3 class="text-3xl font-extrabold text-primary tracking-tight">$1,204,550</h3>
</div>
<div class="p-8 bg-surface-container-lowest rounded-xl shadow-[0px_24px_48px_rgba(0,35,111,0.04)] group hover:translate-y-[-4px] transition-all duration-300">
<div class="flex justify-between items-start mb-6">
<div class="p-3 bg-primary-container/10 rounded-lg text-primary-container">
<span class="material-symbols-outlined" data-icon="insights">insights</span>
</div>
<span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded">+8.2%</span>
</div>
<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Laba Bersih</p>
<h3 class="text-3xl font-extrabold text-primary tracking-tight">$3,648,350</h3>
</div>
<div class="p-8 bg-surface-container-lowest rounded-xl shadow-[0px_24px_48px_rgba(0,35,111,0.04)] group hover:translate-y-[-4px] transition-all duration-300">
<div class="flex justify-between items-start mb-6">
<div class="p-3 bg-on-tertiary-container/10 rounded-lg text-tertiary">
<span class="material-symbols-outlined" data-icon="confirmation_number">confirmation_number</span>
</div>
<span class="text-xs font-bold text-primary bg-primary/5 px-2 py-1 rounded">Target Tercapai</span>
</div>
<p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Harga Tiket Rata-rata</p>
<h3 class="text-3xl font-extrabold text-primary tracking-tight">$12,400</h3>
</div>
</div>
<!-- Revenue vs Expenses Chart Area (Editorial Composition) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2 p-8 bg-surface-container-low rounded-xl relative overflow-hidden">
<div class="flex justify-between items-center mb-10 relative z-10">
<div>
<h4 class="text-xl font-bold text-primary">Velositas Pendapatan</h4>
<p class="text-xs text-on-surface-variant">Analisis performa perbandingan (Bulanan)</p>
</div>
<div class="flex gap-4">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-primary"></span>
<span class="text-xs font-bold text-slate-600">Pendapatan</span>
</div>
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-tertiary"></span>
<span class="text-xs font-bold text-slate-600">Beban</span>
</div>
</div>
</div>
<!-- SVG Chart Visualization -->
<div class="h-64 w-full relative">
<svg class="w-full h-full" preserveaspectratio="none" viewbox="0 0 800 200">
<defs>
<lineargradient id="revGrad" x1="0%" x2="0%" y1="0%" y2="100%">
<stop offset="0%" stop-color="#00236f" stop-opacity="0.1"></stop>
<stop offset="100%" stop-color="#00236f" stop-opacity="0"></stop>
</lineargradient>
</defs>
<!-- Grid Lines -->
<line stroke="#c5c5d3" stroke-dasharray="4" stroke-width="0.5" x1="0" x2="800" y1="50" y2="50"></line>
<line stroke="#c5c5d3" stroke-dasharray="4" stroke-width="0.5" x1="0" x2="800" y1="100" y2="100"></line>
<line stroke="#c5c5d3" stroke-dasharray="4" stroke-width="0.5" x1="0" x2="800" y1="150" y2="150"></line>
<!-- Area/Line Chart Revenue -->
<path d="M0,150 Q100,120 200,80 T400,100 T600,40 T800,60 L800,200 L0,200 Z" fill="url(#revGrad)"></path>
<path d="M0,150 Q100,120 200,80 T400,100 T600,40 T800,60" fill="none" stroke="#00236f" stroke-width="3"></path>
<!-- Line Chart Expenses -->
<path d="M0,180 Q100,170 200,150 T400,160 T600,140 T800,155" fill="none" stroke="#3c0079" stroke-dasharray="6" stroke-width="2"></path>
</svg>
<div class="flex justify-between mt-4 text-[10px] font-bold text-slate-400 uppercase tracking-tighter">
<span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span><span>Jul</span><span>Agu</span>
</div>
</div>
</div>
<div class="p-8 bg-tertiary text-white rounded-xl relative flex flex-col justify-between overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-overlay" data-alt="luxurious private jet cabin interior with cream leather seats and warm ambient lighting through windows at sunset" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAKNeaAGDnUk_4tcUJwgmMICzqJ57_IJExGYamUWSn6G5hB8lg6Odx3Gatym5O7qMOpwIHnuRBXce0Xgpr_RAOOSW-ziwxTpJfAERze_wV8GqE-5MZhCtWpSGLzs9zyAOoQWPeKOLiTlbHA3M5WpxDbsEdvB0mb5_rOsxI6HtjoZc5bzlCR4nNjSggfbPhYjGQ0bIhFe97q-eDJyft_xD0VJ6tzQo78LBq_rYkf6LTpaFi-o-1efWN-HhWkUims2u5t30jgz1PZrA"/>
<div class="relative z-10">
<span class="material-symbols-outlined text-4xl mb-4" data-icon="auto_graph">auto_graph</span>
<h4 class="text-2xl font-bold leading-tight mb-2">Peluang Pertumbuhan Terdeteksi</h4>
<p class="text-sm opacity-80 leading-relaxed">Analisis rute menunjukkan peningkatan margin 15% dengan mengoptimalkan frekuensi sewa Tokyo ke Jakarta di Kuartal 4.</p>
</div>
<div class="relative z-10 mt-8 pt-8 border-t border-white/20">
<p class="text-xs font-bold uppercase tracking-widest opacity-60 mb-1">Proyeksi ROI</p>
<p class="text-3xl font-black tracking-tighter">+$245,000</p>
</div>
</div>
</div>
<!-- Detailed Transactions Table -->
<section class="bg-surface-container-lowest rounded-xl shadow-[0px_24px_48px_rgba(0,35,111,0.04)] overflow-hidden">
<div class="p-8 flex justify-between items-center border-b border-surface-container">
<div>
<h4 class="text-xl font-bold text-primary">Buku Besar Transaksi</h4>
<p class="text-xs text-on-surface-variant font-medium">Pemantauan aktivitas keuangan waktu nyata</p>
</div>
<div class="flex gap-4">
<select class="bg-surface-container-low border-none rounded-xl text-xs font-bold text-slate-600 focus:ring-0">
<option>Semua Kategori</option>
<option>Pemeliharaan Armada</option>
<option>Katering Tamu</option>
<option>Bahan Bakar Jet</option>
</select>
<button class="p-2 bg-surface-container-low rounded-xl text-primary hover:bg-primary/10 transition-colors">
<span class="material-symbols-outlined" data-icon="filter_list">filter_list</span>
</button>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-8 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Tanggal</th>
<th class="px-8 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">ID Transaksi</th>
<th class="px-8 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kategori</th>
<th class="px-8 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
<th class="px-8 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Jumlah</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-8 py-6">
<p class="text-sm font-bold text-primary">24 Okt, 2023</p>
<p class="text-[10px] text-slate-400 font-medium">09:12 Pagi</p>
</td>
<td class="px-8 py-6 font-mono text-xs text-slate-600">NF-TXN-882190</td>
<td class="px-8 py-6">
<span class="flex items-center gap-2 text-sm font-medium text-on-surface">
<span class="w-2 h-2 rounded-full bg-primary"></span>
                                        Pengadaan Bahan Bakar Jet
                                    </span>
</td>
<td class="px-8 py-6">
<span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-bold rounded-full uppercase tracking-wider">Selesai</span>
</td>
<td class="px-8 py-6 text-right">
<p class="text-sm font-black text-primary">$45,200.00</p>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-8 py-6">
<p class="text-sm font-bold text-primary">23 Okt, 2023</p>
<p class="text-[10px] text-slate-400 font-medium">02:45 Sore</p>
</td>
<td class="px-8 py-6 font-mono text-xs text-slate-600">NF-TXN-882189</td>
<td class="px-8 py-6">
<span class="flex items-center gap-2 text-sm font-medium text-on-surface">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
                                        Katering Eksekutif
                                    </span>
</td>
<td class="px-8 py-6">
<span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-bold rounded-full uppercase tracking-wider">Selesai</span>
</td>
<td class="px-8 py-6 text-right">
<p class="text-sm font-black text-primary">$3,840.00</p>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-8 py-6">
<p class="text-sm font-bold text-primary">22 Okt, 2023</p>
<p class="text-[10px] text-slate-400 font-medium">11:00 Pagi</p>
</td>
<td class="px-8 py-6 font-mono text-xs text-slate-600">NF-TXN-882188</td>
<td class="px-8 py-6">
<span class="flex items-center gap-2 text-sm font-medium text-on-surface">
<span class="w-2 h-2 rounded-full bg-outline"></span>
                                        Kru Pemeliharaan
                                    </span>
</td>
<td class="px-8 py-6">
<span class="px-3 py-1 bg-amber-50 text-amber-600 text-[10px] font-bold rounded-full uppercase tracking-wider">Menunggu</span>
</td>
<td class="px-8 py-6 text-right">
<p class="text-sm font-black text-primary">$12,900.00</p>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-8 py-6">
<p class="text-sm font-bold text-primary">22 Okt, 2023</p>
<p class="text-[10px] text-slate-400 font-medium">08:20 Pagi</p>
</td>
<td class="px-8 py-6 font-mono text-xs text-slate-600">NF-TXN-882187</td>
<td class="px-8 py-6">
<span class="flex items-center gap-2 text-sm font-medium text-on-surface">
<span class="w-2 h-2 rounded-full bg-primary"></span>
                                        Biaya Pendaratan (SIN)
                                    </span>
</td>
<td class="px-8 py-6">
<span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-bold rounded-full uppercase tracking-wider">Selesai</span>
</td>
<td class="px-8 py-6 text-right">
<p class="text-sm font-black text-primary">$7,200.00</p>
</td>
</tr>
</tbody>
</table>
</div>
<div class="px-8 py-6 bg-surface-container-low flex justify-between items-center">
<p class="text-xs font-bold text-slate-500">Menampilkan 1-10 dari 124 transaksi</p>
<div class="flex gap-2">
<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-lowest text-primary border border-outline-variant/20"><span class="material-symbols-outlined text-sm">chevron_left</span></button>
<button class="w-8 h-8 flex items-center justify-center rounded bg-primary text-white text-xs font-bold">1</button>
<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-lowest text-primary border border-outline-variant/20 text-xs font-bold">2</button>
<button class="w-8 h-8 flex items-center justify-center rounded bg-surface-container-lowest text-primary border border-outline-variant/20"><span class="material-symbols-outlined text-sm">chevron_right</span></button>
</div>
</div>
</section>
</div>
</main>
</body></html>