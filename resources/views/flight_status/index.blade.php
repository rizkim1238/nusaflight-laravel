<?php 
// auth loaded 

// Data status penerbangan langsung
$live_flights = [
    [
        'flight_number' => 'NF-101',
        'airline' => 'Nusaflight',
        'aircraft' => 'Boeing 787-9 Dreamliner',
        'route' => 'Jakarta (CGK) → Tokyo (HND)',
        'depart_airport' => 'CGK - Terminal 3',
        'arrive_airport' => 'HND - Terminal Int.',
        'scheduled_depart' => '08:30 WIB',
        'actual_depart' => '08:32 WIB',
        'scheduled_arrive' => '17:45 JST',
        'estimated_arrive' => '17:40 JST',
        'status' => 'Mengudara',
        'status_color' => 'bg-blue-600 text-white',
        'gate' => '14B',
        'carousel' => 'B5',
        'altitude' => '38,000 kaki',
        'speed' => '895 km/jam'
    ],
    [
        'flight_number' => 'NF-204',
        'airline' => 'Nusaflight',
        'aircraft' => 'Airbus A350-900 Ultra',
        'route' => 'Jakarta (CGK) → Denpasar / Bali (DPS)',
        'depart_airport' => 'CGK - Terminal 3',
        'arrive_airport' => 'DPS - Terminal Domestik',
        'scheduled_depart' => '11:15 WIB',
        'actual_depart' => '11:15 WIB',
        'scheduled_arrive' => '14:05 WITA',
        'estimated_arrive' => '14:00 WITA',
        'status' => 'Boarding',
        'status_color' => 'bg-emerald-600 text-white',
        'gate' => '08A',
        'carousel' => 'A2',
        'altitude' => 'Di Darat (Pintu Terbuka)',
        'speed' => '0 km/jam'
    ],
    [
        'flight_number' => 'NF-318',
        'airline' => 'Nusaflight',
        'aircraft' => 'Boeing 737 MAX 9',
        'route' => 'Surabaya (SUB) → Singapura (SIN)',
        'depart_airport' => 'SUB - Terminal 2',
        'arrive_airport' => 'SIN - Terminal 4',
        'scheduled_depart' => '07:00 WIB',
        'actual_depart' => '07:05 WIB',
        'scheduled_arrive' => '10:20 SGT',
        'estimated_arrive' => '10:15 SGT',
        'status' => 'Mendarat',
        'status_color' => 'bg-slate-700 text-white',
        'gate' => 'G12',
        'carousel' => 'C4',
        'altitude' => 'Telah Mendarat',
        'speed' => 'Taxiing'
    ],
    [
        'flight_number' => 'GA-820',
        'airline' => 'Garuda Indonesia',
        'aircraft' => 'Boeing 777-300ER',
        'route' => 'Jakarta (CGK) → Tokyo (HND)',
        'depart_airport' => 'CGK - Terminal 3',
        'arrive_airport' => 'HND - Terminal Int.',
        'scheduled_depart' => '23:45 WIB',
        'actual_depart' => 'Belum Berangkat',
        'scheduled_arrive' => '08:50 JST',
        'estimated_arrive' => '08:50 JST',
        'status' => 'Tepat Waktu',
        'status_color' => 'bg-[#06BCF9] text-slate-950',
        'gate' => '12B',
        'carousel' => 'B3',
        'altitude' => 'Dijadwalkan',
        'speed' => '-'
    ],
    [
        'flight_number' => 'SQ-951',
        'airline' => 'Singapore Airlines',
        'aircraft' => 'Airbus A350',
        'route' => 'Jakarta (CGK) → Singapura (SIN)',
        'depart_airport' => 'CGK - Terminal 3',
        'arrive_airport' => 'SIN - Terminal 3',
        'scheduled_depart' => '06:00 WIB',
        'actual_depart' => '06:25 WIB',
        'scheduled_arrive' => '08:50 SGT',
        'estimated_arrive' => '09:10 SGT',
        'status' => 'Mendarat',
        'status_color' => 'bg-slate-700 text-white',
        'gate' => 'B7',
        'carousel' => 'T3-02',
        'altitude' => 'Telah Mendarat',
        'speed' => '-'
    ],
    [
        'flight_number' => 'NF-505',
        'airline' => 'Nusaflight',
        'aircraft' => 'Boeing 737 MAX 9',
        'route' => 'Medan (KNO) → Jakarta (CGK)',
        'depart_airport' => 'KNO - Terminal 1',
        'arrive_airport' => 'CGK - Terminal 3',
        'scheduled_depart' => '14:20 WIB',
        'actual_depart' => '14:45 WIB',
        'scheduled_arrive' => '16:40 WIB',
        'estimated_arrive' => '17:05 WIB',
        'status' => 'Delay 25m',
        'status_color' => 'bg-amber-500 text-white',
        'gate' => '04',
        'carousel' => 'A1',
        'altitude' => 'Dalam Persiapan',
        'speed' => '-'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Status Penerbangan Real-Time - Nusaflight</title>
    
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

    <main class="flex-grow pt-24 pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <!-- Header Hero Banner -->
        <div class="relative bg-gradient-to-r from-[#1E3A8A] via-[#1E3A8A] to-[#172554] rounded-3xl p-8 sm:p-12 text-white shadow-xl overflow-hidden mb-10">
            <div class="relative z-10 max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-[#06BCF9] text-xs font-bold tracking-widest uppercase mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    RADAR AKTIF • LIVE TRACKING
                </span>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">Pantau Status Penerbangan</h1>
                <p class="text-white/80 text-sm mt-2 leading-relaxed">
                    Informasi pelacakan real-time jadwal keberangkatan, kedatangan, nomor gate, dan status cuaca terkini armada Nusaflight.
                </p>
            </div>
            <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none -mr-10 -mb-10">
                <span class="material-symbols-outlined text-[280px]">radar</span>
            </div>
        </div>

        <!-- Search Bar & Filters Section -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80 mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <!-- Search Input -->
                <div class="relative w-full sm:w-96">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                    <input type="text" id="flight-search-input" oninput="filterFlightStatus()" placeholder="Cari nomor penerbangan atau rute (misal: NF-101, Tokyo)..." 
                           class="w-full h-12 pl-11 pr-4 rounded-2xl border border-slate-200 text-xs font-bold text-slate-800 placeholder:text-slate-400 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                </div>

                <!-- Status Tabs Filter -->
                <div class="flex flex-wrap items-center gap-1.5 p-1 bg-slate-100 rounded-2xl text-xs font-bold w-full sm:w-auto">
                    <button type="button" onclick="setStatusFilter('all')" id="btn-status-all" class="px-3.5 py-2 rounded-xl bg-[#1E3A8A] text-white">Semua</button>
                    <button type="button" onclick="setStatusFilter('Mengudara')" id="btn-status-air" class="px-3.5 py-2 rounded-xl text-slate-600 hover:text-[#1E3A8A]">Mengudara</button>
                    <button type="button" onclick="setStatusFilter('Boarding')" id="btn-status-board" class="px-3.5 py-2 rounded-xl text-slate-600 hover:text-[#1E3A8A]">Boarding</button>
                    <button type="button" onclick="setStatusFilter('Tepat Waktu')" id="btn-status-time" class="px-3.5 py-2 rounded-xl text-slate-600 hover:text-[#1E3A8A]">Tepat Waktu</button>
                    <button type="button" onclick="setStatusFilter('Mendarat')" id="btn-status-land" class="px-3.5 py-2 rounded-xl text-slate-600 hover:text-[#1E3A8A]">Mendarat</button>
                </div>
            </div>

            <!-- Flight Status Cards Grid -->
            <div id="flight-status-list" class="space-y-4">
                <?php foreach ($live_flights as $flight): ?>
                    <div class="status-row bg-slate-50 hover:bg-blue-50/40 p-5 rounded-2xl border border-slate-200/80 transition-all flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                         data-number="<?php echo strtolower($flight['flight_number']); ?>"
                         data-route="<?php echo strtolower($flight['route']); ?>"
                         data-status="<?php echo $flight['status']; ?>">
                        
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[#1E3A8A] shadow-sm shrink-0">
                                <span class="material-symbols-outlined text-2xl">flight</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-extrabold text-sm text-[#1E3A8A]"><?php echo $flight['flight_number']; ?></h3>
                                    <span class="text-xs font-semibold text-slate-500">• <?php echo $flight['airline']; ?></span>
                                </div>
                                <p class="text-xs font-bold text-slate-800 mt-0.5"><?php echo $flight['route']; ?></p>
                                <span class="text-[10px] text-slate-400"><?php echo $flight['aircraft']; ?></span>
                            </div>
                        </div>

                        <!-- Schedule & Gate -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">JADWAL BERANGKAT</span>
                                <span class="font-extrabold text-slate-700"><?php echo $flight['scheduled_depart']; ?></span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">ESTIMASI TIBA</span>
                                <span class="font-extrabold text-slate-700"><?php echo $flight['estimated_arrive']; ?></span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">GATE / BAGASI</span>
                                <span class="font-extrabold text-slate-700"><?php echo $flight['gate']; ?> / Carousel <?php echo $flight['carousel']; ?></span>
                            </div>
                        </div>

                        <!-- Status Badge & Detail Button -->
                        <div class="flex items-center gap-3 w-full lg:w-auto justify-between lg:justify-end">
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold shadow-sm <?php echo $flight['status_color']; ?>">
                                <?php echo $flight['status']; ?>
                            </span>

                            <button type="button" 
                                    onclick="showFlightDetailModal(<?php echo htmlspecialchars(json_encode($flight)); ?>)"
                                    class="px-4 py-2 bg-white hover:bg-slate-100 text-[#1E3A8A] border border-slate-200 font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                                <span>Radar & Detail</span>
                            </button>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

        </div>

    </main>

    <!-- Flight Live Detail Radar Modal -->
    <div id="flight-detail-modal" class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 text-slate-800 space-y-6">
            <div class="flex justify-between items-start pb-4 border-b border-slate-100">
                <div>
                    <span class="text-[10px] font-bold text-[#06BCF9] uppercase tracking-widest block">TELEMETRI PENERBANGAN REAL-TIME</span>
                    <h3 id="modal-flight-title" class="text-xl font-black text-[#1E3A8A] mt-0.5">NF-101</h3>
                    <p id="modal-flight-route" class="text-xs text-slate-500 font-bold mt-0.5">Jakarta (CGK) → Tokyo (HND)</p>
                </div>
                <button type="button" onclick="closeFlightDetailModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
            </div>

            <!-- Telemetry Stats -->
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-[10px] text-slate-400 font-bold block uppercase">KETINGGIAN TERBANG</span>
                    <span id="modal-altitude" class="text-sm font-black text-[#1E3A8A]">38,000 kaki</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-[10px] text-slate-400 font-bold block uppercase">KECEPATAN UDARA</span>
                    <span id="modal-speed" class="text-sm font-black text-[#1E3A8A]">895 km/jam</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-[10px] text-slate-400 font-bold block uppercase">BANDARA ASAL</span>
                    <span id="modal-origin" class="text-xs font-extrabold text-slate-700">CGK Terminal 3</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-[10px] text-slate-400 font-bold block uppercase">BANDARA TUJUAN</span>
                    <span id="modal-dest" class="text-xs font-extrabold text-slate-700">HND Terminal Int.</span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100 flex items-center gap-3">
                <span class="material-symbols-outlined text-[#1E3A8A] text-2xl">cloud_sync</span>
                <div class="text-xs text-slate-600">
                    <p class="font-bold text-slate-800">Kondisi Cuaca Rute: Cerah Berawan</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Tidak ada turbulensi dilaporkan pada rute penerbangan saat ini.</p>
                </div>
            </div>

            <button type="button" onclick="closeFlightDetailModal()" class="w-full py-3 bg-[#1E3A8A] text-white font-bold rounded-2xl text-xs shadow-md">
                Tutup Jendela Radar
            </button>
        </div>
    </div>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

    <script>
    let activeFilterStatus = 'all';

    function setStatusFilter(status) {
        activeFilterStatus = status;
        const btnMap = {
            'all': 'btn-status-all',
            'Mengudara': 'btn-status-air',
            'Boarding': 'btn-status-board',
            'Tepat Waktu': 'btn-status-time',
            'Mendarat': 'btn-status-land'
        };

        Object.values(btnMap).forEach(id => {
            const el = document.getElementById(id);
            if (el) el.className = "px-3.5 py-2 rounded-xl text-slate-600 hover:text-[#1E3A8A]";
        });

        const activeBtn = document.getElementById(btnMap[status] || 'btn-status-all');
        if (activeBtn) activeBtn.className = "px-3.5 py-2 rounded-xl bg-[#1E3A8A] text-white";

        filterFlightStatus();
    }

    function filterFlightStatus() {
        const query = document.getElementById('flight-search-input').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.status-row');

        rows.forEach(row => {
            const num = row.dataset.number;
            const route = row.dataset.route;
            const status = row.dataset.status;

            const matchQuery = !query || num.includes(query) || route.includes(query);
            const matchStatus = activeFilterStatus === 'all' || status.includes(activeFilterStatus);

            if (matchQuery && matchStatus) {
                row.style.display = 'flex';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function showFlightDetailModal(f) {
        document.getElementById('modal-flight-title').textContent = `${f.flight_number} • ${f.aircraft}`;
        document.getElementById('modal-flight-route').textContent = f.route;
        document.getElementById('modal-altitude').textContent = f.altitude;
        document.getElementById('modal-speed').textContent = f.speed;
        document.getElementById('modal-origin').textContent = f.depart_airport;
        document.getElementById('modal-dest').textContent = f.arrive_airport;
        document.getElementById('flight-detail-modal').classList.remove('hidden');
    }

    function closeFlightDetailModal() {
        document.getElementById('flight-detail-modal').classList.add('hidden');
    }
    </script>
</body>
</html>