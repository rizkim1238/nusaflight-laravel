<?php 
// auth loaded 

$flight_id = htmlspecialchars($_GET['flight_id'] ?? 'NF-101');
$airline = htmlspecialchars($_GET['airline'] ?? 'Nusaflight');
$final_price = intval($_GET['final_price'] ?? ($_GET['base_price'] ?? 4717500));
$from = htmlspecialchars($_GET['from'] ?? 'Jakarta (CGK)');
$to = htmlspecialchars($_GET['to'] ?? 'Tokyo (HND)');
$depart = htmlspecialchars($_GET['depart'] ?? date('Y-m-d', strtotime('+3 days')));
$depart_time = htmlspecialchars($_GET['time'] ?? '08:30');
$cabin_class = htmlspecialchars($_GET['class'] ?? 'Ekonomi');
$passenger_name = htmlspecialchars($_GET['passenger_name'] ?? 'Budi Santoso');
$contact_email = htmlspecialchars($_GET['contact_email'] ?? 'budi@example.com');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Pilih Kursi Penerbangan <?php echo $flight_id; ?> - Nusaflight</title>
    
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
        .seat {
            transition: all 0.2s ease;
        }
        .seat:hover:not(.occupied) {
            transform: scale(1.1);
        }
        .seat.selected {
            background: #1E3A8A !important;
            color: #FFFFFF !important;
            border-color: #06BCF9 !important;
            box-shadow: 0 0 12px rgba(6, 188, 249, 0.5);
        }
        .seat.occupied {
            background: #E2E8F0 !important;
            color: #94A3B8 !important;
            cursor: not-allowed !important;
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
                
                <!-- Step 1: Done -->
                <div class="flex items-center gap-2.5 opacity-80">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shadow-md">✓</div>
                    <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider hidden sm:inline">Data Penumpang</span>
                </div>
                
                <div class="flex-1 h-0.5 mx-3 bg-[#1E3A8A]"></div>

                <!-- Step 2: Active -->
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-[#1E3A8A] text-white flex items-center justify-center font-bold text-xs shadow-md">2</div>
                    <span class="text-xs font-bold text-[#1E3A8A] uppercase tracking-wider">Pilih Kursi</span>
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Seat Map Fuselage Visual Area -->
            <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-100 gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-[#06BCF9]">DENAH KABIN PESAWAT</span>
                        <h2 class="text-2xl font-extrabold text-[#1E3A8A] mt-0.5">Pilih Kursi Favorit Anda</h2>
                        <p class="text-xs text-slate-500">Boeing 787-9 Dreamliner • Penumpang: <b><?php echo $passenger_name; ?></b></p>
                    </div>

                    <!-- Seat Legend -->
                    <div class="flex items-center gap-4 text-xs font-bold">
                        <div class="flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-md bg-slate-100 border border-slate-300"></span>
                            <span class="text-slate-600">Tersedia</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-md bg-[#1E3A8A] text-white"></span>
                            <span class="text-[#1E3A8A]">Dipilih</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-md bg-slate-200 text-slate-400"></span>
                            <span class="text-slate-400">Terisi</span>
                        </div>
                    </div>
                </div>

                <!-- Aircraft Fuselage Shell -->
                <div class="max-w-md mx-auto my-8 bg-slate-50 p-6 sm:p-8 rounded-[3rem] border-2 border-slate-200 shadow-inner">
                    
                    <!-- Cockpit Nose Graphic -->
                    <div class="text-center pb-6 border-b border-slate-200/80 mb-6">
                        <div class="w-20 h-8 mx-auto bg-slate-200 rounded-t-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-slate-500 text-sm">flight</span>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1 block">Bagian Depan (Kokpit)</span>
                    </div>

                    <!-- Column Letters Header -->
                    <div class="grid grid-cols-7 gap-2 text-center text-xs font-extrabold text-slate-400 mb-4 px-2">
                        <span>A</span>
                        <span>B</span>
                        <span>C</span>
                        <span class="text-slate-300 text-[10px]">LORONG</span>
                        <span>D</span>
                        <span>E</span>
                        <span>F</span>
                    </div>

                    <!-- Seat Rows Generator -->
                    <div class="space-y-3" id="aircraft-seat-grid">
                        <?php 
                        $occupied_seats = ['1B', '2D', '3C', '4A', '5F', '6C', '7E', '8B', '10A', '11C', '12D'];
                        for ($row = 1; $row <= 12; $row++): 
                            $is_business = $row <= 4;
                        ?>
                            <div class="grid grid-cols-7 gap-2 items-center">
                                <?php foreach (['A', 'B', 'C'] as $col): 
                                    $seat_id = $row . $col;
                                    $is_occ = in_array($seat_id, $occupied_seats);
                                ?>
                                    <button type="button" 
                                            onclick="<?php echo $is_occ ? '' : "selectSeat('{$seat_id}', " . ($is_business ? "'Bisnis'" : "'Ekonomi'") . ")"; ?>"
                                            class="seat h-10 rounded-xl text-xs font-extrabold flex items-center justify-center border <?php echo $is_occ ? 'occupied' : 'bg-white border-slate-300 text-slate-700 hover:border-[#1E3A8A]'; ?>"
                                            id="seat-<?php echo $seat_id; ?>">
                                        <?php echo $col; ?>
                                    </button>
                                <?php endforeach; ?>

                                <!-- Row Number in Aisle -->
                                <span class="text-center text-xs font-black text-slate-400"><?php echo $row; ?></span>

                                <?php foreach (['D', 'E', 'F'] as $col): 
                                    $seat_id = $row . $col;
                                    $is_occ = in_array($seat_id, $occupied_seats);
                                ?>
                                    <button type="button" 
                                            onclick="<?php echo $is_occ ? '' : "selectSeat('{$seat_id}', " . ($is_business ? "'Bisnis'" : "'Ekonomi'") . ")"; ?>"
                                            class="seat h-10 rounded-xl text-xs font-extrabold flex items-center justify-center border <?php echo $is_occ ? 'occupied' : 'bg-white border-slate-300 text-slate-700 hover:border-[#1E3A8A]'; ?>"
                                            id="seat-<?php echo $seat_id; ?>">
                                        <?php echo $col; ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <!-- Tail Section -->
                    <div class="text-center pt-6 border-t border-slate-200/80 mt-6">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Bagian Belakang (Galley)</span>
                    </div>

                </div>

            </div>

            <!-- Right Seat Selection Summary & Continue Button -->
            <div class="lg:col-span-4 sticky top-24 space-y-6">
                
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">RINGKASAN KURSI</span>
                            <h4 class="font-extrabold text-sm text-[#1E3A8A]"><?php echo $airline; ?> (<?php echo $flight_id; ?>)</h4>
                        </div>
                        <span class="text-xs font-bold text-[#06BCF9]"><?php echo $cabin_class; ?></span>
                    </div>

                    <!-- Selected Seat Display Card -->
                    <div class="my-6 p-5 rounded-2xl bg-gradient-to-tr from-blue-50 to-sky-50 border border-blue-100 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Kursi Dipilih Penumpang</p>
                            <h3 id="display-seat-number" class="text-3xl font-black text-[#1E3A8A] tracking-tight mt-0.5">3A</h3>
                            <p id="display-seat-class" class="text-xs font-bold text-[#06BCF9] mt-0.5">Jendela (Baris Depan)</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-[#1E3A8A] text-white flex items-center justify-center shadow-md">
                            <span class="material-symbols-outlined text-2xl">airline_seat_recline_extra</span>
                        </div>
                    </div>

                    <div class="space-y-3 py-2 text-xs text-slate-600 border-b border-slate-100">
                        <div class="flex justify-between">
                            <span>Penumpang</span>
                            <span class="font-bold text-slate-800"><?php echo $passenger_name; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Rute</span>
                            <span class="font-bold text-slate-800"><?php echo $from; ?> → <?php echo $to; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Biaya Reservasi Kursi</span>
                            <span class="font-bold text-emerald-600">Gratis (Termasuk)</span>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-between items-end mb-6">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">TOTAL TAGIHAN</span>
                            <span class="text-2xl font-black text-[#1E3A8A] tracking-tight">
                                Rp <?php echo number_format($final_price, 0, ',', '.'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Forward to pembayaran_nusaflight_desktop.php -->
                    <form action="pembayaran_nusaflight_desktop.php" method="GET">
                        <input type="hidden" name="flight_id" value="<?php echo $flight_id; ?>">
                        <input type="hidden" name="airline" value="<?php echo $airline; ?>">
                        <input type="hidden" name="final_price" value="<?php echo $final_price; ?>">
                        <input type="hidden" name="from" value="<?php echo $from; ?>">
                        <input type="hidden" name="to" value="<?php echo $to; ?>">
                        <input type="hidden" name="depart" value="<?php echo $depart; ?>">
                        <input type="hidden" name="time" value="<?php echo $depart_time; ?>">
                        <input type="hidden" name="class" value="<?php echo $cabin_class; ?>">
                        <input type="hidden" name="passenger_name" value="<?php echo $passenger_name; ?>">
                        <input type="hidden" name="contact_email" value="<?php echo $contact_email; ?>">
                        <input type="hidden" name="seat" id="input-selected-seat" value="3A">

                        <button type="submit" 
                                class="w-full py-4 bg-[#1E3A8A] hover:bg-[#172554] text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-[#1E3A8A]/25 transition-all hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                            <span>Konfirmasi Kursi & Bayar</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </main>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

    <script>
    let currentSelectedSeat = '3A';

    document.addEventListener('DOMContentLoaded', function() {
        // Default select 3A
        selectSeat('3A', 'Bisnis');
    });

    function selectSeat(seatId, seatClass) {
        // Clear previous selected
        document.querySelectorAll('.seat.selected').forEach(el => el.classList.remove('selected'));

        const target = document.getElementById('seat-' + seatId);
        if (target) {
            target.classList.add('selected');
        }

        currentSelectedSeat = seatId;
        document.getElementById('display-seat-number').textContent = seatId;
        
        let positionDesc = 'Lorong';
        if (seatId.endsWith('A') || seatId.endsWith('F')) positionDesc = 'Jendela (Window)';
        else if (seatId.endsWith('B') || seatId.endsWith('E')) positionDesc = 'Tengah (Middle)';
        
        document.getElementById('display-seat-class').textContent = `${seatClass} • ${positionDesc}`;
        document.getElementById('input-selected-seat').value = seatId;
    }
    </script>
</body>
</html>