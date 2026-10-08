<?php if (function_exists('requireAdmin')) requireAdmin(); ?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Admin Eksekutif Nusaflight | Manajemen Pengguna</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
                }
            }
        }
    </script>
<style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .executive-gradient { background: linear-gradient(135deg, #00236f 0%, #1e3a8a 100%); }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex">
@include('components.admin-sidebar')
<main class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">
<!-- TopAppBar (Authority: JSON) -->
<header class="flex justify-between items-center w-full px-8 h-20 bg-[#faf8ff] dark:bg-slate-950 shadow-[0px_24px_48px_rgba(0,35,111,0.06)] z-10 sticky top-0">
<div class="flex items-center gap-6">
<h2 class="text-xl font-bold tracking-tighter text-[#1E3A8A] dark:text-blue-200 font-['Plus_Jakarta_Sans']">Nusaflight Eksekutif</h2>
<div class="hidden md:flex items-center bg-[#f4f3fa] dark:bg-slate-900/50 px-4 py-2 rounded-full w-96">
<span class="material-symbols-outlined text-outline">search</span>
<input class="bg-transparent border-none focus:ring-0 text-sm w-full placeholder:text-outline/60" placeholder="Cari anggota atau ID penerbangan..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<div class="flex items-center gap-2">
<button class="p-2 text-slate-500 hover:bg-blue-50/50 transition-all rounded-full"><span class="material-symbols-outlined">notifications</span></button>
<button class="p-2 text-slate-500 hover:bg-blue-50/50 transition-all rounded-full"><span class="material-symbols-outlined">settings</span></button>
<button class="p-2 text-slate-500 hover:bg-blue-50/50 transition-all rounded-full"><span class="material-symbols-outlined">help</span></button>
</div>
<div class="h-10 w-10 rounded-full overflow-hidden border-2 border-primary-container/20">
<img class="h-full w-full object-cover" data-alt="Professional studio portrait of an executive administrator in a navy suit with clean lighting and neutral background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBV0d45j5OUAXHFb9XtEkoF3Hbn5BJErebvU9BpuolsgSscPdTkwnK4f9tkHA_nnELt8RX_Jj7US4AhGHlDXF-D6cxZfJXlw5n5BDzCLo3d9dSEtDc2n1g1HwDxQVLQg8lRhS0G-esjEEnBJNn0OJXku4JI7teywg5VmcnJOyd6sQ3r_rwn-VqWYAfUvajKqlXYN83GYxgZycjphCjjcDjMac-1uemKPhJH-MtipzTuJXF_YGUF5XiK6aweGEF9O0XUnlBGfBPvrA"/>
</div>
</div>
</header>
<!-- Content Area -->
<div class="flex-1 overflow-y-auto p-8 space-y-8">
<!-- Breadcrumbs & Title Section -->
<div class="flex justify-between items-end">
<div>
<span class="text-xs font-bold uppercase tracking-widest text-primary/60">Dasbor Administrator</span>
<h3 class="text-4xl font-extrabold tracking-tight text-primary mt-1">Anggota Klub Eksekutif</h3>
</div>
<div class="flex gap-3">
<button class="px-6 py-2.5 rounded-md text-sm font-bold border border-primary/20 text-primary hover:bg-primary-container/5 transition-all">Ekspor Direktori</button>
<button class="px-6 py-2.5 rounded-md text-sm font-bold executive-gradient text-white shadow-lg shadow-primary/20">Daftar Anggota Baru</button>
</div>
</div>
<!-- Tab Switching (Editorial Style) -->
<div class="flex gap-8 border-b border-outline-variant/10 pb-px">
<button class="pb-4 text-sm font-bold text-primary border-b-2 border-primary tracking-wide">Direktori Klub Eksekutif</button>
<button class="pb-4 text-sm font-medium text-outline hover:text-primary transition-all tracking-wide">Manajemen Karyawan</button>
<button class="pb-4 text-sm font-medium text-outline hover:text-primary transition-all tracking-wide">Analitik Tingkat</button>
</div>
<!-- Membership Overview Stats (Bento Style) -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-primary">
<p class="text-xs font-bold uppercase tracking-widest text-outline">Total Anggota Elit</p>
<h4 class="text-3xl font-extrabold text-primary mt-2">1.284</h4>
<div class="flex items-center gap-1 mt-2 text-green-600 text-xs font-bold">
<span class="material-symbols-outlined text-sm">trending_up</span> +12% bulan ini
                    </div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-[#3c0079]">
<p class="text-xs font-bold uppercase tracking-widest text-outline">Tingkat Platinum</p>
<h4 class="text-3xl font-extrabold text-[#3c0079] mt-2">142</h4>
<p class="text-[10px] text-outline/60 mt-2 uppercase font-bold">Dukungan Prioritas Aktif</p>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-[#1e3a8a]">
<p class="text-xs font-bold uppercase tracking-widest text-outline">Miles Aktif Diterbitkan</p>
<h4 class="text-3xl font-extrabold text-[#1e3a8a] mt-2">4.2M</h4>
<p class="text-[10px] text-outline/60 mt-2 uppercase font-bold">Total Liabilitas 1.2B</p>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-secondary">
<p class="text-xs font-bold uppercase tracking-widest text-outline">Persetujuan Tertunda</p>
<h4 class="text-3xl font-extrabold text-secondary mt-2">08</h4>
<p class="text-[10px] text-outline/60 mt-2 uppercase font-bold">Respon Rata-rata 4j 12m</p>
</div>
</div>
<!-- Members Table (Editorial Glassmorphism Table) -->
<div class="bg-surface-container-lowest rounded-2xl shadow-[0px_24px_48px_rgba(0,35,111,0.04)] overflow-hidden">
<div class="p-6 flex justify-between items-center border-b border-surface-container">
<div class="flex items-center gap-4">
<span class="text-sm font-bold text-primary">Daftar Anggota</span>
<div class="h-4 w-px bg-outline-variant/30"></div>
<span class="text-xs text-outline font-medium uppercase tracking-widest">Menampilkan 48 dari 1.284 entri</span>
</div>
<div class="flex items-center gap-2">
<button class="p-2 rounded-lg bg-surface-container-low text-primary hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-xl">filter_list</span>
</button>
<button class="p-2 rounded-lg bg-surface-container-low text-primary hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-xl">sort</span>
</button>
</div>
</div>
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-8 py-5 text-[10px] font-extrabold uppercase tracking-[0.1em] text-outline">Anggota Eksekutif</th>
<th class="px-8 py-5 text-[10px] font-extrabold uppercase tracking-[0.1em] text-outline">Tingkat Keanggotaan</th>
<th class="px-8 py-5 text-[10px] font-extrabold uppercase tracking-[0.1em] text-outline text-right">Total Miles</th>
<th class="px-8 py-5 text-[10px] font-extrabold uppercase tracking-[0.1em] text-outline">Penerbangan Terakhir</th>
<th class="px-8 py-5 text-[10px] font-extrabold uppercase tracking-[0.1em] text-outline text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
<!-- Row 1: Platinum -->
<tr class="hover:bg-surface-container-low/30 transition-all group">
<td class="px-8 py-5">
<div class="flex items-center gap-4">
<div class="h-10 w-10 rounded-full bg-primary-container/10 flex items-center justify-center font-bold text-primary text-xs">AM</div>
<div>
<p class="text-sm font-bold text-primary">Alexander Montgomery</p>
<p class="text-[10px] text-outline">alex.m@horizon-cap.com</p>
</div>
</div>
</td>
<td class="px-8 py-5">
<span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-[#3c0079] text-white">Platinum</span>
</td>
<td class="px-8 py-5 text-right">
<p class="text-sm font-bold text-primary">842,500</p>
<p class="text-[10px] text-green-600 font-bold uppercase tracking-widest">+12rb Miles Perjalanan Terakhir</p>
</td>
<td class="px-8 py-5">
<p class="text-sm font-medium text-on-surface">24 Okt, 2023</p>
<p class="text-[10px] text-outline uppercase font-bold tracking-tighter">SIN → NYC (Flight NF-002)</p>
</td>
<td class="px-8 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10" title="Send Invitation"><span class="material-symbols-outlined">mail</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10" title="Update Tier Status"><span class="material-symbols-outlined">upgrade</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10" title="Edit Details"><span class="material-symbols-outlined">edit</span></button>
</div>
</td>
</tr>
<!-- Row 2: Gold -->
<tr class="hover:bg-surface-container-low/30 transition-all group">
<td class="px-8 py-5">
<div class="flex items-center gap-4">
<div class="h-10 w-10 rounded-full bg-secondary-container/20 flex items-center justify-center font-bold text-secondary text-xs">SV</div>
<div>
<p class="text-sm font-bold text-primary">Sofia Villalobos</p>
<p class="text-[10px] text-outline">s.villalobos@lux-global.co</p>
</div>
</div>
</td>
<td class="px-8 py-5">
<span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-primary text-white">Gold</span>
</td>
<td class="px-8 py-5 text-right">
<p class="text-sm font-bold text-primary">215,900</p>
</td>
<td class="px-8 py-5">
<p class="text-sm font-medium text-on-surface">02 Nov, 2023</p>
<p class="text-[10px] text-outline uppercase font-bold tracking-tighter">LDN → DXB (Flight NF-018)</p>
</td>
<td class="px-8 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">mail</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">upgrade</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">edit</span></button>
</div>
</td>
</tr>
<!-- Row 3: Silver -->
<tr class="hover:bg-surface-container-low/30 transition-all group">
<td class="px-8 py-5">
<div class="flex items-center gap-4">
<div class="h-10 w-10 rounded-full bg-outline-variant/20 flex items-center justify-center font-bold text-outline text-xs">JD</div>
<div>
<p class="text-sm font-bold text-primary">Julian de Silva</p>
<p class="text-[10px] text-outline">julian.ds@techvision.io</p>
</div>
</div>
</td>
<td class="px-8 py-5">
<span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-secondary text-white">Silver</span>
</td>
<td class="px-8 py-5 text-right">
<p class="text-sm font-bold text-primary">48,200</p>
</td>
<td class="px-8 py-5">
<p class="text-sm font-medium text-on-surface">15 Okt, 2023</p>
<p class="text-[10px] text-outline uppercase font-bold tracking-tighter">TKY → SIN (Flight NF-041)</p>
</td>
<td class="px-8 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">mail</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">upgrade</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">edit</span></button>
</div>
</td>
</tr>
<!-- Row 4: Platinum -->
<tr class="hover:bg-surface-container-low/30 transition-all group">
<td class="px-8 py-5">
<div class="flex items-center gap-4">
<div class="h-10 w-10 rounded-full bg-primary-container/10 flex items-center justify-center font-bold text-primary text-xs">HC</div>
<div>
<p class="text-sm font-bold text-primary">Helena Chen</p>
<p class="text-[10px] text-outline">h.chen@silkroad.com</p>
</div>
</div>
</td>
<td class="px-8 py-5">
<span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-[#3c0079] text-white">Platinum</span>
</td>
<td class="px-8 py-5 text-right">
<p class="text-sm font-bold text-primary">1,120,400</p>
</td>
<td class="px-8 py-5">
<p class="text-sm font-medium text-on-surface">Kemarin</p>
<p class="text-[10px] text-outline uppercase font-bold tracking-tighter">PAR → SIN (Flight NF-001)</p>
</td>
<td class="px-8 py-5 text-right">
<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">mail</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">upgrade</span></button>
<button class="p-2 rounded-lg text-primary hover:bg-primary-container/10"><span class="material-symbols-outlined">edit</span></button>
</div>
</td>
</tr>
</tbody>
</table>
<div class="p-6 bg-surface-container-low/30 flex justify-between items-center">
<button class="text-[10px] font-black uppercase tracking-widest text-primary flex items-center gap-2">
<span class="material-symbols-outlined text-sm">chevron_left</span> Halaman Sebelumnya
                    </button>
<div class="flex gap-2">
<span class="h-8 w-8 rounded-md bg-primary text-white text-xs font-bold flex items-center justify-center">1</span>
<span class="h-8 w-8 rounded-md hover:bg-surface-container text-primary text-xs font-bold flex items-center justify-center cursor-pointer">2</span>
<span class="h-8 w-8 rounded-md hover:bg-surface-container text-primary text-xs font-bold flex items-center justify-center cursor-pointer">3</span>
<span class="h-8 w-8 text-outline text-xs flex items-center justify-center">...</span>
<span class="h-8 w-8 rounded-md hover:bg-surface-container text-primary text-xs font-bold flex items-center justify-center cursor-pointer">24</span>
</div>
<button class="text-[10px] font-black uppercase tracking-widest text-primary flex items-center gap-2">
                        Halaman Berikutnya <span class="material-symbols-outlined text-sm">chevron_right</span>
</button>
</div>
</div>
<!-- Employee Management & Invite Card (Asymmetric Layout) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2 bg-surface-container-low rounded-2xl p-8 relative overflow-hidden group">
<div class="absolute top-0 right-0 w-64 h-64 executive-gradient opacity-5 rounded-bl-full transform translate-x-10 -translate-y-10 group-hover:scale-110 transition-transform duration-700"></div>
<div class="relative z-10">
<h4 class="text-xl font-bold text-primary">Persetujuan Karyawan Tertunda</h4>
<p class="text-sm text-outline mt-1 mb-6">Anggota Staf dan Kru yang menunggu izin akses terminal.</p>
<div class="space-y-4">
<div class="flex items-center justify-between p-4 bg-surface-container-lowest rounded-xl shadow-sm">
<div class="flex items-center gap-4">
<div class="h-10 w-10 rounded-md bg-secondary-fixed flex items-center justify-center"><span class="material-symbols-outlined text-secondary">flight</span></div>
<div>
<p class="text-sm font-bold text-primary">Capt. Marcus Sterling</p>
<p class="text-[10px] text-outline font-bold uppercase tracking-widest">Flight Deck - Tingkat Senior</p>
</div>
</div>
<button class="px-4 py-2 bg-primary text-white text-[10px] font-black uppercase tracking-widest rounded">Otorisasi</button>
</div>
<div class="flex items-center justify-between p-4 bg-surface-container-lowest rounded-xl shadow-sm">
<div class="flex items-center gap-4">
<div class="h-10 w-10 rounded-md bg-tertiary-fixed flex items-center justify-center"><span class="material-symbols-outlined text-tertiary">support_agent</span></div>
<div>
<p class="text-sm font-bold text-primary">Elena Rodriguez</p>
<p class="text-[10px] text-outline font-bold uppercase tracking-widest">Operasi Darat - Logistik</p>
</div>
</div>
<button class="px-4 py-2 bg-primary text-white text-[10px] font-black uppercase tracking-widest rounded">Otorisasi</button>
</div>
</div>
<button class="mt-6 text-[10px] font-black uppercase tracking-widest text-primary flex items-center gap-1">
                            Lihat semua Staf Karyawan <span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</div>
</div>
<div class="bg-primary p-8 rounded-2xl relative shadow-xl shadow-primary/20 overflow-hidden">
<img class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-overlay" data-alt="luxury private jet interior with cream leather seats and warm golden sunset light pouring through windows" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCWF14SR6fhsOWI5sNM2k1inPDUQ0pCtyPx5z3FGnyokXZ-OiDPgjsG2XVSSWRXZd2YrgSpL-79oRsW1J978HGZb2Uv3NPya7DZSPK17eisxFqC0Gs7fGU5Z_3_dCGv8no4ID8C8GHcz6WktUB_y9piOUG0T6W2mp322Wp68HE6GByclr09AnFvQ59DVxQk6wgllq03Ui9LUVqLcjGw7KHV2xoWujL2WUIf0EAalE38Z7OzoCqEGGsuCO12aWm6P73HaSidLx2KYA"/>
<div class="relative z-10 h-full flex flex-col justify-between">
<div>
<span class="px-2 py-1 bg-white/20 backdrop-blur-md rounded text-[10px] font-black text-white uppercase tracking-[0.2em]">Kampanye Baru</span>
<h4 class="text-2xl font-extrabold text-white mt-4 leading-tight">Undang ke <br/>Horizon Suite</h4>
<p class="text-white/70 text-sm mt-3 font-medium">Kirim undangan premium yang dipersonalisasi kepada prospek bernilai tinggi.</p>
</div>
<div class="mt-8 space-y-4">
<div class="relative">
<input class="w-full bg-white/10 border border-white/20 rounded-md py-3 px-4 text-sm text-white placeholder:text-white/40 focus:ring-2 focus:ring-white/40 outline-none" placeholder="Alamat Email Prospek" type="email"/>
</div>
<button class="w-full py-4 bg-white text-primary font-black uppercase tracking-widest text-xs rounded-md shadow-lg shadow-black/20 hover:bg-blue-50 transition-colors">
                                Kirim Undangan Digital
                            </button>
</div>
</div>
</div>
</div>
</div>
</main>
<!-- FAB Suppression: On management screens, suppress central action buttons as per UX goal -->
</body></html>