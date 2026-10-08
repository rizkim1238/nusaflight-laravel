<?php if (function_exists('requireAdmin')) requireAdmin(); ?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Nusaflight Eksekutif | Manajemen Kru</title>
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
        .scrollbar-hide::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
@include('components.admin-sidebar')
<div class="flex-1 flex flex-col min-h-screen min-w-0">
<!-- TopNavBar Anchor -->
<header class="w-full h-16 sticky top-0 z-40 bg-[#faf8ff] flex justify-between items-center px-8 border-b border-opacity-20 border-[#c5c5d3]">
<div class="flex items-center gap-8">
<span class="text-xl font-bold text-[#00236f] tracking-tighter">Nusaflight Eksekutif</span>
<div class="relative group">
<span class="absolute inset-y-0 left-3 flex items-center text-slate-400 group-focus-within:text-primary transition-colors">
<span class="material-symbols-outlined text-sm">search</span>
</span>
<input class="pl-10 pr-4 py-1.5 bg-[#f4f3fa] border-none rounded-lg text-sm w-80 focus:ring-2 focus:ring-primary-container transition-all" placeholder="Cari roster, kru atau penerbangan..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-4 text-slate-500">
<button class="material-symbols-outlined hover:text-primary transition-colors">notifications</button>
<button class="material-symbols-outlined hover:text-primary transition-colors">help_outline</button>
<span class="text-sm font-medium border-l border-outline-variant pl-4 py-1">Dukungan</span>
</div>
<div class="flex items-center gap-3">
<div class="text-right">
<p class="text-sm font-bold text-[#00236f]">Admin Panel</p>
<p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Admin Eksekutif</p>
</div>
<img alt="Executive Admin Profile" class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm" data-alt="professional headshot of a mature executive male in a suit with a confident expression and clean background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDxWpitkqQA9WyM6R16dCgZsqB6Pk58rbGrH-ScnnGhN2vcFPQXJ4SvMP_Z4Dw698FzxJhtcfWlzdkZtu50sUZ0SaNAcIsnFdaT9pdxVW2y1DkatF-5oQyjXEoLfQnO0kxMekeR5kZMW0AYQDcPShM3TXZXSgTAWmYtbdVShqCBfU3yfGezbE4PaPa9w4XAO9wmGhNH_zVrjKqQud3V5jtCHJ6A83K7tM6GDzG2OME4U4h_ymI5wnz__MxGvWm5aT1lmkhRhxJrjg"/>
</div>
</div>
</header>
<!-- Main Content Canvas -->
<main class="p-10 space-y-10">
<!-- Page Header -->
<div class="flex justify-between items-end">
<div>
<h2 class="text-3xl font-extrabold text-primary tracking-tight">Manajemen Kru</h2>
<p class="text-on-surface-variant mt-1">Orkestrasi operasional pilot dan personel layanan premium.</p>
</div>
<div class="flex gap-4">
<button class="px-6 py-2.5 bg-surface-container-low text-primary font-semibold rounded-md hover:bg-surface-container-high transition-all active:scale-95">Ekspor Log</button>
<button class="px-6 py-2.5 bg-gradient-to-r from-primary to-primary-container text-white font-semibold rounded-md shadow-lg shadow-primary/10 hover:brightness-110 transition-all active:scale-95 flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]">add</span>
                        Tambah Personel Baru
                    </button>
</div>
</div>
<!-- Crew Statistics Bento Grid -->
<section class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_24px_rgba(0,35,111,0.02)]">
<div class="flex justify-between items-start mb-4">
<span class="p-2 bg-primary/5 text-primary rounded-lg material-symbols-outlined">group</span>
<span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">+12%</span>
</div>
<p class="text-sm font-bold text-on-surface-variant uppercase tracking-wider mb-1">Total Kru</p>
<h3 class="text-4xl font-extrabold text-primary">142</h3>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_24px_rgba(0,35,111,0.02)] border-l-4 border-emerald-500">
<div class="flex justify-between items-start mb-4">
<span class="p-2 bg-emerald-50 text-emerald-600 rounded-lg material-symbols-outlined">flight_takeoff</span>
<span class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Aktif</span>
</div>
<p class="text-sm font-bold text-on-surface-variant uppercase tracking-wider mb-1">Sedang Bertugas</p>
<h3 class="text-4xl font-extrabold text-primary">84</h3>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_24px_rgba(0,35,111,0.02)] border-l-4 border-amber-500">
<div class="flex justify-between items-start mb-4">
<span class="p-2 bg-amber-50 text-amber-600 rounded-lg material-symbols-outlined">timer</span>
<span class="text-[10px] font-bold text-amber-600 uppercase tracking-widest">Siap</span>
</div>
<p class="text-sm font-bold text-on-surface-variant uppercase tracking-wider mb-1">Siaga</p>
<h3 class="text-4xl font-extrabold text-primary">32</h3>
</div>
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_24px_rgba(0,35,111,0.02)] border-l-4 border-slate-300">
<div class="flex justify-between items-start mb-4">
<span class="p-2 bg-slate-50 text-slate-500 rounded-lg material-symbols-outlined">event_busy</span>
<span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Terjadwal</span>
</div>
<p class="text-sm font-bold text-on-surface-variant uppercase tracking-wider mb-1">Cuti</p>
<h3 class="text-4xl font-extrabold text-primary">26</h3>
</div>
</section>
<!-- Duty Roster Timeline (Vertical Editorial Style) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-10">
<div class="lg:col-span-4 bg-surface-container-low rounded-2xl p-8 relative overflow-hidden">
<!-- Glassmorphism decorative element -->
<div class="absolute -top-10 -right-10 w-40 h-40 bg-tertiary/10 rounded-full blur-3xl"></div>
<h4 class="text-xl font-bold text-primary mb-6 flex items-center gap-2">
<span class="material-symbols-outlined">calendar_today</span>
                        Roster Minggu Ini
                    </h4>
<div class="space-y-8 relative">
<div class="absolute left-[7px] top-2 bottom-2 w-[2px] bg-outline-variant/30"></div>
<div class="relative pl-8 group">
<div class="absolute left-0 top-1.5 w-4 h-4 rounded-full bg-primary ring-4 ring-white group-hover:scale-125 transition-transform"></div>
<p class="text-[11px] font-extrabold text-tertiary uppercase tracking-widest mb-1">Senin, 23 Okt</p>
<h5 class="font-bold text-on-surface">Rotasi Trans-Atlantik</h5>
<p class="text-xs text-on-surface-variant leading-relaxed mt-1">4 Kru Pilot • 12 Staf Layanan ditugaskan ke NF-402, NF-408.</p>
</div>
<div class="relative pl-8 group">
<div class="absolute left-0 top-1.5 w-4 h-4 rounded-full bg-primary ring-4 ring-white"></div>
<p class="text-[11px] font-extrabold text-tertiary uppercase tracking-widest mb-1">Selasa, 24 Okt</p>
<h5 class="font-bold text-on-surface">Antar-Jemput Eksekutif Regional</h5>
<p class="text-xs text-on-surface-variant leading-relaxed mt-1">Spesialis jarak pendek dalam rotasi untuk koridor VIP domestik.</p>
</div>
<div class="relative pl-8 group">
<div class="absolute left-0 top-1.5 w-4 h-4 rounded-full bg-outline-variant ring-4 ring-white"></div>
<p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Rabu, 25 Okt</p>
<h5 class="font-bold text-on-surface text-on-surface/50">Hari Pemeliharaan & Pelatihan</h5>
<p class="text-xs text-on-surface-variant leading-relaxed mt-1">Pembaruan sertifikasi untuk spesialis Pimpinan Kabin.</p>
</div>
<div class="relative pl-8 group">
<div class="absolute left-0 top-1.5 w-4 h-4 rounded-full bg-outline-variant ring-4 ring-white"></div>
<p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Kamis, 26 Okt</p>
<h5 class="font-bold text-on-surface text-on-surface/50">Penerbangan Malam Asia-Pasifik</h5>
<p class="text-xs text-on-surface-variant leading-relaxed mt-1">Pemeriksaan kesiapan shift malam selesai.</p>
</div>
</div>
<button class="mt-10 w-full py-3 border border-outline-variant/30 rounded-md text-sm font-bold text-primary hover:bg-white transition-all uppercase tracking-widest">Lihat Jadwal Lengkap</button>
</div>
<!-- Crew Directory Table -->
<div class="lg:col-span-8 space-y-6">
<div class="flex justify-between items-center">
<h4 class="text-xl font-bold text-primary">Direktori Kru</h4>
<div class="flex gap-2">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">filter_list</span></button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">sort</span></button>
</div>
</div>
<div class="overflow-hidden bg-surface-container-lowest rounded-2xl shadow-[0_8px_32px_rgba(0,35,111,0.03)]">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-6 py-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-[0.15em]">Personel</th>
<th class="px-6 py-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-[0.15em]">Peran</th>
<th class="px-6 py-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-[0.15em]">Status</th>
<th class="px-6 py-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-[0.15em]">Penerbangan Ditugaskan</th>
<th class="px-6 py-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-[0.15em]">Sertifikasi</th>
<th class="px-6 py-4"></th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<img alt="Crew Portrait" class="w-9 h-9 rounded-full object-cover" data-alt="portrait of a male pilot in professional uniform with gold bars on epaulettes, neutral background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0AGqo2PWvGCoS6HV9d59pCDq7zWXo1LWPsA8T3yAAYOZCULXcwgyd7NICLecLRe55aj0RYeMOfMCN2zY4ukJQRgTSt_0a-plmWUH0SwkCTp3sgpsbHgzFUCFmA_lMV6jicj7D-VJk4oV0Juc9xKUy-8gXcUGxPxcbGhxdm_1ATUxAcAi9Wy_r6_eZa5WMBlZ7mtWziWWOpaNbEcfsIyT8Hx5Gt8EEYSwsHEIn4nUbQZYj-yR2GfjfNrlSIkDhjmoXg7PdlXkA4w"/>
<div>
<p class="font-bold text-on-surface group-hover:text-primary transition-colors">Capt. Julian Vane</p>
<p class="text-[10px] text-on-surface-variant font-medium">ID: NF-9921</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<span class="text-xs font-semibold text-on-surface-variant">Kapten Senior</span>
</td>
<td class="px-6 py-5">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Sedang Bertugas
                                        </span>
</td>
<td class="px-6 py-5">
<p class="text-xs font-bold text-primary">NF-402 <span class="text-slate-400 font-normal">LHR ke JFK</span></p>
</td>
<td class="px-6 py-5">
<div class="flex gap-1">
<span class="text-[9px] bg-primary-container/10 text-primary-container font-extrabold px-1.5 py-0.5 rounded">G650</span>
<span class="text-[9px] bg-primary-container/10 text-primary-container font-extrabold px-1.5 py-0.5 rounded">CAT III</span>
</div>
</td>
<td class="px-6 py-5 text-right">
<button class="material-symbols-outlined text-slate-300 hover:text-primary transition-colors">more_horiz</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<img alt="Crew Portrait" class="w-9 h-9 rounded-full object-cover" data-alt="portrait of a professional female flight attendant in a navy uniform with a warm, welcoming smile" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZ5rL7WquVlOloe4yXUBTbxYHyGirpT5_7pcC4kLbRzppOkgQNBvj_1I7wcNIeUh4srgikHkphqt7VrvqJybD8hi-UFcAmufy74h5z1nC-zyEqpsO972kjhqIbnRtGv1XiHFIKDdOYAx12IlvAWfLR_628XAfF9iikVsc2C3H008aLVZYUlUw28cZ6yyS0pRO1iJk87e_sx2WlaiKI46yqwnYsgA1uRPTce639LgjXsbbl-94Pl9N06GTuU2bFOhUgNokec7Ixew"/>
<div>
<p class="font-bold text-on-surface group-hover:text-primary transition-colors">Elena Moretti</p>
<p class="text-[10px] text-on-surface-variant font-medium">ID: NF-8812</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<span class="text-xs font-semibold text-on-surface-variant">Pimpinan Kabin</span>
</td>
<td class="px-6 py-5">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Siaga
                                        </span>
</td>
<td class="px-6 py-5">
<p class="text-xs font-bold text-slate-400">---</p>
</td>
<td class="px-6 py-5">
<div class="flex gap-1">
<span class="text-[9px] bg-primary-container/10 text-primary-container font-extrabold px-1.5 py-0.5 rounded">HOSP</span>
<span class="text-[9px] bg-primary-container/10 text-primary-container font-extrabold px-1.5 py-0.5 rounded">SOMM</span>
</div>
</td>
<td class="px-6 py-5 text-right">
<button class="material-symbols-outlined text-slate-300 hover:text-primary transition-colors">more_horiz</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<img alt="Crew Portrait" class="w-9 h-9 rounded-full object-cover" data-alt="middle aged male first officer in white pilot uniform, serious focused expression, crisp studio lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoqoZMTTnVBcxN0KCcfAwX9d3_Ff-E82vblIi2Zyx8gT_LSxKnkSYfd6-D9DyTllCIYtxms6HQDvZZQ0inspOKO9_6SYnW4zZKq1fssUQJkDj6fnpVa5fRUCH9yDJ9oTK5vdmw35WsMf_C-4RXCHnLmGc8DpdZCoYXV-vwhN0-GB1hLNoryuZt950UfLTMjOIHNSPcDTarhCHQKdKTD-YTJmrKvLzCmryU4XjEY_DvbLzk1Qnf_-cPB3jdYCh4u7mbVg5YwCPCwg"/>
<div>
<p class="font-bold text-on-surface group-hover:text-primary transition-colors">Marcus Thorne</p>
<p class="text-[10px] text-on-surface-variant font-medium">ID: NF-9954</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<span class="text-xs font-semibold text-on-surface-variant">Perwira Pertama</span>
</td>
<td class="px-6 py-5">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Sedang Bertugas
                                        </span>
</td>
<td class="px-6 py-5">
<p class="text-xs font-bold text-primary">NF-408 <span class="text-slate-400 font-normal">CDG ke SIN</span></p>
</td>
<td class="px-6 py-5">
<div class="flex gap-1">
<span class="text-[9px] bg-primary-container/10 text-primary-container font-extrabold px-1.5 py-0.5 rounded">G650</span>
<span class="text-[9px] bg-primary-container/10 text-primary-container font-extrabold px-1.5 py-0.5 rounded">ETOPS</span>
</div>
</td>
<td class="px-6 py-5 text-right">
<button class="material-symbols-outlined text-slate-300 hover:text-primary transition-colors">more_horiz</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors group">
<td class="px-6 py-5">
<div class="flex items-center gap-3">
<img alt="Crew Portrait" class="w-9 h-9 rounded-full object-cover" data-alt="close up headshot of a female stewardess in executive airline uniform, friendly smile, elegant styling" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDwXR9uHRkuZ4vOL9mt8gXgFRrHlwg10MsgzP3g-zctqS_d8jiwRgXOGmkxWSoHlJDoU9o-9ClryT_jAN7803TBD_JSLXSNsawZKZEsWonMRRu6QFCzBipr8__Zj-C3_sJ7UFM7DPIkapqKbFZ-RiXDVvsGhDFvZPL3xiVPKqFABMCT8krkSvv5hJpqRsKaWf0qQ8XkAhTljwWeMcszhVZg1Tz4MvMTT5aLGZkLlR-K3TERTOf1DQJULk2v1Bek_hKtsFd-QmO2cw"/>
<div>
<p class="font-bold text-on-surface group-hover:text-primary transition-colors">Sarah Jenkins</p>
<p class="text-[10px] text-on-surface-variant font-medium">ID: NF-8101</p>
</div>
</div>
</td>
<td class="px-6 py-5">
<span class="text-xs font-semibold text-on-surface-variant">Staf Kabin</span>
</td>
<td class="px-6 py-5">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant text-[10px] font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
                                            Cuti
                                        </span>
</td>
<td class="px-6 py-5">
<p class="text-xs font-bold text-slate-400">---</p>
</td>
<td class="px-6 py-5">
<div class="flex gap-1">
<span class="text-[9px] bg-primary-container/10 text-primary-container font-extrabold px-1.5 py-0.5 rounded">FIRST</span>
</div>
</td>
<td class="px-6 py-5 text-right">
<button class="material-symbols-outlined text-slate-300 hover:text-primary transition-colors">more_horiz</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Placeholder -->
<div class="flex justify-between items-center px-4">
<p class="text-xs text-on-surface-variant">Menampilkan 1 sampai 4 dari 142 Personel</p>
<div class="flex items-center gap-4">
<button class="text-primary hover:bg-primary/5 p-2 rounded-md transition-colors"><span class="material-symbols-outlined">chevron_left</span></button>
<span class="text-xs font-extrabold text-primary">01 / 36</span>
<button class="text-primary hover:bg-primary/5 p-2 rounded-md transition-colors"><span class="material-symbols-outlined">chevron_right</span></button>
</div>
</div>
</div>
</section>
<!-- Expansive Footer Accent (Visual North Star) -->
<footer class="pt-10 border-t border-outline-variant/20">
<div class="bg-gradient-to-br from-primary to-tertiary-container rounded-3xl p-10 text-white flex flex-col md:flex-row justify-between items-center relative overflow-hidden">
<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
<div class="relative z-10 max-w-xl">
<h3 class="text-2xl font-bold tracking-tight mb-2">Sistem Integritas Operasional</h3>
<p class="text-primary-fixed-dim/80 text-sm leading-relaxed">Mesin Orkestrasi Kru milik Nusaflight memastikan setiap perjalanan didukung oleh profesional bersertifikat tertinggi di industri penerbangan.</p>
</div>
<div class="relative z-10 mt-6 md:mt-0">
<button class="px-8 py-4 bg-white text-primary font-bold rounded-md hover:shadow-xl transition-all active:scale-95 uppercase tracking-widest text-xs">Jalankan Audit Efisiensi</button>
</div>
</div>
</footer>
</main>
</div>
</body></html>