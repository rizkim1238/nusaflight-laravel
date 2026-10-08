<?php 
// auth loaded 

$pnr = htmlspecialchars($_GET['pnr'] ?? ($_POST['pnr'] ?? ''));
$lastname = htmlspecialchars($_GET['lastname'] ?? ($_POST['lastname'] ?? ''));
$is_checked_in = (!empty($pnr) && (isset($_POST['pnr']) || isset($_GET['pnr'])));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Check-in Mandiri Online - Nusaflight</title>
    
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

    <main class="flex-grow pt-24 pb-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <!-- Header -->
        <div class="text-center mb-10 max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-widest text-[#06BCF9]">LAYANAN MANDIRI 24 JAM</span>
            <h1 class="text-3xl sm:text-5xl font-black text-[#1E3A8A] mt-2 tracking-tight">Check-in Online Nusaflight</h1>
            <p class="text-sm text-slate-500 mt-2">
                Hindari antrean di bandara. Lakukan check-in mandiri 48 jam hingga 2 jam sebelum keberangkatan dan dapatkan boarding pass Anda secara instan.
            </p>
        </div>

        <?php if ($is_checked_in): ?>
            <!-- Result: Boarding Pass Generated -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80 mb-8">
                <div class="flex items-center gap-3 p-4 bg-emerald-50 rounded-2xl border border-emerald-200 mb-6 text-emerald-800">
                    <span class="material-symbols-outlined text-2xl text-emerald-600">verified</span>
                    <div>
                        <h3 class="font-extrabold text-sm">Check-in Mandiri Berhasil!</h3>
                        <p class="text-xs text-emerald-700">Boarding pass resmi Anda telah aktif. Silakan unduh atau simpan di perangkat ponsel Anda.</p>
                    </div>
                </div>

                <!-- Digital Boarding Pass Display -->
                <div class="rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                    <div class="bg-[#1E3A8A] p-4 text-white flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined">flight_takeoff</span>
                            <span class="font-black text-sm">NUSAFLIGHT BOARDING PASS</span>
                        </div>
                        <span class="text-xs font-mono bg-white/20 px-2 py-0.5 rounded-lg">PNR: <?php echo htmlspecialchars($pnr); ?></span>
                    </div>

                    <div class="p-6 bg-slate-50 space-y-6">
                        <div class="flex justify-between items-center border-b border-slate-200 pb-4">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">PENUMPANG</span>
                                <span class="font-black text-base text-slate-800"><?php echo !empty($lastname) ? 'Budi ' . htmlspecialchars($lastname) : 'Budi Santoso'; ?></span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">PENERBANGAN</span>
                                <span class="font-black text-base text-[#1E3A8A]">NF-101 (Boeing 787-9)</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">RUTE</span>
                                <span class="font-black text-slate-800">CGK → HND</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">KURSI</span>
                                <span class="font-black text-[#1E3A8A] text-sm">3A (Bisnis)</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">GATE</span>
                                <span class="font-black text-slate-800">Gate 14B</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase block">BOARDING</span>
                                <span class="font-black text-emerald-600">07:45 WIB</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-4xl text-slate-800">qr_code_2</span>
                                <span class="text-xs text-slate-500 font-medium">Tunjukkan kode QR ini langsung di gate keberangkatan bandara.</span>
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto">
                                <button type="button" onclick="window.print()" class="flex-1 sm:flex-initial px-5 py-2.5 bg-[#1E3A8A] hover:bg-[#172554] text-white rounded-xl font-bold text-xs shadow-md transition-all flex items-center justify-center gap-1.5">
                                    <span class="material-symbols-outlined text-base">download</span>
                                    <span>Unduh Boarding Pass</span>
                                </button>
                                <a href="check_in_nusaflight_clean.php" class="px-4 py-2.5 bg-white text-slate-600 rounded-xl font-bold text-xs border border-slate-200 hover:bg-slate-100 flex items-center justify-center">
                                    Cari Lainnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Form Check-in -->
            <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-slate-200/80 mb-8">
                <form action="check_in_nusaflight_clean.php" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">
                                KODE RESERVASI (PNR)
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">confirmation_number</span>
                                <input type="text" name="pnr" required placeholder="Contoh: NF-89240 atau AL-98234" 
                                       value="<?php echo htmlspecialchars($pnr); ?>"
                                       class="w-full h-14 pl-11 pr-4 rounded-2xl border border-slate-200 font-black text-sm uppercase text-slate-800 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                            </div>
                            <span class="text-[11px] text-slate-400 mt-1 block">6-8 karakter kode booking yang tertera di e-tiket Anda.</span>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">
                                NAMA BELAKANG PENUMPANG
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">person</span>
                                <input type="text" name="lastname" required placeholder="Contoh: Santoso" 
                                       value="<?php echo htmlspecialchars($lastname); ?>"
                                       class="w-full h-14 pl-11 pr-4 rounded-2xl border border-slate-200 font-bold text-sm text-slate-800 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                            </div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Sesuai nama keluarga/belakang di dokumen identitas.</span>
                        </div>

                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full h-14 bg-gradient-to-r from-[#1E3A8A] to-[#172554] hover:from-[#172554] hover:to-[#0f172a] text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-[#1E3A8A]/25 transition-all hover:scale-[1.01] active:scale-95 flex items-center justify-center gap-2">
                            <span>Temukan Pesanan & Check-in Sekarang</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </button>
                    </div>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-100 flex items-start gap-3 text-xs text-slate-500">
                    <span class="material-symbols-outlined text-[#1E3A8A] text-lg shrink-0">info</span>
                    <p class="leading-relaxed">
                        Belum punya kode booking? Silakan periksa kotak masuk atau spam email konfirmasi Anda, atau lakukan pencarian penerbangan di menu <a href="index.php" class="text-[#1E3A8A] font-bold underline">Pesan Tiket</a>.
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Guidelines Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-start gap-3">
                <span class="w-10 h-10 rounded-xl bg-blue-50 text-[#1E3A8A] flex items-center justify-center font-bold shrink-0">
                    <span class="material-symbols-outlined">schedule</span>
                </span>
                <div class="text-xs">
                    <h4 class="font-extrabold text-slate-800">Ketentuan Waktu Check-in</h4>
                    <p class="text-slate-500 mt-0.5 leading-relaxed">Rute Domestik: 48 jam hingga 1 jam sebelum terbang. Rute Internasional: 48 jam hingga 2 jam sebelum terbang.</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-start gap-3">
                <span class="w-10 h-10 rounded-xl bg-blue-50 text-[#1E3A8A] flex items-center justify-center font-bold shrink-0">
                    <span class="material-symbols-outlined">luggage</span>
                </span>
                <div class="text-xs">
                    <h4 class="font-extrabold text-slate-800">Baggage Drop Bandara</h4>
                    <p class="text-slate-500 mt-0.5 leading-relaxed">Jika membawa bagasi terdaftar, silakan serahkan koper ke counter Baggage Drop Nusaflight di bandara minimal 60 menit sebelum terbang.</p>
                </div>
            </div>
        </div>

    </main>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

</body>
</html>