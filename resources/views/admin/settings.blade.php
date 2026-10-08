<?php if (function_exists('requireAdmin')) requireAdmin(); ?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Pengaturan Sistem | Nusaflight Eksekutif</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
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
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
@include('components.admin-sidebar')
<div class="flex-1 flex flex-col min-h-screen min-w-0">
<!-- TopNavBar Anchor -->
<header class="w-full h-16 sticky top-0 z-40 bg-[#faf8ff] flex justify-between items-center px-8 border-b border-opacity-20 border-[#c5c5d3]">
<div class="flex items-center gap-4">
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 text-sm" data-icon="search">search</span>
<input class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-xl text-sm focus:ring-2 focus:ring-primary w-64 placeholder:text-slate-400" placeholder="Cari konfigurasi sistem..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<button class="text-slate-500 hover:bg-[#f4f3fa] p-2 rounded-lg transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="text-slate-500 hover:bg-[#f4f3fa] p-2 rounded-lg transition-colors flex items-center gap-2">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
<span class="text-sm font-medium">Dukungan</span>
</button>
<div class="flex items-center gap-3 pl-4 border-l border-outline-variant/30">
<div class="text-right">
<p class="text-xs font-bold text-primary">Admin Eksekutif</p>
<p class="text-[10px] text-slate-500 uppercase tracking-wider">Akses Level 5</p>
</div>
<img alt="Executive Admin Profile" class="w-8 h-8 rounded-full object-cover" data-alt="professional portrait of a middle-aged male executive in a navy suit, clean corporate background, high-end photography style" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0-IAOkKLw-eHpI5alq0SwZkeaLYoGB0NmMFmFX3W-FrzI-_jRo3rPLQxm0RhLW3L0r2hWgBAdeaTfTG2qCaQXtS8mtLofMf_2LA76UiJ8WUrYCr61MzL1QBY74HTcGsZ_A2A3a1cl0pklDTJBZqoG-8SOHoUniX-OpaYYPpcA1zBR0X-cnbkaWCwp1loV4XPDGfIVh28zuXRWVwlCUhe4o2lyLtH-RdbQ0wzPwJyaXctNA6fuBqFGUu1JoLJrF3lZRUPIZfNOMg"/>
</div>
</div>
</header>
<main class="ml-72 p-10 min-h-screen bg-surface">
<!-- Editorial Header -->
<div class="mb-12">
<span class="text-tertiary font-bold tracking-widest text-[10px] uppercase block mb-2">Pusat Konfigurasi</span>
<h1 class="text-4xl font-extrabold text-primary tracking-tight mb-4">Pengaturan Sistem</h1>
<p class="text-on-surface-variant max-w-2xl leading-relaxed">Sesuaikan parameter platform global, kelola tingkat akses eksekutif, dan pantau integrasi sistem melalui protokol Horizon.</p>
</div>
<!-- Bento Grid Layout -->
<div class="grid grid-cols-12 gap-8">
<!-- General Settings Section -->
<section class="col-span-12 lg:col-span-8 bg-surface-container-low rounded-xl p-8 space-y-8">
<div class="flex items-center justify-between border-b border-outline-variant/10 pb-4">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary" data-icon="branding_watermark">branding_watermark</span>
<h3 class="text-lg font-bold text-primary">Konfigurasi Umum &amp; Merek</h3>
</div>
<button class="text-xs font-bold text-tertiary bg-tertiary-fixed py-1.5 px-4 rounded-md hover:brightness-95 transition-all">Simpan Cepat</button>
</div>
<div class="grid grid-cols-2 gap-8">
<div class="space-y-2">
<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block px-1">Nama Identitas Merek</label>
<div class="relative group">
<div class="absolute left-0 top-0 w-0.5 h-full bg-tertiary opacity-0 group-focus-within:opacity-100 transition-all"></div>
<input class="w-full bg-surface-container-high border-none rounded-t-xl px-4 py-3 text-sm focus:ring-0 focus:outline-none" type="text" value="Nusaflight Executive"/>
</div>
</div>
<div class="space-y-2">
<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block px-1">Zona Waktu Global</label>
<select class="w-full bg-surface-container-high border-none rounded-t-xl px-4 py-3 text-sm focus:ring-0 focus:outline-none appearance-none">
<option>GMT +07:00 (Jakarta)</option>
<option>GMT +00:00 (London)</option>
<option>GMT -05:00 (New York)</option>
</select>
</div>
<div class="space-y-2">
<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block px-1">Mata Uang Dasar</label>
<input class="w-full bg-surface-container-high border-none rounded-t-xl px-4 py-3 text-sm focus:ring-0 focus:outline-none" type="text" value="USD ($)"/>
</div>
<div class="space-y-2">
<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block px-1">Bahasa Admin</label>
<input class="w-full bg-surface-container-high border-none rounded-t-xl px-4 py-3 text-sm focus:ring-0 focus:outline-none" type="text" value="Bahasa Indonesia"/>
</div>
</div>
<div class="pt-4 flex items-center gap-4 bg-surface-container-lowest/50 p-6 rounded-xl border border-white/40">
<div class="w-16 h-16 bg-primary-container rounded-md flex items-center justify-center text-on-primary-container">
<span class="material-symbols-outlined text-3xl" data-icon="logo_dev">logo_dev</span>
</div>
<div>
<h4 class="text-sm font-bold text-primary">Aset Logo Eksekutif</h4>
<p class="text-xs text-on-surface-variant mb-3">Perbarui SVG atau PNG yang digunakan di seluruh titik sentuh digital.</p>
<div class="flex gap-2">
<button class="text-[10px] font-bold bg-white text-primary border border-outline-variant/30 py-1.5 px-3 rounded shadow-sm">Ganti File</button>
<button class="text-[10px] font-bold text-slate-500 py-1.5 px-3">Lihat Panduan</button>
</div>
</div>
</div>
</section>
<!-- Roles & Permissions Preview (Small Card) -->
<section class="col-span-12 lg:col-span-4 flex flex-col gap-8">
<div class="bg-primary text-white p-8 rounded-xl relative overflow-hidden">
<div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full blur-3xl"></div>
<span class="material-symbols-outlined text-4xl mb-4" data-icon="shield_person">shield_person</span>
<h3 class="text-xl font-bold mb-2">Keamanan &amp; Peran</h3>
<p class="text-blue-100 text-sm mb-6 leading-relaxed">Kelola kontrol akses untuk 24 pengguna administratif aktif di 4 departemen.</p>
<button class="w-full bg-white text-primary font-bold text-sm py-3 rounded-md hover:bg-secondary-container transition-colors">Kelola Izin</button>
</div>
<div class="bg-surface-container-low rounded-xl p-6 border border-white/50">
<h4 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Tingkat Izin Aktif</h4>
<ul class="space-y-4">
<li class="flex items-center justify-between p-3 bg-surface rounded-lg">
<div class="flex items-center gap-3">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
<span class="text-sm font-medium">Admin Eksekutif Penuh</span>
</div>
<span class="text-xs font-bold text-primary">8 Pengguna</span>
</li>
<li class="flex items-center justify-between p-3 bg-surface rounded-lg">
<div class="flex items-center gap-3">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="text-sm font-medium">Operator Logistik</span>
</div>
<span class="text-xs font-bold text-primary">12 Pengguna</span>
</li>
<li class="flex items-center justify-between p-3 bg-surface rounded-lg">
<div class="flex items-center gap-3">
<span class="w-2 h-2 rounded-full bg-outline-variant"></span>
<span class="text-sm font-medium">Auditor Keuangan</span>
</div>
<span class="text-xs font-bold text-primary">4 Pengguna</span>
</li>
</ul>
</div>
</section>
<!-- Notifications & API Grid -->
<section class="col-span-12 lg:col-span-5 bg-surface-container-low rounded-xl p-8">
<div class="flex items-center gap-3 mb-8">
<span class="material-symbols-outlined text-primary" data-icon="hub">hub</span>
<h3 class="text-lg font-bold text-primary">Integrasi &amp; API</h3>
</div>
<div class="space-y-6">
<div class="flex items-center justify-between p-4 bg-white rounded-xl shadow-sm">
<div class="flex items-center gap-4">
<div class="w-10 h-10 bg-slate-100 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-600" data-icon="cloud_done">cloud_done</span>
</div>
<div>
<h5 class="text-sm font-bold">Pembayaran Stripe</h5>
<p class="text-[10px] text-slate-500">API Produksi v3.1</p>
</div>
</div>
<div class="w-12 h-6 bg-tertiary/20 rounded-full relative flex items-center px-1">
<div class="w-4 h-4 bg-tertiary rounded-full ml-auto"></div>
</div>
</div>
<div class="flex items-center justify-between p-4 bg-white rounded-xl shadow-sm">
<div class="flex items-center gap-4">
<div class="w-10 h-10 bg-slate-100 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-600" data-icon="alternate_email">alternate_email</span>
</div>
<div>
<h5 class="text-sm font-bold">SendGrid Engine</h5>
<p class="text-[10px] text-slate-500">Koneksi Aktif SMTP</p>
</div>
</div>
<div class="w-12 h-6 bg-tertiary/20 rounded-full relative flex items-center px-1">
<div class="w-4 h-4 bg-tertiary rounded-full ml-auto"></div>
</div>
</div>
<div class="flex items-center justify-between p-4 bg-white rounded-xl shadow-sm">
<div class="flex items-center gap-4">
<div class="w-10 h-10 bg-slate-100 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-600" data-icon="radar">radar</span>
</div>
<div>
<h5 class="text-sm font-bold">Umpan FlightAware</h5>
<p class="text-[10px] text-slate-500">Telemetri Waktu Nyata</p>
</div>
</div>
<div class="w-12 h-6 bg-slate-200 rounded-full relative flex items-center px-1">
<div class="w-4 h-4 bg-white rounded-full"></div>
</div>
</div>
<button class="w-full border-2 border-dashed border-outline-variant/40 py-4 text-xs font-bold text-slate-500 hover:border-primary/40 hover:text-primary transition-all">
                        + Tambah Hook Integrasi Kustom
                    </button>
</div>
</section>
<!-- System Logs (Detailed View) -->
<section class="col-span-12 lg:col-span-7 bg-surface-container-low rounded-xl p-8 overflow-hidden">
<div class="flex items-center justify-between mb-8">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary" data-icon="terminal">terminal</span>
<h3 class="text-lg font-bold text-primary">Log Audit Sistem</h3>
</div>
<button class="text-[10px] font-bold text-primary flex items-center gap-2">
<span>Unduh Riwayat Lengkap</span>
<span class="material-symbols-outlined text-sm" data-icon="download">download</span>
</button>
</div>
<div class="space-y-px bg-outline-variant/10">
<div class="grid grid-cols-12 gap-4 py-4 px-4 bg-surface-container-lowest/70 backdrop-blur-sm">
<div class="col-span-2 text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Stempel Waktu</div>
<div class="col-span-2 text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Acara</div>
<div class="col-span-5 text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Detail Log</div>
<div class="col-span-3 text-[10px] font-bold text-slate-400 uppercase tracking-tighter text-right">Dilakukan Oleh</div>
</div>
<div class="grid grid-cols-12 gap-4 py-4 px-4 bg-surface hover:bg-white transition-colors">
<div class="col-span-2 text-xs font-medium text-slate-600">14:22:10 UTC</div>
<div class="col-span-2">
<span class="px-2 py-0.5 rounded-sm bg-blue-100 text-primary text-[10px] font-bold">API_CALL</span>
</div>
<div class="col-span-5 text-xs text-on-surface truncate">Pembaruan token Stripe resmi berhasil.</div>
<div class="col-span-3 text-xs font-bold text-primary text-right italic">Sistem-Cron</div>
</div>
<div class="grid grid-cols-12 gap-4 py-4 px-4 bg-surface hover:bg-white transition-colors">
<div class="col-span-2 text-xs font-medium text-slate-600">14:18:05 UTC</div>
<div class="col-span-2">
<span class="px-2 py-0.5 rounded-sm bg-amber-100 text-amber-800 text-[10px] font-bold">AUTH_FAIL</span>
</div>
<div class="col-span-5 text-xs text-on-surface truncate">Upaya login gagal dari IP: 192.168.1.44</div>
<div class="col-span-3 text-xs font-bold text-primary text-right italic">External_Req</div>
</div>
<div class="grid grid-cols-12 gap-4 py-4 px-4 bg-surface hover:bg-white transition-colors">
<div class="col-span-2 text-xs font-medium text-slate-600">13:55:50 UTC</div>
<div class="col-span-2">
<span class="px-2 py-0.5 rounded-sm bg-purple-100 text-tertiary text-[10px] font-bold">CFG_CHG</span>
</div>
<div class="col-span-5 text-xs text-on-surface truncate">Pengaturan regional: Mengubah mata uang dasar ke USD.</div>
<div class="col-span-3 text-xs font-bold text-primary text-right">Adrian_Admin</div>
</div>
<div class="grid grid-cols-12 gap-4 py-4 px-4 bg-surface hover:bg-white transition-colors">
<div class="col-span-2 text-xs font-medium text-slate-600">12:30:12 UTC</div>
<div class="col-span-2">
<span class="px-2 py-0.5 rounded-sm bg-blue-100 text-primary text-[10px] font-bold">PERM_UPD</span>
</div>
<div class="col-span-5 text-xs text-on-surface truncate">Kemampuan peran "Operator Logistik" diubah.</div>
<div class="col-span-3 text-xs font-bold text-primary text-right">Root_Admin</div>
</div>
</div>
<div class="mt-6 flex justify-center">
<button class="text-xs font-bold text-slate-500 hover:text-primary py-2 px-6 rounded-full border border-outline-variant/30 transition-all">Lihat 240 Log Lainnya</button>
</div>
</section>
</div>
<!-- Notification Toggles - Floating Glass Section -->
<div class="mt-12 bg-white/80 backdrop-blur-xl p-8 rounded-2xl shadow-xl shadow-primary/5 flex flex-wrap items-center justify-between gap-8 border border-white">
<div class="flex-1 min-w-[300px]">
<h3 class="text-lg font-bold text-primary mb-1">Notifikasi Sistem Global</h3>
<p class="text-sm text-on-surface-variant leading-relaxed">Siarkan pembaruan kritis ke semua staf administratif secara instan melalui protokol pesan internal.</p>
</div>
<div class="flex gap-4 items-center">
<div class="flex flex-col items-end">
<span class="text-xs font-bold text-slate-400 mb-2">STATUS SISTEM</span>
<span class="px-4 py-1.5 bg-emerald-100 text-emerald-800 text-[10px] font-extrabold rounded-full">SEMUA SISTEM NOMINAL</span>
</div>
<div class="h-12 w-px bg-outline-variant/30"></div>
<button class="bg-gradient-to-r from-primary to-primary-container text-white font-bold py-3 px-8 rounded-md hover:shadow-lg hover:shadow-primary/20 transition-all text-sm">
                    Konfigurasi Peringatan
                </button>
</div>
</div>
</main>
</body></html>