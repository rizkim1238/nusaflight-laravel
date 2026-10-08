<?php 
// auth loaded 

// Ambil parameter pencarian dari query string
$from = htmlspecialchars($_GET['from'] ?? 'Jakarta (CGK)');
$to = htmlspecialchars($_GET['to'] ?? 'Tokyo (HND)');
$depart = htmlspecialchars($_GET['depart'] ?? date('Y-m-d', strtotime('+3 days')));
$return = htmlspecialchars($_GET['return'] ?? '');
$passengers = htmlspecialchars($_GET['passengers'] ?? '1');
$cabin_class = htmlspecialchars($_GET['cabin_class'] ?? 'Ekonomi');
$trip_type = htmlspecialchars($_GET['trip_type'] ?? 'oneway');

// Format tanggal tampil
$depart_formatted = date('d M Y', strtotime($depart));
$return_formatted = !empty($return) ? date('d M Y', strtotime($return)) : '';

$from_code = preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK';
$to_code = preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND';
$is_same_route = ($from_code === $to_code) || (trim(strtolower($from)) === trim(strtolower($to)));

// Data dummy realistis penerbangan
$flights = [
    [
        'id' => 'NF-101',
        'airline' => 'Nusaflight',
        'airline_class' => 'Executive Boeing 787-9',
        'flight_number' => 'NF-101',
        'from_city' => $from,
        'to_city' => $to,
        'from_code' => preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK',
        'to_code' => preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND',
        'depart_time' => '08:30',
        'arrive_time' => '17:45',
        'duration' => '7j 15m',
        'stops' => 'Langsung',
        'transit_count' => 0,
        'time_category' => 'pagi',
        'baggage' => '30 kg',
        'price' => 4250000,
        'badge' => 'Paling Populer',
        'badge_color' => 'bg-emerald-500'
    ],
    [
        'id' => 'NF-204',
        'airline' => 'Nusaflight',
        'airline_class' => 'Airbus A350-900 Ultra',
        'flight_number' => 'NF-204',
        'from_city' => $from,
        'to_city' => $to,
        'from_code' => preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK',
        'to_code' => preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND',
        'depart_time' => '13:15',
        'arrive_time' => '22:30',
        'duration' => '7j 15m',
        'stops' => 'Langsung',
        'transit_count' => 0,
        'time_category' => 'siang',
        'baggage' => '30 kg',
        'price' => 4600000,
        'badge' => 'Tercepat',
        'badge_color' => 'bg-blue-600'
    ],
    [
        'id' => 'GA-820',
        'airline' => 'Garuda Indonesia',
        'airline_class' => 'Boeing 777-300ER',
        'flight_number' => 'GA-820',
        'from_city' => $from,
        'to_city' => $to,
        'from_code' => preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK',
        'to_code' => preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND',
        'depart_time' => '23:45',
        'arrive_time' => '08:50',
        'duration' => '7j 05m',
        'stops' => 'Langsung',
        'transit_count' => 0,
        'time_category' => 'malam',
        'baggage' => '35 kg',
        'price' => 5120000,
        'badge' => 'Penerbangan Malam',
        'badge_color' => 'bg-indigo-600'
    ],
    [
        'id' => 'SQ-951',
        'airline' => 'Singapore Airlines',
        'airline_class' => 'Airbus A350 via SIN',
        'flight_number' => 'SQ-951',
        'from_city' => $from,
        'to_city' => $to,
        'from_code' => preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK',
        'to_code' => preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND',
        'depart_time' => '06:00',
        'arrive_time' => '16:30',
        'duration' => '8j 30m',
        'stops' => '1 Transit (SIN 1j 45m)',
        'transit_count' => 1,
        'time_category' => 'pagi',
        'baggage' => '30 kg',
        'price' => 3890000,
        'badge' => 'Tarif Termurah',
        'badge_color' => 'bg-amber-500'
    ],
    [
        'id' => 'NF-505',
        'airline' => 'Nusaflight',
        'airline_class' => 'Executive Boeing 737 MAX 9',
        'flight_number' => 'NF-505',
        'from_city' => $from,
        'to_city' => $to,
        'from_code' => preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK',
        'to_code' => preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND',
        'depart_time' => '18:20',
        'arrive_time' => '03:40',
        'duration' => '7j 20m',
        'stops' => 'Langsung',
        'transit_count' => 0,
        'time_category' => 'sore',
        'baggage' => '30 kg',
        'price' => 4400000,
        'badge' => 'Layanan Prioritas',
        'badge_color' => 'bg-[#06BCF9]'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Jadwal Penerbangan <?php echo $from; ?> ke <?php echo $to; ?> - Nusaflight</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#1E3A8A",
                        secondary: "#06BCF9"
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
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Universal Consistent Navbar -->
    @include('components.navbar')

    <!-- Main Content -->
    <main class="flex-grow pt-24 pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <?php if ($is_same_route): ?>
        <!-- Alert Banner Rute Sama -->
        <div class="bg-amber-50 border-2 border-amber-200 rounded-3xl p-5 sm:p-6 mb-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-amber-950 shadow-sm animate-in fade-in">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-bold text-2xl shrink-0 shadow-sm">
                    <span class="material-symbols-outlined">warning</span>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-amber-950">Rute Tidak Valid: Kota Asal dan Tujuan Sama</h3>
                    <p class="text-xs text-amber-800 mt-0.5">Penerbangan tidak dapat berangkat dan mendarat di bandara yang sama (<b><?php echo $from; ?></b>). Silakan tentukan kota tujuan yang berbeda.</p>
                </div>
            </div>
            <button type="button" onclick="toggleEditSearchDrawer()" class="px-5 py-2.5 bg-[#1E3A8A] hover:bg-[#172554] text-white rounded-xl text-xs font-bold shadow-md transition-all shrink-0">
                Ubah Rute Sekarang
            </button>
        </div>
        <?php endif; ?>

        <!-- Search Summary Header Card -->
        <section class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80 mb-8">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-[#06BCF9] mb-1">
                        <span class="material-symbols-outlined text-sm">flight_takeoff</span>
                        HASIL PENCARIAN PENERBANGAN
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1E3A8A] tracking-tight">
                        <?php echo $from; ?> <span class="text-slate-400 font-light mx-2">→</span> <?php echo $to; ?>
                    </h1>
                    <div class="flex flex-wrap items-center gap-3 mt-2 text-xs sm:text-sm font-semibold text-slate-500">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-base text-[#1E3A8A]">calendar_today</span>
                            <?php echo $depart_formatted; ?>
                            <?php if (!empty($return_formatted)): ?> - <?php echo $return_formatted; ?> (PP)<?php endif; ?>
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-base text-[#1E3A8A]">person</span>
                            <?php echo $passengers; ?> Penumpang
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-base text-[#1E3A8A]">airline_seat_recline_extra</span>
                            Kelas <?php echo $cabin_class; ?>
                        </span>
                    </div>
                </div>

                <!-- Ubah Pencarian Button -->
                <button type="button" onclick="toggleEditSearchDrawer()" 
                        class="px-5 py-3 rounded-2xl bg-blue-50 text-[#1E3A8A] hover:bg-[#1E3A8A] hover:text-white font-bold text-sm flex items-center gap-2 border border-blue-100 transition-all shadow-sm">
                    <span class="material-symbols-outlined text-base">edit</span>
                    <span>Ubah Pencarian</span>
                </button>
            </div>

            <!-- Edit Search Form (Collapsible) -->
            <div id="edit-search-drawer" class="hidden mt-6 pt-6 border-t border-slate-100">
                <form action="hasil_pencarian_nusaflight_desktop.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">DARI</label>
                        <input type="text" name="from" data-airport-input="true" value="<?php echo $from; ?>" required 
                               class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">KE</label>
                        <input type="text" name="to" data-airport-input="true" value="<?php echo $to; ?>" required 
                               class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">TANGGAL PERGI</label>
                        <input type="date" name="depart" value="<?php echo $depart; ?>" required 
                               class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full h-12 bg-[#1E3A8A] hover:bg-[#172554] text-white rounded-xl font-bold text-xs shadow-md transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-base">search</span>
                            Perbarui Hasil
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Main Layout: Sidebar Filter & Flights List -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Sidebar Filter -->
            <aside class="lg:col-span-4 xl:col-span-3 bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80 space-y-6">
                <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                    <h3 class="font-bold text-sm text-[#1E3A8A] uppercase tracking-wider flex items-center gap-2">
                        <span class="material-symbols-outlined text-base">filter_list</span>
                        Saring Penerbangan
                    </h3>
                    <button type="button" onclick="resetFilters()" class="text-xs font-semibold text-[#06BCF9] hover:underline">Reset</button>
                </div>

                <!-- Transit Filter -->
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Jumlah Transit</h4>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 cursor-pointer text-xs font-semibold text-slate-600 hover:text-slate-900">
                            <input type="checkbox" id="filter-direct" checked onchange="applyFilters()" class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                            <span>Penerbangan Langsung</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer text-xs font-semibold text-slate-600 hover:text-slate-900">
                            <input type="checkbox" id="filter-transit" checked onchange="applyFilters()" class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                            <span>1 Transit</span>
                        </label>
                    </div>
                </div>

                <!-- Airline Filter -->
                <div class="space-y-3 pt-3 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Maskapai</h4>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 cursor-pointer text-xs font-semibold text-slate-600 hover:text-slate-900">
                            <input type="checkbox" name="airline-filter" value="Nusaflight" checked onchange="applyFilters()" class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                            <span>Nusaflight</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer text-xs font-semibold text-slate-600 hover:text-slate-900">
                            <input type="checkbox" name="airline-filter" value="Garuda Indonesia" checked onchange="applyFilters()" class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                            <span>Garuda Indonesia</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer text-xs font-semibold text-slate-600 hover:text-slate-900">
                            <input type="checkbox" name="airline-filter" value="Singapore Airlines" checked onchange="applyFilters()" class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                            <span>Singapore Airlines</span>
                        </label>
                    </div>
                </div>

                <!-- Waktu Keberangkatan Filter -->
                <div class="space-y-3 pt-3 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Waktu Terbang</h4>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="toggleTimeFilter('pagi')" id="time-pagi" class="time-btn p-2 rounded-xl border border-slate-200 text-slate-600 hover:border-[#1E3A8A] text-center transition-all">
                            <span class="block text-[11px] font-bold">Pagi</span>
                            <span class="block text-[10px] text-slate-400">00:00 - 12:00</span>
                        </button>
                        <button type="button" onclick="toggleTimeFilter('siang')" id="time-siang" class="time-btn p-2 rounded-xl border border-slate-200 text-slate-600 hover:border-[#1E3A8A] text-center transition-all">
                            <span class="block text-[11px] font-bold">Siang</span>
                            <span class="block text-[10px] text-slate-400">12:00 - 18:00</span>
                        </button>
                        <button type="button" onclick="toggleTimeFilter('sore')" id="time-sore" class="time-btn p-2 rounded-xl border border-slate-200 text-slate-600 hover:border-[#1E3A8A] text-center transition-all">
                            <span class="block text-[11px] font-bold">Sore</span>
                            <span class="block text-[10px] text-slate-400">18:00 - 21:00</span>
                        </button>
                        <button type="button" onclick="toggleTimeFilter('malam')" id="time-malam" class="time-btn p-2 rounded-xl border border-slate-200 text-slate-600 hover:border-[#1E3A8A] text-center transition-all">
                            <span class="block text-[11px] font-bold">Malam</span>
                            <span class="block text-[10px] text-slate-400">21:00 - 24:00</span>
                        </button>
                    </div>
                </div>

                <!-- Fasilitas Termasuk -->
                <div class="space-y-2 pt-3 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Fasilitas Termasuk</h4>
                    <p class="text-[11px] text-slate-500 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-emerald-600">check_circle</span>
                        Bagasi Kabin 7 kg Gratis
                    </p>
                    <p class="text-[11px] text-slate-500 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-emerald-600">check_circle</span>
                        Bagasi Terdaftar 30-35 kg
                    </p>
                    <p class="text-[11px] text-slate-500 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-emerald-600">check_circle</span>
                        Makanan & Minuman Panas
                    </p>
                </div>
            </aside>

            <!-- Flight Results List -->
            <section class="lg:col-span-8 xl:col-span-9 space-y-4">
                
                <!-- Sort Bar Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-4 rounded-2xl border border-slate-200/80 gap-3">
                    <span id="flight-count-label" class="text-xs font-bold text-[#1E3A8A]">
                        Menampilkan <?php echo count($flights); ?> Penerbangan Terbaik
                    </span>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-slate-400 font-semibold">Urutkan:</span>
                        <select id="sort-select" onchange="applySort()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-700 focus:outline-none focus:border-[#1E3A8A]">
                            <option value="cheap">Harga Termurah</option>
                            <option value="fast">Durasi Tercepat</option>
                            <option value="early">Keberangkatan Terawal</option>
                        </select>
                    </div>
                </div>

                <!-- Flight Cards Container -->
                <div id="flights-container" class="space-y-4">
                    <?php if ($is_same_route): ?>
                        <div class="bg-white rounded-3xl p-10 sm:p-14 text-center border border-slate-200/80 shadow-sm space-y-4">
                            <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center mx-auto shadow-sm">
                                <span class="material-symbols-outlined text-3xl">wrong_location</span>
                            </div>
                            <div class="max-w-md mx-auto">
                                <h3 class="text-xl font-extrabold text-slate-800">Tidak Ada Penerbangan Untuk Rute Yang Sama</h3>
                                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                                    Kota keberangkatan dan tujuan tidak boleh sama (<b><?php echo $from; ?></b>). Silakan pilih destinasi lain untuk melihat pilihan tiket penerbangan.
                                </p>
                            </div>
                            <button type="button" onclick="toggleEditSearchDrawer()" 
                                    class="px-6 py-3 bg-[#1E3A8A] hover:bg-[#172554] text-white rounded-xl font-bold text-xs shadow-md transition-all inline-flex items-center gap-2">
                                <span class="material-symbols-outlined text-base">edit</span>
                                <span>Pilih Destinasi Lain Sekarang</span>
                            </button>
                        </div>
                    <?php else: ?>
                    <?php foreach ($flights as $f): ?>
                        <div class="flight-card bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/80 relative group"
                             data-airline="<?php echo $f['airline']; ?>"
                             data-price="<?php echo $f['price']; ?>"
                             data-depart-time="<?php echo $f['depart_time']; ?>"
                             data-transit="<?php echo $f['transit_count']; ?>"
                             data-time-category="<?php echo $f['time_category']; ?>">
                            
                            <!-- Highlight Badge -->
                            <div class="flex justify-between items-center mb-4">
                                <span class="px-3 py-1 rounded-full text-[11px] font-black text-white shadow-sm <?php echo $f['badge_color']; ?>">
                                    <?php echo $f['badge']; ?>
                                </span>
                                <span class="text-xs font-semibold text-slate-400">
                                    <?php echo $f['airline_class']; ?>
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                                
                                <!-- Airline Info -->
                                <div class="md:col-span-3 flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#1E3A8A] to-[#06BCF9] text-white flex items-center justify-center font-bold text-lg shadow-md shrink-0">
                                        <span class="material-symbols-outlined text-2xl">flight</span>
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-sm text-slate-800 leading-tight"><?php echo $f['airline']; ?></h4>
                                        <p class="text-xs font-bold text-[#06BCF9] mt-0.5"><?php echo $f['flight_number']; ?></p>
                                    </div>
                                </div>

                                <!-- Schedule Timeline -->
                                <div class="md:col-span-5 flex items-center justify-between gap-3">
                                    <!-- Depart -->
                                    <div class="text-center">
                                        <span class="block text-2xl font-black text-[#1E3A8A]"><?php echo $f['depart_time']; ?></span>
                                        <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest"><?php echo $f['from_code']; ?></span>
                                    </div>

                                    <!-- Duration & Line -->
                                    <div class="flex-1 px-3 text-center">
                                        <span class="text-[11px] font-bold text-slate-400 block"><?php echo $f['duration']; ?></span>
                                        <div class="relative flex items-center justify-center my-1">
                                            <div class="w-full h-0.5 bg-slate-200"></div>
                                            <span class="material-symbols-outlined text-xs text-[#06BCF9] bg-white px-1">flight</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-emerald-600 block"><?php echo $f['stops']; ?></span>
                                    </div>

                                    <!-- Arrive -->
                                    <div class="text-center">
                                        <span class="block text-2xl font-black text-[#1E3A8A]"><?php echo $f['arrive_time']; ?></span>
                                        <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest"><?php echo $f['to_code']; ?></span>
                                    </div>
                                </div>

                                <!-- Price & Action -->
                                <div class="md:col-span-4 flex md:flex-col items-center md:items-end justify-between pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                                    <div class="text-left md:text-right">
                                        <span class="text-[11px] text-slate-400 block">Tarif per penumpang</span>
                                        <span class="text-2xl font-black text-[#1E3A8A] tracking-tight">
                                            Rp <?php echo number_format($f['price'], 0, ',', '.'); ?>
                                        </span>
                                    </div>

                                    <!-- Action Button linking to detail_perjalanan -->
                                    <a href="detail_perjalanan_nusaflight_desktop_lengkap.php?flight_id=<?php echo urlencode($f['id']); ?>&airline=<?php echo urlencode($f['airline']); ?>&price=<?php echo $f['price']; ?>&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>&depart=<?php echo urlencode($depart); ?>&time=<?php echo urlencode($f['depart_time']); ?>&class=<?php echo urlencode($cabin_class); ?>"
                                       class="mt-2 px-6 py-3 bg-[#1E3A8A] hover:bg-[#172554] text-white font-extrabold text-xs rounded-xl shadow-md shadow-[#1E3A8A]/20 transition-all hover:scale-105 active:scale-95 flex items-center gap-1.5">
                                        <span>Pilih Penerbangan</span>
                                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                    </a>
                                </div>

                            </div>

                            <!-- Footer Card Amenities -->
                            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-500">
                                <div class="flex items-center gap-4">
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm text-[#06BCF9]">luggage</span>
                                        Bagasi <?php echo $f['baggage']; ?>
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm text-[#06BCF9]">restaurant</span>
                                        Termasuk Makanan
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm text-[#06BCF9]">wifi</span>
                                        Wi-Fi Tersedia
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-[#1E3A8A] mt-1 sm:mt-0">Tiket Elektronik Langsung Terbit</span>
                            </div>

                        </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </section>
        </div>

    </main>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

    <!-- Reusable Airport Picker Script -->
    <script src="/components/airport_picker.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        initAirportPicker();

        <?php if ($is_same_route): ?>
        // Otomatis buka form drawer jika rute yang dicari sebelumnya sama
        const drawer = document.getElementById('edit-search-drawer');
        if (drawer) drawer.classList.remove('hidden');
        <?php endif; ?>

        // Validasi form ubah pencarian
        document.querySelector('#edit-search-drawer form')?.addEventListener('submit', function(e) {
            const fromVal = this.querySelector('input[name="from"]')?.value.trim();
            const toVal = this.querySelector('input[name="to"]')?.value.trim();
            if (fromVal && toVal && fromVal.toLowerCase() === toVal.toLowerCase()) {
                e.preventDefault();
                if (typeof showRouteToast === 'function') {
                    showRouteToast('Rute tidak valid: Kota keberangkatan dan tujuan tidak boleh sama!', 'error');
                } else {
                    alert('Kota keberangkatan dan tujuan tidak boleh sama!');
                }
                return false;
            }
        });
    });

    function toggleEditSearchDrawer() {
        document.getElementById('edit-search-drawer').classList.toggle('hidden');
    }

    let activeTimeCategory = null;

    function toggleTimeFilter(cat) {
        if (activeTimeCategory === cat) {
            activeTimeCategory = null;
            document.getElementById('time-' + cat).classList.remove('bg-[#1E3A8A]', 'text-white');
            document.getElementById('time-' + cat).classList.add('text-slate-600');
        } else {
            document.querySelectorAll('.time-btn').forEach(btn => {
                btn.classList.remove('bg-[#1E3A8A]', 'text-white');
                btn.classList.add('text-slate-600');
            });
            activeTimeCategory = cat;
            document.getElementById('time-' + cat).classList.add('bg-[#1E3A8A]', 'text-white');
            document.getElementById('time-' + cat).classList.remove('text-slate-600');
        }
        applyFilters();
    }

    function applyFilters() {
        const allowDirect = document.getElementById('filter-direct').checked;
        const allowTransit = document.getElementById('filter-transit').checked;
        const checkedAirlines = Array.from(document.querySelectorAll('input[name="airline-filter"]:checked')).map(cb => cb.value);

        const cards = document.querySelectorAll('.flight-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const airline = card.dataset.airline;
            const transit = parseInt(card.dataset.transit);
            const timeCat = card.dataset.timeCategory;

            const matchAirline = checkedAirlines.includes(airline);
            const matchTransit = (transit === 0 && allowDirect) || (transit > 0 && allowTransit);
            const matchTime = !activeTimeCategory || timeCat === activeTimeCategory;

            if (matchAirline && matchTransit && matchTime) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('flight-count-label').textContent = `Menampilkan ${visibleCount} Penerbangan Terbaik`;
    }

    function resetFilters() {
        document.getElementById('filter-direct').checked = true;
        document.getElementById('filter-transit').checked = true;
        document.querySelectorAll('input[name="airline-filter"]').forEach(cb => cb.checked = true);
        document.querySelectorAll('.time-btn').forEach(btn => {
            btn.classList.remove('bg-[#1E3A8A]', 'text-white');
            btn.classList.add('text-slate-600');
        });
        activeTimeCategory = null;
        applyFilters();
    }

    function applySort() {
        const sortType = document.getElementById('sort-select').value;
        const container = document.getElementById('flights-container');
        const cards = Array.from(container.querySelectorAll('.flight-card'));

        cards.sort((a, b) => {
            if (sortType === 'cheap') {
                return parseInt(a.dataset.price) - parseInt(b.dataset.price);
            } else if (sortType === 'early') {
                return a.dataset.departTime.localeCompare(b.dataset.departTime);
            } else if (sortType === 'fast') {
                return parseInt(a.dataset.transit) - parseInt(b.dataset.transit);
            }
            return 0;
        });

        cards.forEach(c => container.appendChild(c));
    }
    </script>
</body>
</html>