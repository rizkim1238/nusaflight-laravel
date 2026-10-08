<?php 
// auth loaded 

$flight_id = htmlspecialchars($_GET['flight_id'] ?? 'NF-101');
$airline = htmlspecialchars($_GET['airline'] ?? 'Nusaflight');
$price = intval($_GET['price'] ?? 4250000);
$from = htmlspecialchars($_GET['from'] ?? 'Jakarta (CGK)');
$to = htmlspecialchars($_GET['to'] ?? 'Tokyo (HND)');
$depart = htmlspecialchars($_GET['depart'] ?? date('Y-m-d', strtotime('+3 days')));
$depart_time = htmlspecialchars($_GET['time'] ?? '08:30');
$cabin_class = htmlspecialchars($_GET['class'] ?? 'Ekonomi');

$tax = intval($price * 0.11);
$total_price = $price + $tax;

$from_code = preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK';
$to_code = preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND';
$depart_formatted = date('d F Y', strtotime($depart));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Ringkasan & Detail Penerbangan <?php echo $flight_id; ?> - Nusaflight</title>
    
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
        
        <!-- Breadcrumbs & Back Button -->
        <div class="mb-6 flex items-center justify-between">
            <a href="hasil_pencarian_nusaflight_desktop.php?from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>&depart=<?php echo urlencode($depart); ?>" 
               class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-[#1E3A8A] transition-colors">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Kembali ke Daftar Penerbangan
            </a>
            <span class="text-xs font-bold text-slate-400">Langkah 1 dari 4: Tinjau Rute</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Main Details Column -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- Main Flight Information Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                    <div class="flex justify-between items-start pb-6 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#06BCF9]">DETAIL PENERBANGAN</span>
                            <h2 class="text-2xl font-extrabold text-[#1E3A8A] mt-1"><?php echo $airline; ?> (<?php echo $flight_id; ?>)</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Boeing 787-9 Dreamliner • Kelas <?php echo $cabin_class; ?></p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-100">
                                Penerbangan Langsung
                            </span>
                            <p class="text-xs text-slate-400 mt-2 font-medium">Estimasi 7j 15m</p>
                        </div>
                    </div>

                    <!-- Visual Flight Timeline -->
                    <div class="py-8 space-y-8">
                        
                        <!-- Departure Point -->
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-2xl bg-blue-50 text-[#1E3A8A] flex items-center justify-center font-bold text-sm shrink-0">
                                <span class="material-symbols-outlined text-xl">flight_takeoff</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-baseline">
                                    <span class="text-xl font-black text-[#1E3A8A]"><?php echo $depart_time; ?></span>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest"><?php echo $from_code; ?></span>
                                </div>
                                <h4 class="font-extrabold text-sm text-slate-800"><?php echo $from; ?></h4>
                                <p class="text-xs text-slate-500 mt-0.5"><?php echo $depart_formatted; ?> • Terminal 3 Ultimate</p>
                            </div>
                        </div>

                        <!-- In-Flight Duration Divider -->
                        <div class="ml-5 pl-7 border-l-2 border-dashed border-slate-200 py-2 space-y-2">
                            <div class="p-3 bg-slate-50 rounded-2xl flex items-center justify-between text-xs text-slate-600">
                                <span class="flex items-center gap-2 font-semibold">
                                    <span class="material-symbols-outlined text-base text-[#06BCF9]">schedule</span>
                                    Durasi Terbang: 7 Jam 15 Menit
                                </span>
                                <span class="text-slate-400">Penerbangan Langsung Tanpa Transit</span>
                            </div>
                        </div>

                        <!-- Arrival Point -->
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center font-bold text-sm shrink-0">
                                <span class="material-symbols-outlined text-xl">flight_land</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-baseline">
                                    <span class="text-xl font-black text-[#1E3A8A]">17:45</span>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest"><?php echo $to_code; ?></span>
                                </div>
                                <h4 class="font-extrabold text-sm text-slate-800"><?php echo $to; ?></h4>
                                <p class="text-xs text-slate-500 mt-0.5"><?php echo $depart_formatted; ?> • Terminal Kedatangan Internasional</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Facilities & Inclusions -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                    <h3 class="text-lg font-extrabold text-[#1E3A8A] mb-4">Fasilitas Penerbangan Termasuk</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="p-4 bg-slate-50 rounded-2xl flex flex-col items-center text-center">
                            <span class="material-symbols-outlined text-2xl text-[#06BCF9] mb-2">luggage</span>
                            <span class="text-xs font-bold text-slate-800">Bagasi 30 kg</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Kabin gratis 7 kg</span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl flex flex-col items-center text-center">
                            <span class="material-symbols-outlined text-2xl text-[#06BCF9] mb-2">restaurant</span>
                            <span class="text-xs font-bold text-slate-800">Gourmet Meals</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Makanan & Minuman</span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl flex flex-col items-center text-center">
                            <span class="material-symbols-outlined text-2xl text-[#06BCF9] mb-2">wifi</span>
                            <span class="text-xs font-bold text-slate-800">Wi-Fi Cepat</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Koneksi Di Udara</span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl flex flex-col items-center text-center">
                            <span class="material-symbols-outlined text-2xl text-[#06BCF9] mb-2">power</span>
                            <span class="text-xs font-bold text-slate-800">Stopkontak & USB</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Tiap Baris Kursi</span>
                        </div>
                    </div>
                </div>

                <!-- Policies & Refund Rules -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                    <h3 class="text-lg font-extrabold text-[#1E3A8A] mb-4">Kebijakan Pembatalan & Perubahan</h3>
                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                            <span class="text-slate-600">Pembatalan > 72 jam sebelum terbang</span>
                            <span class="font-bold text-emerald-600">Pengembalian Dana 100% (Refund Penuh)</span>
                        </div>
                        <div class="flex justify-between items-center py-2.5 border-b border-slate-100">
                            <span class="text-slate-600">Pembatalan 24 - 72 jam sebelum terbang</span>
                            <span class="font-bold text-amber-600">Pengembalian Dana 75%</span>
                        </div>
                        <div class="flex justify-between items-center py-2.5">
                            <span class="text-slate-600">Ubah Jadwal (Reschedule)</span>
                            <span class="font-bold text-[#06BCF9]">Bebas Biaya 1x Penggantian</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Price & Booking Action Column -->
            <div class="lg:col-span-4 sticky top-24 space-y-6">
                
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80">
                    <h3 class="text-base font-extrabold text-[#1E3A8A] pb-4 border-b border-slate-100">
                        Rincian Biaya Penerbangan
                    </h3>

                    <div class="space-y-3 py-4 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Tarif Dewasa (x1)</span>
                            <span class="font-bold text-slate-800">Rp <?php echo number_format($price, 0, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Pajak Bandara & Pelayanan (11%)</span>
                            <span class="font-bold text-slate-800">Rp <?php echo number_format($tax, 0, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Biaya Layanan & Bagasi</span>
                            <span class="font-bold text-emerald-600">Gratis (Rp 0)</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-between items-end mb-6">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 block uppercase">TOTAL PEMBAYARAN</span>
                            <span class="text-2xl font-black text-[#1E3A8A] tracking-tight">
                                Rp <?php echo number_format($total_price, 0, ',', '.'); ?>
                            </span>
                        </div>
                        <span class="text-[10px] text-slate-400">Termasuk PPN</span>
                    </div>

                    <!-- Direct Action to Formulir Penumpang -->
                    <div class="space-y-3">
                        <a href="formulir_penumpang_nusaflight_desktop_lengkap.php?flight_id=<?php echo urlencode($flight_id); ?>&airline=<?php echo urlencode($airline); ?>&price=<?php echo $total_price; ?>&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>&depart=<?php echo urlencode($depart); ?>&time=<?php echo urlencode($depart_time); ?>&class=<?php echo urlencode($cabin_class); ?>"
                           class="w-full py-4 bg-[#1E3A8A] hover:bg-[#172554] text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-[#1E3A8A]/25 transition-all hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                            <span>Lanjutkan ke Data Penumpang</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>

                        <button type="button" onclick="saveFlightBookmark()" 
                                id="btn-save-flight"
                                class="w-full py-3 bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-xs rounded-2xl border border-slate-200 transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-base text-slate-500" id="icon-bookmark">bookmark_border</span>
                            <span id="text-bookmark">Simpan Penerbangan Ini</span>
                        </button>
                    </div>

                    <div class="mt-6 p-4 rounded-2xl bg-blue-50/70 border border-blue-100 flex items-start gap-3">
                        <span class="material-symbols-outlined text-[#1E3A8A] text-lg shrink-0 mt-0.5">verified_user</span>
                        <p class="text-[11px] text-slate-600 leading-relaxed font-medium">
                            Jaminan Harga Nusaflight: Tarif ini dijamin tetap aman dan terkunci selama Anda menyelesaikan proses pemesanan.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </main>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

    <script>
    function saveFlightBookmark() {
        const btn = document.getElementById('btn-save-flight');
        const icon = document.getElementById('icon-bookmark');
        const text = document.getElementById('text-bookmark');
        
        icon.textContent = 'bookmark';
        icon.classList.remove('text-slate-500');
        icon.classList.add('text-[#06BCF9]');
        text.textContent = '✓ Tersimpan di Daftar Favorit';
        btn.classList.add('bg-blue-50', 'border-[#06BCF9]');
        
        alert('Penerbangan <?php echo $flight_id; ?> berhasil disimpan ke daftar penerbangan favorit Anda!');
    }
    </script>
</body>
</html>