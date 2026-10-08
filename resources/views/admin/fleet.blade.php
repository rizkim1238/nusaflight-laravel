<?php if (function_exists('requireAdmin')) requireAdmin(); ?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dasbor Status Armada | Nusaflight Executive</title>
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
        /* Custom scrollbar for premium feel */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f4f3fa; }
        ::-webkit-scrollbar-thumb { background: #c5c5d3; border-radius: 10px; }
    </style>
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
@include('components.admin-sidebar')
<div class="flex-1 flex flex-col min-h-screen min-w-0">
<!-- TopNavBar (Authority: JSON & Design System) -->
<header class="w-full h-16 sticky top-0 z-50 bg-[#faf8ff] dark:bg-slate-950 flex justify-between items-center px-8 border-b border-opacity-20 border-[#c5c5d3] font-['Plus_Jakarta_Sans'] tracking-tight">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined md:hidden" data-icon="menu">menu</span>
<div class="flex items-center bg-[#f4f3fa] dark:bg-slate-900 px-3 py-1.5 rounded-xl">
<span class="material-symbols-outlined text-slate-400 text-sm" data-icon="search">search</span>
<input class="bg-transparent border-none focus:ring-0 text-sm w-64 placeholder:text-slate-400" placeholder="Cari pesawat atau nomor ekor..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-4">
<button class="relative text-slate-500 hover:bg-[#f4f3fa] p-2 rounded-xl transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-tertiary rounded-full border-2 border-surface"></span>
</button>
<button class="text-slate-500 hover:bg-[#f4f3fa] p-2 rounded-xl transition-colors">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
</button>
</div>
<div class="h-8 w-[1px] bg-outline-variant opacity-20"></div>
<div class="flex items-center gap-3">
<div class="text-right hidden sm:block">
<p class="text-sm font-bold text-primary">Admin Eksekutif</p>
<p class="text-[10px] text-slate-500 uppercase tracking-wider">Manajer Armada</p>
</div>
<img alt="Executive Admin Profile" class="w-10 h-10 rounded-xl object-cover ring-2 ring-primary/10" data-alt="Portrait of a professional man in a dark navy suit with clean background, soft lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7HuIHgHCE4spir5c8IFP-GuREXFCnskAD0d5ij0ObVlTTUxM2KxFezBytqfHe-Wuvn54N8-rvnMDZlnt8uKIiW_qrh5APy81-hStiaKzrzlbmldZk63ZWsaUZ3S6v6J0UdynhHnxJ5KE0WUZicX_-S5hFKlJ4rtMGlgXpuOKRv5bVmQeXSkzgR4oDuZfx1y3JeaiU3OzR8qp-LYNfKXW-bSLyqjrZkf3sAD4FLTRhZuXFE0LyQbdmfbM11LBa43tjIn0KdQSu7g"/>
</div>
</div>
</header>
<!-- Main Content Canvas -->
<main class="p-8 space-y-10">
<!-- Hero Header Section -->
<section class="flex flex-col md:flex-row md:items-end justify-between gap-6">
<div>
<h2 class="text-4xl font-extrabold text-primary tracking-tighter mb-2">Ringkasan Armada</h2>
<p class="text-on-surface-variant max-w-lg">Memantau 42 aset aktif di 12 terminal global. Telemetri waktu nyata dan sinkronisasi pemeliharaan aktif.</p>
</div>
<div class="flex items-center gap-3">
<button class="bg-surface-container-low text-primary px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-surface-container-high transition-colors">
                        Buat Laporan
                    </button>
<button class="bg-gradient-to-r from-primary to-primary-container text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-primary/10 flex items-center gap-2">
<span class="material-symbols-outlined text-sm" data-icon="add">add</span>
                        Daftarkan Pesawat
                    </button>
</div>
</section>
<!-- Fleet Metrics Grid (Bento Style) -->
<section class="grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="bg-surface-container-lowest p-6 rounded-full shadow-[0px_24px_48px_rgba(0,35,111,0.02)] flex flex-col justify-between h-40">
<div class="flex justify-between items-start">
<span class="material-symbols-outlined text-primary-fixed-dim bg-primary/5 p-2 rounded-lg" data-icon="inventory_2">inventory_2</span>
<span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">Total Aset</span>
</div>
<div>
<div class="text-4xl font-extrabold text-primary tracking-tighter">48</div>
<div class="text-[10px] text-primary/60 font-semibold mt-1">Inventaris Armada Global</div>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-full shadow-[0px_24px_48px_rgba(0,35,111,0.02)] flex flex-col justify-between h-40 border-l-4 border-emerald-500/20">
<div class="flex justify-between items-start">
<span class="material-symbols-outlined text-emerald-600 bg-emerald-50 p-2 rounded-lg" data-icon="flight_takeoff">flight_takeoff</span>
<span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">Penerbangan Aktif</span>
</div>
<div>
<div class="text-4xl font-extrabold text-primary tracking-tighter">32</div>
<div class="text-[10px] text-emerald-600 font-semibold mt-1">Status Dalam Transit</div>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-full shadow-[0px_24px_48px_rgba(0,35,111,0.02)] flex flex-col justify-between h-40 border-l-4 border-tertiary/20">
<div class="flex justify-between items-start">
<span class="material-symbols-outlined text-tertiary bg-tertiary/5 p-2 rounded-lg" data-icon="build_circle">build_circle</span>
<span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">Pemeliharaan</span>
</div>
<div>
<div class="text-4xl font-extrabold text-primary tracking-tighter">12</div>
<div class="text-[10px] text-tertiary font-semibold mt-1">Terjadwal / Berlangsung</div>
</div>
</div>
<div class="bg-surface-container-lowest p-6 rounded-full shadow-[0px_24px_48px_rgba(0,35,111,0.02)] flex flex-col justify-between h-40 border-l-4 border-error/20">
<div class="flex justify-between items-start">
<span class="material-symbols-outlined text-error bg-error/5 p-2 rounded-lg" data-icon="error_outline">error_outline</span>
<span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">Dilarang Terbang</span>
</div>
<div>
<div class="text-4xl font-extrabold text-primary tracking-tighter">04</div>
<div class="text-[10px] text-error font-semibold mt-1">Peringatan Prioritas AOG</div>
</div>
</div>
</section>
<!-- Main Layout: Table and Map -->
<section class="grid grid-cols-1 xl:grid-cols-3 gap-8">
<!-- Aircraft Status Table (Editorial Style) -->
<div class="xl:col-span-2 space-y-6">
<div class="flex items-center justify-between">
<h3 class="text-xl font-bold tracking-tight text-primary">Registrasi Aset Langsung</h3>
<div class="flex gap-2">
<span class="bg-surface-container-high text-[10px] font-bold px-3 py-1 rounded-full text-slate-600 uppercase">Urutkan Model</span>
<span class="bg-surface-container-high text-[10px] font-bold px-3 py-1 rounded-full text-slate-600 uppercase">Filter: Aktif</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-6 py-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Nomor Ekor</th>
<th class="px-6 py-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Model</th>
<th class="px-6 py-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Status</th>
<th class="px-6 py-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Lokasi</th>
<th class="px-6 py-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-6 py-5">
<div class="font-bold text-primary">NX-742-G</div>
<div class="text-[10px] text-slate-500 font-medium">S/N: 2023-990-A</div>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">Gulfstream G700</div>
</td>
<td class="px-6 py-5">
<span class="flex items-center gap-1.5 text-emerald-600 text-xs font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                                            Dalam Penerbangan
                                        </span>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">EHR - SIN</div>
<div class="text-[10px] text-slate-500">Ketinggian: 41,000 kaki</div>
</td>
<td class="px-6 py-5 text-right">
<button class="text-primary-container hover:bg-primary/5 p-2 rounded-lg transition-colors">
<span class="material-symbols-outlined" data-icon="monitoring">monitoring</span>
</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-6 py-5">
<div class="font-bold text-primary">NX-901-B</div>
<div class="text-[10px] text-slate-500 font-medium">S/N: 2022-115-C</div>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">Bombardier Global 7500</div>
</td>
<td class="px-6 py-5">
<span class="flex items-center gap-1.5 text-tertiary text-xs font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                                            Pemeliharaan
                                        </span>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">London (LCY)</div>
<div class="text-[10px] text-slate-500">Hangar 04B</div>
</td>
<td class="px-6 py-5 text-right">
<button class="text-primary-container hover:bg-primary/5 p-2 rounded-lg transition-colors">
<span class="material-symbols-outlined" data-icon="schedule">schedule</span>
</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-6 py-5">
<div class="font-bold text-primary">NX-334-P</div>
<div class="text-[10px] text-slate-500 font-medium">S/N: 2024-001-X</div>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">Dassault Falcon 10X</div>
</td>
<td class="px-6 py-5">
<span class="flex items-center gap-1.5 text-slate-500 text-xs font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Siap
                                        </span>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">Tokyo (HND)</div>
<div class="text-[10px] text-slate-500">Terminal 3</div>
</td>
<td class="px-6 py-5 text-right">
<button class="text-primary-container hover:bg-primary/5 p-2 rounded-lg transition-colors">
<span class="material-symbols-outlined" data-icon="flight_takeoff">flight_takeoff</span>
</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/30 transition-colors">
<td class="px-6 py-5">
<div class="font-bold text-primary">NX-550-D</div>
<div class="text-[10px] text-slate-500 font-medium">S/N: 2021-088-K</div>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">Cessna Citation Longitude</div>
</td>
<td class="px-6 py-5">
<span class="flex items-center gap-1.5 text-emerald-600 text-xs font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                                            Dalam Penerbangan
                                        </span>
</td>
<td class="px-6 py-5">
<div class="text-sm font-semibold text-on-surface">JFK - LAX</div>
<div class="text-[10px] text-slate-500">Ketinggian: 39,500 kaki</div>
</td>
<td class="px-6 py-5 text-right">
<button class="text-primary-container hover:bg-primary/5 p-2 rounded-lg transition-colors">
<span class="material-symbols-outlined" data-icon="monitoring">monitoring</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- Maintenance Schedule Map/Timeline Side Panel -->
<div class="space-y-6">
<h3 class="text-xl font-bold tracking-tight text-primary">Jaringan Terminal</h3>
<div class="relative rounded-xl overflow-hidden h-[300px] shadow-sm bg-surface-container-low">
<img alt="Global map overlay" class="absolute inset-0 w-full h-full object-cover opacity-80 mix-blend-multiply grayscale" data-alt="Modern dark blue world map with glowing light nodes connected by subtle curved paths representing flight routes" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCarlIyz_oCt0MHGJ4_QrchjKPd1v4J-C-UE5rEnEC4rUnIsY7-kTb27xaIl9R76bVb3CoKnd1LoCiVIti0R4l4jX-20M7Z28GXuy1j4TqABzj8C5wb3y0KeV4z75e6kFr9kkmk0pZmK0FfZLnoqPKL_9EzCMzg7ClXBBl0XqopRcFNzEPcjZiCo3V1YiOxtwdD2bCXXw4pC-pCK3ubdgAkHBbR1X2F8DcJLfjISGzJv8GzucIqbc0cB_qEft_crmDBDK_EOMNjig"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/20 to-transparent"></div>
<div class="absolute top-4 left-4 z-10 bg-white/80 backdrop-blur-md px-3 py-1.5 rounded-lg border border-white/20">
<span class="text-[10px] font-black text-primary tracking-widest uppercase">Titik Langsung</span>
</div>
<!-- Map Pins -->
<div class="absolute top-[30%] left-[20%] w-3 h-3 bg-tertiary rounded-full shadow-[0_0_15px_rgba(60,0,121,0.8)] border-2 border-white"></div>
<div class="absolute top-[60%] left-[45%] w-3 h-3 bg-primary rounded-full shadow-[0_0_15px_rgba(0,35,111,0.8)] border-2 border-white"></div>
<div class="absolute top-[40%] left-[75%] w-3 h-3 bg-primary rounded-full shadow-[0_0_15px_rgba(0,35,111,0.8)] border-2 border-white"></div>
</div>
<!-- Journey Progress / Maintenance Timeline -->
<div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm space-y-4">
<div class="flex items-center justify-between mb-4">
<h4 class="text-sm font-extrabold text-primary tracking-tight">Pemeliharaan Mendatang</h4>
<span class="text-[10px] font-bold text-tertiary">Lihat Semua</span>
</div>
<div class="relative space-y-8 pl-4 border-l-2 border-surface-container-high">
<div class="relative">
<div class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-tertiary border-2 border-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hari Ini, 14:00</span>
<span class="text-sm font-bold text-on-surface">NX-901-B: Diagnostik Mesin</span>
<span class="text-[11px] text-slate-500">London Heathrow Hangar 4</span>
</div>
</div>
<div class="relative">
<div class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-primary border-2 border-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Besok, 09:00</span>
<span class="text-sm font-bold text-on-surface">NX-742-G: Perbaikan Interior</span>
<span class="text-[11px] text-slate-500">Singapore Changi Terminal A</span>
</div>
</div>
<div class="relative opacity-60">
<div class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-outline-variant border-2 border-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Oct 24, 11:30</span>
<span class="text-sm font-bold text-on-surface">NX-334-P: Kalibrasi Avionik</span>
<span class="text-[11px] text-slate-500">Tokyo Narita Executive Bay</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Bottom Fleet Showcase (Bento Grid Style) -->
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 relative group rounded-xl overflow-hidden bg-primary-container h-64 shadow-xl">
<img alt="Nusaflight Executive Jet" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-60 group-hover:scale-105 transition-transform duration-700" data-alt="Sleek white private jet on a sun-drenched airport tarmac at sunrise, high contrast, cinematic atmosphere" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQfRfiJuVHLlIFXHiZD5q0BWPhmcC9Gzs8P_GqDKG4aN49av_1P9dQYKzgal7vMoLoAzehF3i8PlE8OcsiK1ZKLGojUZ6RImi6MJTWm4klE1EzlT9G4A0iKFuJlurnQKu0zygcFHzzNXWIkgyngixv0WhJOOcTgMCzztxs4fKnnho-OHCzHc-3cEdgxHrWWQyqj9bLZDx9G1c9_vhy1U_7L7uBw1SWInVp20V6TP9iLP2mmOLKdME99MV91c1ep5qH9qn2zMFHTQ"/>
<div class="absolute inset-0 bg-gradient-to-r from-primary to-transparent"></div>
<div class="relative h-full p-10 flex flex-col justify-end">
<span class="bg-tertiary text-[10px] font-bold px-3 py-1 rounded-full text-white uppercase tracking-widest w-fit mb-4">Aset Tingkatan Elit</span>
<h3 class="text-3xl font-black text-white tracking-tighter mb-2">Andalan Gulfstream G700</h3>
<p class="text-white/70 max-w-sm text-sm">Rasakan puncak perjalanan eksekutif jarak jauh. Tersedia untuk pengiriman segera dari Terminal Singapura.</p>
</div>
</div>
<div class="bg-tertiary-container text-on-tertiary-container rounded-xl p-8 flex flex-col justify-between h-64">
<div>
<span class="material-symbols-outlined text-4xl mb-4" data-icon="auto_awesome">auto_awesome</span>
<h4 class="text-xl font-bold tracking-tight">Keunggulan Operasional</h4>
<p class="text-on-tertiary-container/80 text-sm mt-2">Armada kami mempertahankan tingkat keandalan keberangkatan 99,8%. Setiap perjalanan dikurasi untuk kesempurnaan eksekutif.</p>
</div>
<div class="flex items-center gap-2">
<span class="text-sm font-bold uppercase tracking-widest">Skor Kesehatan Armada:</span>
<span class="text-2xl font-black">98.2</span>
</div>
</div>
</section>
</main>
</div>
</body></html>