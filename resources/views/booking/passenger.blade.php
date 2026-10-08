<?php 
// auth loaded 

$flight_id = htmlspecialchars($_GET['flight_id'] ?? 'NF-101');
$airline = htmlspecialchars($_GET['airline'] ?? 'Nusaflight');
$base_price = intval($_GET['price'] ?? 4717500);
$from = htmlspecialchars($_GET['from'] ?? 'Jakarta (CGK)');
$to = htmlspecialchars($_GET['to'] ?? 'Tokyo (HND)');
$depart = htmlspecialchars($_GET['depart'] ?? date('Y-m-d', strtotime('+3 days')));
$depart_time = htmlspecialchars($_GET['time'] ?? '08:30');
$cabin_class = htmlspecialchars($_GET['class'] ?? 'Ekonomi');

$prefill_name = isset($_SESSION['username']) ? ucfirst($_SESSION['username']) . ' Wijaya' : '';
$prefill_email = isset($_SESSION['username']) ? $_SESSION['username'] . '@gmail.com' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Data Penumpang - Penerbangan <?php echo $flight_id; ?> - Nusaflight</title>
    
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
        
        <!-- Step Progress Tracker Bar -->
        <div class="mb-10 max-w-3xl mx-auto">
            <div class="flex items-center justify-between">
                
                <!-- Step 1: Active -->
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-[#1E3A8A] text-white flex items-center justify-center font-bold text-xs shadow-md">1</div>
                    <span class="text-xs font-bold text-[#1E3A8A] uppercase tracking-wider">Data Penumpang</span>
                </div>
                
                <div class="flex-1 h-0.5 mx-3 bg-slate-200"></div>

                <!-- Step 2: Next -->
                <div class="flex items-center gap-2.5 opacity-60">
                    <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs">2</div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider hidden sm:inline">Pilih Kursi</span>
                </div>

                <div class="flex-1 h-0.5 mx-3 bg-slate-200"></div>

                <!-- Step 3: Payment -->
                <div class="flex items-center gap-2.5 opacity-60">
                    <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs">3</div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider hidden sm:inline">Pembayaran</span>
                </div>

                <div class="flex-1 h-0.5 mx-3 bg-slate-200"></div>

                <!-- Step 4: Done -->
                <div class="flex items-center gap-2.5 opacity-60">
                    <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs">4</div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider hidden sm:inline">E-Tiket</span>
                </div>

            </div>
        </div>

        <form id="passenger-form" action="pilih_kursi_nusaflight_desktop.php" method="GET">
            <!-- Hidden inputs to forward to next step -->
            <input type="hidden" name="flight_id" value="<?php echo $flight_id; ?>">
            <input type="hidden" name="airline" value="<?php echo $airline; ?>">
            <input type="hidden" name="base_price" id="input-base-price" value="<?php echo $base_price; ?>">
            <input type="hidden" name="final_price" id="input-final-price" value="<?php echo $base_price; ?>">
            <input type="hidden" name="from" value="<?php echo $from; ?>">
            <input type="hidden" name="to" value="<?php echo $to; ?>">
            <input type="hidden" name="depart" value="<?php echo $depart; ?>">
            <input type="hidden" name="time" value="<?php echo $depart_time; ?>">
            <input type="hidden" name="class" value="<?php echo $cabin_class; ?>">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Forms Column -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- Data Kontak Pemesan Card -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                            <span class="material-symbols-outlined text-2xl text-[#1E3A8A]">badge</span>
                            <div>
                                <h3 class="font-extrabold text-base text-[#1E3A8A]">Data Kontak Pemesan</h3>
                                <p class="text-xs text-slate-400">E-tiket dan kode booking akan dikirimkan ke kontak ini.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">NAMA LENGKAP</label>
                                <input type="text" name="contact_name" required placeholder="Contoh: Budi Santoso"
                                       value="<?php echo htmlspecialchars($prefill_name); ?>"
                                       class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">EMAIL PEMESAN</label>
                                <input type="email" name="contact_email" required placeholder="budi@example.com"
                                       value="<?php echo htmlspecialchars($prefill_email); ?>"
                                       class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                            </div>

                            <div class="md:col-span-2">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">NOMOR WHATSAPP / TELEPON</label>
                                <div class="flex gap-2">
                                    <span class="h-12 px-3 bg-slate-100 border border-slate-200 rounded-xl flex items-center text-xs font-bold text-slate-600">+62</span>
                                    <input type="tel" name="contact_phone" required placeholder="812-3456-7890" value="81234567890"
                                           class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Penumpang 1 Card -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                            <span class="material-symbols-outlined text-2xl text-[#1E3A8A]">person</span>
                            <div>
                                <h3 class="font-extrabold text-base text-[#1E3A8A]">Penumpang 1 (Dewasa)</h3>
                                <p class="text-xs text-slate-400">Pastikan nama sesuai persis dengan KTP atau Paspor.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-3">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">TITEL</label>
                                <select name="passenger_title" class="w-full h-12 px-3 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A]">
                                    <option value="Tuan">Tuan (Mr)</option>
                                    <option value="Nyonya">Nyonya (Mrs)</option>
                                    <option value="Nona">Nona (Ms)</option>
                                </select>
                            </div>

                            <div class="md:col-span-9">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">NAMA LENGKAP PENUMPANG</label>
                                <input type="text" name="passenger_name" required placeholder="Sesuai KTP / Paspor"
                                       value="<?php echo htmlspecialchars($prefill_name); ?>"
                                       class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A]">
                            </div>

                            <div class="md:col-span-6">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">NOMOR IDENTITAS (NIK KTP / NO PASPOR)</label>
                                <input type="text" name="passenger_id_number" required placeholder="Contoh: 3171012345670001" value="3171019928370001"
                                       class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A]">
                            </div>

                            <div class="md:col-span-6">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">KEWARGANEGARAAN</label>
                                <select name="passenger_nationality" class="w-full h-12 px-3 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A]">
                                    <option value="Indonesia" selected>Indonesia (ID)</option>
                                    <option value="Malaysia">Malaysia (MY)</option>
                                    <option value="Singapura">Singapura (SG)</option>
                                    <option value="Jepang">Jepang (JP)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Add-ons & Layanan Tambahan (Interactive checkboxes) -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                        <h3 class="font-extrabold text-base text-[#1E3A8A] mb-4">Layanan Tambahan (Add-ons)</h3>
                        
                        <div class="space-y-3">
                            <!-- Asuransi -->
                            <label class="p-4 rounded-2xl border border-slate-200 hover:border-[#1E3A8A] flex items-center justify-between cursor-pointer transition-all">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" id="addon-insurance" value="75000" onchange="calculateAddons()" class="w-5 h-5 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">NusaProtect Travel Insurance</p>
                                        <p class="text-[11px] text-slate-400">Kompensasi delay hingga Rp 5.000.000 & proteksi bagasi hilang.</p>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-[#1E3A8A]">+Rp 75.000</span>
                            </label>

                            <!-- Extra Bagasi -->
                            <label class="p-4 rounded-2xl border border-slate-200 hover:border-[#1E3A8A] flex items-center justify-between cursor-pointer transition-all">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" id="addon-baggage" value="120000" onchange="calculateAddons()" class="w-5 h-5 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">Tambahan Bagasi +10 kg</p>
                                        <p class="text-[11px] text-slate-400">Total bagasi menjadi 40 kg untuk kenyamanan belanja Anda.</p>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-[#1E3A8A]">+Rp 120.000</span>
                            </label>

                            <!-- Menu Spesial -->
                            <label class="p-4 rounded-2xl border border-slate-200 hover:border-[#1E3A8A] flex items-center justify-between cursor-pointer transition-all">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" id="addon-meal" value="45000" onchange="calculateAddons()" class="w-5 h-5 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                                    <div>
                                        <p class="text-xs font-bold text-slate-800">Menu Spesial Gourmet Wagyu Steak</p>
                                        <p class="text-[11px] text-slate-400">Pilihan hidangan koki eksekutif Nusaflight di atas awan.</p>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-[#1E3A8A]">+Rp 45.000</span>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Right Sticky Summary Column -->
                <div class="lg:col-span-4 sticky top-24 space-y-6">
                    
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">RINGKASAN TIKET</span>
                                <h4 class="font-extrabold text-sm text-[#1E3A8A]"><?php echo $airline; ?> (<?php echo $flight_id; ?>)</h4>
                            </div>
                            <span class="text-xs font-bold text-[#06BCF9]"><?php echo $cabin_class; ?></span>
                        </div>

                        <div class="py-4 space-y-2 text-xs border-b border-slate-100">
                            <p class="font-bold text-slate-700"><?php echo $from; ?> → <?php echo $to; ?></p>
                            <p class="text-slate-500"><?php echo date('d M Y', strtotime($depart)); ?> • Jam <?php echo $depart_time; ?></p>
                        </div>

                        <div class="py-4 space-y-2.5 text-xs text-slate-600">
                            <div class="flex justify-between">
                                <span>Tarif Tiket Dasar</span>
                                <span class="font-bold text-slate-800">Rp <?php echo number_format($base_price, 0, ',', '.'); ?></span>
                            </div>
                            <div id="row-addon-insurance" class="hidden justify-between text-emerald-600">
                                <span>Asuransi NusaProtect</span>
                                <span class="font-bold">+Rp 75.000</span>
                            </div>
                            <div id="row-addon-baggage" class="hidden justify-between text-emerald-600">
                                <span>Ekstra Bagasi 10 kg</span>
                                <span class="font-bold">+Rp 120.000</span>
                            </div>
                            <div id="row-addon-meal" class="hidden justify-between text-emerald-600">
                                <span>Menu Gourmet Wagyu</span>
                                <span class="font-bold">+Rp 45.000</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex justify-between items-end mb-6">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">TOTAL SEMENTARA</span>
                                <span id="label-final-price" class="text-2xl font-black text-[#1E3A8A] tracking-tight">
                                    Rp <?php echo number_format($base_price, 0, ',', '.'); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Submit Form Button -->
                        <button type="submit" 
                                class="w-full py-4 bg-[#1E3A8A] hover:bg-[#172554] text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-[#1E3A8A]/25 transition-all hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                            <span>Lanjut ke Pilih Kursi</span>
                            <span class="material-symbols-outlined text-base">airline_seat_recline_normal</span>
                        </button>

                        <p class="text-[10px] text-center text-slate-400 mt-4 leading-relaxed">
                            Dengan melanjutkan, Anda menyetujui Ketentuan Layanan dan Kebijakan Privasi Nusaflight.
                        </p>
                    </div>

                </div>

            </div>
        </form>

    </main>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

    <script>
    const basePrice = <?php echo $base_price; ?>;

    function calculateAddons() {
        let total = basePrice;

        const ins = document.getElementById('addon-insurance');
        const bag = document.getElementById('addon-baggage');
        const meal = document.getElementById('addon-meal');

        const rowIns = document.getElementById('row-addon-insurance');
        const rowBag = document.getElementById('row-addon-baggage');
        const rowMeal = document.getElementById('row-addon-meal');

        if (ins.checked) {
            total += parseInt(ins.value);
            rowIns.classList.remove('hidden');
            rowIns.classList.add('flex');
        } else {
            rowIns.classList.add('hidden');
            rowIns.classList.remove('flex');
        }

        if (bag.checked) {
            total += parseInt(bag.value);
            rowBag.classList.remove('hidden');
            rowBag.classList.add('flex');
        } else {
            rowBag.classList.add('hidden');
            rowBag.classList.remove('flex');
        }

        if (meal.checked) {
            total += parseInt(meal.value);
            rowMeal.classList.remove('hidden');
            rowMeal.classList.add('flex');
        } else {
            rowMeal.classList.add('hidden');
            rowMeal.classList.remove('flex');
        }

        document.getElementById('input-final-price').value = total;
        document.getElementById('label-final-price').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
    </script>
</body>
</html>