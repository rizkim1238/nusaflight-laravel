<?php 
// auth loaded 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Nusaflight - Terbang Lebih Tinggi, Kemewahan Perjalanan Udara</title>
    
    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Tailwind CSS with Official Plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#1E3A8A",
                        secondary: "#06BCF9",
                        "secondary-container": "#E0F7FF",
                        "surface-variant": "#F1F5F9",
                        "on-surface-variant": "#64748B",
                        outline: "#E2E8F0"
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        body: ['"Plus Jakarta Sans"', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        .hero-gradient {
            background: linear-gradient(180deg, rgba(30, 58, 138, 0.45) 0%, rgba(15, 23, 42, 0.75) 100%);
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(24px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Universal Consistent Navbar -->
    @include('components.navbar')

    <!-- Main Content Area -->
    <main class="flex-grow pt-16 sm:pt-20">
        
        <!-- Hero Section with Flight Search Widget -->
        <section class="relative min-h-0 sm:min-h-[640px] w-full flex items-center justify-center overflow-hidden py-8 sm:py-16">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img class="w-full h-full object-cover" 
                     alt="Nusaflight Commercial Aircraft in Sky" 
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuCzd0swBL95dCEc_yFgRSvRe53Tngf1RyPlA0LJ1NBPpVc6mc6bSoX1xk7gSAU8dLFalHbxdiM8MiYSkaH4IvED_uQ10ks84-8Y8lYxNtnm6DDlYlQQxhwZe_nY5qHDcpfUknk4MizCXy_qgPxv8s5IdrmLIPU3Q2mCLflTqvnV5xDdxlX9BFdtWB7TWI3O6kv77GcITbgyQAkuyRaujAOKmFErS4PMdIdFwpiUqTij24l-XwPELutMBVubuk1FWzOeFT7X9hlcX_7m"/>
                <div class="absolute inset-0 hero-gradient"></div>
            </div>

            <div class="relative z-10 w-full max-w-7xl px-4 sm:px-6 lg:px-8 mt-2 sm:mt-6">
                <!-- Headline -->
                <div class="mb-5 sm:mb-8 max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-white text-[10px] sm:text-xs font-bold tracking-widest uppercase mb-2.5 sm:mb-4 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#06BCF9] animate-pulse"></span>
                        ELEVATE YOUR JOURNEY • NUSAFLIGHT
                    </div>
                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight drop-shadow-md">
                        Terbang Lebih Nyaman, <br class="hidden sm:inline"/>Jelajahi Dunia Bersama Kami.
                    </h1>
                    <p class="text-white/85 text-xs sm:text-base lg:text-lg mt-2 sm:mt-3 font-medium max-w-xl leading-relaxed">
                        Dapatkan tarif terbaik ke lebih dari 150 destinasi domestik dan internasional dengan armada berstandar kelas dunia.
                    </p>
                </div>

                <!-- Flight Search Card Widget -->
                <div class="glass-panel rounded-2xl sm:rounded-3xl p-4 sm:p-7 shadow-2xl border border-white/40">
                    
                    <!-- Trip Type Switcher & Class / Passenger Trigger -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 mb-4 sm:mb-6 border-b border-slate-100/80 pb-3.5 sm:pb-5">
                        
                        <!-- Trip Switcher Buttons -->
                        <div class="inline-flex items-center gap-1 sm:gap-1.5 p-1 bg-slate-100 rounded-xl max-w-full overflow-x-auto">
                            <button type="button" id="btn-trip-oneway" onclick="setTripType('oneway')" 
                                    class="flex-1 sm:flex-initial px-3 sm:px-4 py-2 rounded-lg font-bold text-xs sm:text-sm transition-all shadow-sm bg-[#1E3A8A] text-white whitespace-nowrap">
                                Sekali Jalan
                            </button>
                            <button type="button" id="btn-trip-round" onclick="setTripType('roundtrip')" 
                                    class="flex-1 sm:flex-initial px-3 sm:px-4 py-2 rounded-lg font-bold text-xs sm:text-sm transition-all text-slate-600 hover:text-[#1E3A8A] whitespace-nowrap">
                                Pulang Pergi
                            </button>
                            <button type="button" id="btn-trip-multi" onclick="setTripType('multicity')" 
                                    class="flex-1 sm:flex-initial px-3 sm:px-4 py-2 rounded-lg font-bold text-xs sm:text-sm transition-all text-slate-600 hover:text-[#1E3A8A] whitespace-nowrap">
                                Multi-kota
                            </button>
                        </div>

                        <!-- Class & Passenger Trigger Button -->
                        <div class="relative w-full sm:w-auto">
                            <button type="button" id="btn-passenger-toggle" onclick="togglePassengerDropdown()" 
                                    class="w-full sm:w-auto flex items-center justify-between sm:justify-start gap-2 px-3.5 py-2 bg-slate-100/90 hover:bg-slate-200/70 rounded-xl text-xs sm:text-sm font-bold text-slate-700 transition-colors">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-base sm:text-lg text-[#1E3A8A]">group</span>
                                    <span id="passenger-summary-label">1 Penumpang, Ekonomi</span>
                                </div>
                                <span class="material-symbols-outlined text-slate-400 text-sm">expand_more</span>
                            </button>

                            <!-- Passenger Popover Panel -->
                            <div id="passenger-dropdown-panel" class="hidden absolute right-0 top-full mt-2 w-72 bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-5 z-40">
                                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-400 mb-3">Jumlah Penumpang</h4>
                                
                                <!-- Dewasa -->
                                <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Dewasa</p>
                                        <p class="text-[10px] text-slate-400">Usia 12 thn ke atas</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="adjustCount('adult', -1)" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold flex items-center justify-center">-</button>
                                        <span id="count-adult" class="w-6 text-center text-sm font-bold">1</span>
                                        <button type="button" onclick="adjustCount('adult', 1)" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold flex items-center justify-center">+</button>
                                    </div>
                                </div>

                                <!-- Anak -->
                                <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Anak-anak</p>
                                        <p class="text-[10px] text-slate-400">Usia 2 - 11 thn</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="adjustCount('child', -1)" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold flex items-center justify-center">-</button>
                                        <span id="count-child" class="w-6 text-center text-sm font-bold">0</span>
                                        <button type="button" onclick="adjustCount('child', 1)" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold flex items-center justify-center">+</button>
                                    </div>
                                </div>

                                <!-- Bayi -->
                                <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Bayi</p>
                                        <p class="text-[10px] text-slate-400">Di bawah 2 thn</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="adjustCount('infant', -1)" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold flex items-center justify-center">-</button>
                                        <span id="count-infant" class="w-6 text-center text-sm font-bold">0</span>
                                        <button type="button" onclick="adjustCount('infant', 1)" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold flex items-center justify-center">+</button>
                                    </div>
                                </div>

                                <!-- Kelas Kabin -->
                                <div class="pt-3">
                                    <h4 class="font-bold text-xs uppercase tracking-wider text-slate-400 mb-2">Kelas Penerbangan</h4>
                                    <div class="grid grid-cols-3 gap-1.5">
                                        <button type="button" onclick="setCabinClass('Ekonomi')" id="btn-class-ekonomi" class="py-1.5 rounded-lg text-xs font-bold bg-[#1E3A8A] text-white">Ekonomi</button>
                                        <button type="button" onclick="setCabinClass('Bisnis')" id="btn-class-bisnis" class="py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Bisnis</button>
                                        <button type="button" onclick="setCabinClass('First')" id="btn-class-first" class="py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">First</button>
                                    </div>
                                </div>

                                <button type="button" onclick="togglePassengerDropdown()" class="w-full mt-4 py-2 bg-[#1E3A8A] text-white rounded-xl font-bold text-xs hover:bg-[#172554] transition-colors">
                                    Selesai
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Search Inputs Form -->
                    <form id="search-flights-form" action="hasil_pencarian_nusaflight_desktop.php" method="GET">
                        <!-- Hidden inputs for backend query processing -->
                        <input type="hidden" name="trip_type" id="input-trip-type" value="oneway">
                        <input type="hidden" name="from_code" id="input-from-code" value="CGK">
                        <input type="hidden" name="to_code" id="input-to-code" value="HND">
                        <input type="hidden" name="passengers" id="input-passengers" value="1">
                        <input type="hidden" name="cabin_class" id="input-cabin-class" value="Ekonomi">

                        <!-- Main Grid Inputs: 12 Cols Grid on Desktop, Clean Stack on Mobile -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-center">
                            
                            <!-- Dari & Ke Dual Container with Center Seam Swap Button -->
                            <div class="md:col-span-6 grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4 relative">
                                
                                <!-- Dari (Origin) -->
                                <div class="space-y-1 relative">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 block">DARI MANA</label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg sm:text-xl">flight_takeoff</span>
                                        <input type="text" id="input-origin" name="from" required
                                               data-airport-input="true" data-airport-code-target="input-from-code"
                                               value="Jakarta (CGK)" placeholder="Pilih kota asal..."
                                               autocomplete="off"
                                               class="w-full h-12 sm:h-14 pl-10 sm:pl-11 pr-3 bg-white border border-slate-200 rounded-xl sm:rounded-2xl font-bold text-slate-800 text-xs sm:text-sm focus:border-[#1E3A8A] focus:ring-2 focus:ring-[#1E3A8A]/20 cursor-pointer transition-all shadow-sm">
                                    </div>
                                </div>

                                <!-- Swap Button centered at the seam between Origin & Destination -->
                                <div class="absolute left-1/2 top-[calc(50%+10px)] -translate-x-1/2 -translate-y-1/2 z-10 flex items-center justify-center">
                                    <button type="button" onclick="swapAirports('input-origin', 'input-destination', 'input-from-code', 'input-to-code')" 
                                            title="Tukar Asal dan Tujuan"
                                            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white hover:bg-[#06BCF9] hover:text-white text-slate-600 flex items-center justify-center transition-all shadow-md border border-slate-200 active:scale-90">
                                        <span id="swap-icon" class="material-symbols-outlined text-base sm:text-lg transition-transform duration-300">swap_horiz</span>
                                    </button>
                                </div>

                                <!-- Ke (Destination) -->
                                <div class="space-y-1 relative">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 block">KE MANA</label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg sm:text-xl">flight_land</span>
                                        <input type="text" id="input-destination" name="to" required
                                               data-airport-input="true" data-airport-code-target="input-to-code"
                                               value="Tokyo (HND)" placeholder="Pilih kota tujuan..."
                                               autocomplete="off"
                                               class="w-full h-12 sm:h-14 pl-10 sm:pl-11 pr-3 bg-white border border-slate-200 rounded-xl sm:rounded-2xl font-bold text-slate-800 text-xs sm:text-sm focus:border-[#1E3A8A] focus:ring-2 focus:ring-[#1E3A8A]/20 cursor-pointer transition-all shadow-sm">
                                    </div>
                                </div>
                            </div>

                            <!-- Dates Container: 1 Col in One-Way, 2 Cols in Round-Trip -->
                            <div id="dates-container" class="md:col-span-4 grid grid-cols-1 gap-2.5 sm:gap-4 transition-all">
                                
                                <!-- Tanggal Pergi -->
                                <div id="col-depart-date" class="space-y-1">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 block">TANGGAL PERGI</label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg sm:text-xl">calendar_month</span>
                                        <input type="date" id="input-depart-date" name="depart" required
                                               value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>"
                                               class="w-full h-12 sm:h-14 pl-10 sm:pl-11 pr-3 bg-white border border-slate-200 rounded-xl sm:rounded-2xl font-bold text-slate-800 text-xs sm:text-sm focus:border-[#1E3A8A] focus:ring-2 focus:ring-[#1E3A8A]/20 cursor-pointer transition-all shadow-sm">
                                    </div>
                                </div>

                                <!-- Tanggal Pulang (Muncul bila Pulang Pergi) -->
                                <div id="col-return-date" class="hidden space-y-1">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-1 block">TANGGAL PULANG</label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg sm:text-xl">event_repeat</span>
                                        <input type="date" id="input-return-date" name="return"
                                               value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>"
                                               class="w-full h-12 sm:h-14 pl-10 sm:pl-11 pr-3 bg-white border border-slate-200 rounded-xl sm:rounded-2xl font-bold text-slate-800 text-xs sm:text-sm focus:border-[#1E3A8A] focus:ring-2 focus:ring-[#1E3A8A]/20 cursor-pointer transition-all shadow-sm">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Search Button -->
                            <div id="col-submit-btn" class="md:col-span-2 space-y-1 flex flex-col justify-end pt-1 md:pt-0">
                                <label class="text-[10px] font-bold text-transparent select-none uppercase tracking-widest pl-1 hidden md:block">AKSI</label>
                                <button type="submit" 
                                        class="w-full h-12 sm:h-14 bg-gradient-to-r from-[#1E3A8A] to-[#172554] hover:from-[#172554] hover:to-[#0f172a] text-white rounded-xl sm:rounded-2xl font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg shadow-[#1E3A8A]/25 transition-all hover:scale-[1.02] active:scale-95">
                                    <span>Cari Tiket</span>
                                    <span class="material-symbols-outlined text-base sm:text-lg">search</span>
                                </button>
                            </div>

                        </div>

                        <!-- Multi-City Extra Leg Container (Smoothly Expands) -->
                        <div id="multicity-extra-container" class="hidden mt-4 pt-4 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-[#1E3A8A]">Penerbangan Rute ke-2 (Multi-kota)</span>
                                <span class="text-[11px] text-slate-400">Lanjutan perjalanan</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
                                <input type="text" data-airport-input="true" placeholder="Rute 2: Dari mana..." value="Tokyo (HND)" class="h-11 sm:h-12 bg-white border border-slate-200 rounded-xl px-4 text-xs font-bold text-slate-700">
                                <input type="text" data-airport-input="true" placeholder="Rute 2: Ke mana..." value="Seoul (ICN)" class="h-11 sm:h-12 bg-white border border-slate-200 rounded-xl px-4 text-xs font-bold text-slate-700">
                                <input type="date" value="<?php echo date('Y-m-d', strtotime('+10 days')); ?>" class="h-11 sm:h-12 bg-white border border-slate-200 rounded-xl px-4 text-xs font-bold text-slate-700">
                            </div>
                        </div>

                    </form>

                </div>

            </div>
        </section>

        <!-- Rekomendasi Destinasi Terpopuler Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold text-[#06BCF9] tracking-[0.2em] uppercase block">DESTINASI FAVORIT 2024</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1E3A8A] mt-1 tracking-tight">Rekomendasi Untuk Anda</h2>
                    <p class="text-sm text-slate-500 mt-1">Pilih destinasi impian Anda dengan tarif promo eksklusif Nusaflight.</p>
                </div>
                <a href="hasil_pencarian_nusaflight_desktop.php" class="text-sm font-bold text-[#1E3A8A] hover:text-[#06BCF9] flex items-center gap-1 group transition-colors">
                    <span>Lihat Semua Penerbangan</span>
                    <span class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Card 1: Tokyo -->
                <div onclick="quickSearchDestination('Jakarta (CGK)', 'Tokyo (HND)')" 
                     class="group cursor-pointer bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 border border-slate-100 flex flex-col">
                    <div class="relative h-64 overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                             alt="Tokyo Shibuya Cityscape" 
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWoKCITt7pZ89kWDt397Zu_xKjoaAtyJgBRyapIa3qQRAWE9Fl_mYuzUyrWf2Pu4NEOb0KShFJVfgfQzxEoj2nqzgbJVOgzBiJo_hR6iFC-Oug1RU8mPtlsryVqvcpX_HUo07IR98FAQHRnbFklU2jOpc_3PZV2WnkC4Bt-Fss5zq2vNIEV3qVpvmLwJy7W5ggnsUe4cDSqxqaHfvR6ZaYxBlD0whYo2-rZxuFRUqYTJK3yXi35x-Cs7dGTBNqoevkJWbJUot50rmV"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-[#06BCF9] text-slate-950 px-3 py-1 rounded-full text-xs font-black shadow-md">POPULER</span>
                        </div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-300">JEPANG</span>
                            <h3 class="text-xl font-extrabold leading-tight">Tokyo Metro (HND)</h3>
                        </div>
                    </div>
                    <div class="p-5 flex justify-between items-center">
                        <div>
                            <span class="text-xs text-slate-400 block">Tarif Mulai</span>
                            <span class="text-lg font-black text-[#1E3A8A]">Rp 4.250.000</span>
                        </div>
                        <button class="px-4 py-2 bg-blue-50 text-[#1E3A8A] group-hover:bg-[#1E3A8A] group-hover:text-white rounded-xl text-xs font-bold transition-colors">
                            Pesan Tiket
                        </button>
                    </div>
                </div>

                <!-- Card 2: Bali -->
                <div onclick="quickSearchDestination('Jakarta (CGK)', 'Denpasar / Bali (DPS)')" 
                     class="group cursor-pointer bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 border border-slate-100 flex flex-col">
                    <div class="relative h-64 overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                             alt="Bali Luxury Resort" 
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuARA6f1e06ERycShTGez6U_C-_RGEVGPJ9PXDro_TyZOGxLoMoZVfD3jM0yE5PsugJF2FGB2bNVvCiXuAAoVETUVp1Y8WZ3E9sq58wvXbHhXQzMZYQUjDhd0WCrGgFY8WPxW6w8VgaZqcO1iKONB5dLkOuxIzeAM15Lh-JrMO6utrTzRPXE269ZXWfXL_MjmnXCzeXMTF7z_NowkRiunJKig95e6huMpcyoaGtsvc8oF-fHuwfdrrQLP1TlDYp5rnk55s6rVMYnzVGr"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-emerald-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">DOMESTIK</span>
                        </div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-300">INDONESIA</span>
                            <h3 class="text-xl font-extrabold leading-tight">Bali Escape (DPS)</h3>
                        </div>
                    </div>
                    <div class="p-5 flex justify-between items-center">
                        <div>
                            <span class="text-xs text-slate-400 block">Tarif Mulai</span>
                            <span class="text-lg font-black text-[#1E3A8A]">Rp 1.450.000</span>
                        </div>
                        <button class="px-4 py-2 bg-blue-50 text-[#1E3A8A] group-hover:bg-[#1E3A8A] group-hover:text-white rounded-xl text-xs font-bold transition-colors">
                            Pesan Tiket
                        </button>
                    </div>
                </div>

                <!-- Card 3: Singapura -->
                <div onclick="quickSearchDestination('Jakarta (CGK)', 'Singapura (SIN)')" 
                     class="group cursor-pointer bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 border border-slate-100 flex flex-col">
                    <div class="relative h-64 overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                             alt="Singapore Marina Bay" 
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuD7mFFy8ac6iBzlqxB81A44nLpug7kF-3IAnLZF4SJ9SVIwwdAR9dr58mi05zh6ob9N_YQNzyzoJnUf1BcfXermYx-g7GF_0iS2aUYHtC0I8HCS-enkKcBWEivSG8jNYSIC3thp33y4AjwE_71qXsQwPSXWeTZxFb18SCAID0bQX9YC13buRs5Aaiqxj8MTdLm4B-XSvuMg589G1OHTM__h9W0ue1aHXcuXwwAbbIU1kP10Yf6rH8St3qKy5k9_Y4Kh0vvloXibyU9a"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">BEST DEAL</span>
                        </div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-300">SINGAPURA</span>
                            <h3 class="text-xl font-extrabold leading-tight">Changi Jewel (SIN)</h3>
                        </div>
                    </div>
                    <div class="p-5 flex justify-between items-center">
                        <div>
                            <span class="text-xs text-slate-400 block">Tarif Mulai</span>
                            <span class="text-lg font-black text-[#1E3A8A]">Rp 1.850.000</span>
                        </div>
                        <button class="px-4 py-2 bg-blue-50 text-[#1E3A8A] group-hover:bg-[#1E3A8A] group-hover:text-white rounded-xl text-xs font-bold transition-colors">
                            Pesan Tiket
                        </button>
                    </div>
                </div>

            </div>
        </section>

        <!-- Bento Grid Liburan Pilihan -->
        <section class="bg-slate-100 py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-12 text-center max-w-2xl mx-auto">
                    <span class="text-xs font-bold text-[#06BCF9] tracking-[0.2em] uppercase">PAKET PRESTISIUS</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1E3A8A] mt-2 tracking-tight">Koleksi Liburan Mewah</h2>
                    <p class="text-slate-500 mt-2 text-sm">Rasakan pengalaman perjalanan berkelas bintang lima dengan fasilitas khusus tamu Nusaflight.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 min-h-[500px]">
                    
                    <!-- Large Feature: Maldives -->
                    <div class="md:col-span-7 relative group rounded-3xl overflow-hidden shadow-xl min-h-[350px]">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000" 
                             alt="Maldives Resort" 
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuDx4c4dNNuXZfHFYHqt-Mc5M21lsJMo1t9siyKXwbLn1i9Cp5o0ekTway-3xckB6_7o2pSyMuM4OBX_Xvq9IXu32Ce6uHT2buhJjgrRdShirN-XcElkU55ERexXH45J9-nQA1FQagF9q6y4-b4QXvm29hmBXZQjAvvOMfkyW5VDaBufWDfyy1JaaCGtsegmtX_DgENksdTcIDrM3J_yw0F52vJmb7BJTtIAueR8IrqcLk2ZuiwAL1vOkvZh8_bAkyWWK4gJuTRIwx1Q"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent p-8 flex flex-col justify-end">
                            <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-6 rounded-2xl max-w-md">
                                <span class="text-[#06BCF9] font-bold text-xs tracking-widest uppercase">EKSKLUSIF NUSAFLIGHT</span>
                                <h3 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Maldives Blue Lagoon</h3>
                                <p class="text-white/80 mt-2 text-xs leading-relaxed">Akses privat ke overwater villa eksklusif dengan tiket penerbangan kelas bisnis terintegrasi.</p>
                                <button onclick="quickSearchDestination('Jakarta (CGK)', 'Singapura (SIN)')" class="mt-4 px-5 py-2.5 bg-white text-[#1E3A8A] rounded-xl font-bold text-xs hover:bg-slate-100 transition-colors">
                                    Jelajahi Paket Wisata
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Bento Stack -->
                    <div class="md:col-span-5 grid grid-rows-2 gap-6">
                        
                        <!-- Dubai -->
                        <div class="relative group rounded-3xl overflow-hidden shadow-xl min-h-[200px]">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000" 
                                 alt="Dubai Skyline" 
                                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDNJQM2zBlZG5snFPE9zd9Yc00GzERNBPjXys647hF9a-mi5y8Rmd2fKVPRiO_O2bfOJbNJTEhWTlVreOSb9B05I6h7uxO241RhaQG8l8UMruvCt-R8MfUWKlAgiBxwOLw_-h6sWmFxuiLOmnFP7z5e9jrC6nDfXKB-HZZUxQDI8DPTAutiZleM3G0dhPtF1X8OZ1CZGOBGuBNVszzMoPM_rN1lMDeN616f4AfAB_qmWsm9XAscoZrGAiv6eczdfJGnmBJAqfcLqP5"/>
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/40 to-transparent flex items-center p-6 sm:p-8">
                                <div class="text-white">
                                    <span class="text-[10px] font-bold text-[#06BCF9] uppercase tracking-widest">TIMUR TENGAH</span>
                                    <h4 class="text-xl font-bold mt-1">Dubai Luxury Oasis</h4>
                                    <p class="text-xs text-white/70 mt-1 max-w-xs">Sky dining & shopping tour di pusat kemewahan dunia.</p>
                                    <button onclick="quickSearchDestination('Jakarta (CGK)', 'Dubai (DXB)')" class="mt-3 text-xs font-bold text-[#06BCF9] hover:underline flex items-center gap-1">
                                        Pesan Sekarang <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Paris -->
                        <div class="relative group rounded-3xl overflow-hidden shadow-xl min-h-[200px]">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000" 
                                 alt="Paris Street" 
                                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuCdQ13sYGjFfHaGjGqmRzT2BVRSWmboay0a1WpWpE6ZbslmZsUCe7j0ErHczM6ikGZk5aprD20jDvVJnWyprDQj1tyY7lG7YhG8HbCTdXDtra9Hq7xzQGRQ-hlFS716O-h_nG3w5Jxi7H1_1ud6DbQxdtSgZjDJiwjQHJ-TMv1yTVvsFwAWg0ZFZ2WacLUU9VHNglRjG2oA2GUXJxqY8MWk8VbA5awe86IE_FGujT_yEIriMKSX3wAc9ysfbBPRaxe00IqQlpSyhEeB"/>
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/40 to-transparent flex items-center p-6 sm:p-8">
                                <div class="text-white">
                                    <span class="text-[10px] font-bold text-[#06BCF9] uppercase tracking-widest">EROPA</span>
                                    <h4 class="text-xl font-bold mt-1">Parisian Romance</h4>
                                    <p class="text-xs text-white/70 mt-1 max-w-xs">Penerbangan langsung ke jantung seni dan kuliner Prancis.</p>
                                    <button onclick="quickSearchDestination('Jakarta (CGK)', 'Paris (CDG)')" class="mt-3 text-xs font-bold text-[#06BCF9] hover:underline flex items-center gap-1">
                                        Pesan Sekarang <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

    <!-- Reusable Airport Picker Script -->
    <script src="/components/airport_picker.js"></script>

    <script>
    // Inisialisasi Airport Picker saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        initAirportPicker();
    });

    // 1. Logika Perjalanan: Sekali Jalan, Pulang Pergi, Multi-kota
    function setTripType(type) {
        const btnOneWay = document.getElementById('btn-trip-oneway');
        const btnRound = document.getElementById('btn-trip-round');
        const btnMulti = document.getElementById('btn-trip-multi');
        const datesContainer = document.getElementById('dates-container');
        const returnCol = document.getElementById('col-return-date');
        const multiContainer = document.getElementById('multicity-extra-container');
        const tripInput = document.getElementById('input-trip-type');

        // Reset Styles
        [btnOneWay, btnRound, btnMulti].forEach(b => {
            b.className = "flex-1 sm:flex-initial px-3 sm:px-4 py-2 rounded-lg font-bold text-xs sm:text-sm transition-all text-slate-600 hover:text-[#1E3A8A] whitespace-nowrap";
        });

        tripInput.value = type;

        if (type === 'roundtrip') {
            btnRound.className = "flex-1 sm:flex-initial px-3 sm:px-4 py-2 rounded-lg font-bold text-xs sm:text-sm transition-all shadow-sm bg-[#1E3A8A] text-white whitespace-nowrap";
            returnCol.classList.remove('hidden');
            if (datesContainer) {
                datesContainer.className = "md:col-span-4 grid grid-cols-2 gap-2.5 sm:gap-4 transition-all";
            }
            if (multiContainer) multiContainer.classList.add('hidden');
        } else if (type === 'multicity') {
            btnMulti.className = "flex-1 sm:flex-initial px-3 sm:px-4 py-2 rounded-lg font-bold text-xs sm:text-sm transition-all shadow-sm bg-[#1E3A8A] text-white whitespace-nowrap";
            returnCol.classList.add('hidden');
            if (datesContainer) {
                datesContainer.className = "md:col-span-4 grid grid-cols-1 gap-2.5 sm:gap-4 transition-all";
            }
            if (multiContainer) multiContainer.classList.remove('hidden');
        } else {
            // oneway
            btnOneWay.className = "flex-1 sm:flex-initial px-3 sm:px-4 py-2 rounded-lg font-bold text-xs sm:text-sm transition-all shadow-sm bg-[#1E3A8A] text-white whitespace-nowrap";
            returnCol.classList.add('hidden');
            if (datesContainer) {
                datesContainer.className = "md:col-span-4 grid grid-cols-1 gap-2.5 sm:gap-4 transition-all";
            }
            if (multiContainer) multiContainer.classList.add('hidden');
        }
    }

    // 2. Logika Penumpang & Kelas Kabin
    let passengerCounts = { adult: 1, child: 0, infant: 0 };
    let selectedCabin = 'Ekonomi';

    function togglePassengerDropdown() {
        const panel = document.getElementById('passenger-dropdown-panel');
        panel.classList.toggle('hidden');
    }

    function adjustCount(type, delta) {
        const next = passengerCounts[type] + delta;
        if (type === 'adult' && next < 1) return; // minimal 1 dewasa
        if (next < 0) return;
        passengerCounts[type] = next;
        document.getElementById('count-' + type).textContent = next;
        updatePassengerSummary();
    }

    function setCabinClass(className) {
        selectedCabin = className;
        ['ekonomi', 'bisnis', 'first'].forEach(c => {
            const el = document.getElementById('btn-class-' + c);
            if (el) el.className = "py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200";
        });
        const activeBtn = document.getElementById('btn-class-' + className.toLowerCase());
        if (activeBtn) activeBtn.className = "py-1.5 rounded-lg text-xs font-bold bg-[#1E3A8A] text-white";
        updatePassengerSummary();
    }

    function updatePassengerSummary() {
        const total = passengerCounts.adult + passengerCounts.child + passengerCounts.infant;
        document.getElementById('input-passengers').value = total;
        document.getElementById('input-cabin-class').value = selectedCabin;
        document.getElementById('passenger-summary-label').textContent = `${total} Penumpang, ${selectedCabin}`;
    }

    // Close passenger dropdown on outside click
    document.addEventListener('click', (e) => {
        const panel = document.getElementById('passenger-dropdown-panel');
        const btn = document.getElementById('btn-passenger-toggle');
        if (panel && !panel.contains(e.target) && !btn.contains(e.target)) {
            panel.classList.add('hidden');
        }
    });

    // 3. Quick search dari kartu rekomendasi destinasi
    function quickSearchDestination(fromCity, toCity) {
        document.getElementById('input-origin').value = fromCity;
        document.getElementById('input-destination').value = toCity;
        document.getElementById('search-flights-form').submit();
    }

    // 4. Validasi Form Pencarian: Rute asal dan tujuan tidak boleh sama
    document.getElementById('search-flights-form')?.addEventListener('submit', function(e) {
        const fromInput = document.getElementById('input-origin');
        const toInput = document.getElementById('input-destination');
        const fromCode = document.getElementById('input-from-code')?.value.trim();
        const toCode = document.getElementById('input-to-code')?.value.trim();
        const fromVal = fromInput ? fromInput.value.trim() : '';
        const toVal = toInput ? toInput.value.trim() : '';

        const isSame = (fromCode && toCode && fromCode.toUpperCase() === toCode.toUpperCase()) ||
                       (fromVal && toVal && fromVal.toLowerCase() === toVal.toLowerCase());

        if (isSame) {
            e.preventDefault();
            if (typeof showRouteToast === 'function') {
                showRouteToast('Rute tidak valid: Kota keberangkatan dan tujuan tidak boleh sama!', 'error');
            } else {
                alert('Rute tidak valid: Kota keberangkatan dan tujuan tidak boleh sama!');
            }
            if (toInput) {
                toInput.focus();
                toInput.classList.add('ring-2', 'ring-rose-500', 'border-rose-500');
                setTimeout(() => toInput.classList.remove('ring-2', 'ring-rose-500', 'border-rose-500'), 2500);
            }
            return false;
        }
    });
    </script>
</body>
</html>