<?php 
// auth loaded 

$booking_code = htmlspecialchars($_GET['booking_code'] ?? 'NF-' . strtoupper(substr(md5(uniqid()), 0, 6)));
$flight_id = htmlspecialchars($_GET['flight_id'] ?? 'NF-101');
$airline = htmlspecialchars($_GET['airline'] ?? 'Nusaflight');
$from = htmlspecialchars($_GET['from'] ?? 'Jakarta (CGK)');
$to = htmlspecialchars($_GET['to'] ?? 'Tokyo (HND)');
$depart = htmlspecialchars($_GET['depart'] ?? date('Y-m-d', strtotime('+3 days')));
$depart_time = htmlspecialchars($_GET['time'] ?? '08:30');
$cabin_class = htmlspecialchars($_GET['class'] ?? 'Ekonomi');
$passenger_name = htmlspecialchars($_GET['passenger_name'] ?? 'Budi Santoso');
$contact_email = htmlspecialchars($_GET['contact_email'] ?? 'budi@example.com');
$seat = htmlspecialchars($_GET['seat'] ?? '3A');
$amount = intval($_GET['final_amount'] ?? 4717500);
$payment_method = htmlspecialchars($_GET['payment_method'] ?? 'Virtual Account BCA');

$from_code = preg_match('/\(([A-Z]{3})\)/', $from, $m) ? $m[1] : 'CGK';
$to_code = preg_match('/\(([A-Z]{3})\)/', $to, $m) ? $m[1] : 'HND';
$depart_formatted = date('d F Y', strtotime($depart));
$eticket_no = '126-' . rand(1000000000, 9999999999);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>E-Tiket & Konfirmasi Pemesanan <?php echo $booking_code; ?> - Nusaflight</title>
    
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
        @media print {
            header, footer, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .ticket-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Universal Consistent Navbar -->
    @include('components.navbar')

    <main class="flex-grow pt-24 pb-16 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <!-- Success Celebration Banner -->
        <div class="text-center mb-10">
            <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4 shadow-lg shadow-emerald-600/20">
                <span class="material-symbols-outlined text-4xl">check_circle</span>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">PEMBAYARAN TERKONFIRMASI</span>
            <h1 class="text-3xl sm:text-4xl font-black text-[#1E3A8A] mt-1 tracking-tight">Penerbangan Anda Telah Siap!</h1>
            <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">
                E-tiket resmi dan tanda terima pembayaran telah diterbitkan dan dikirimkan ke <b><?php echo $contact_email; ?></b>.
            </p>
            
            <div class="mt-6 inline-flex items-center gap-3 bg-white px-5 py-2.5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">KODE BOOKING (PNR):</span>
                <span id="booking-pnr-text" class="text-lg font-black text-[#1E3A8A] tracking-wider"><?php echo $booking_code; ?></span>
                <button type="button" onclick="copyPnr()" class="text-slate-400 hover:text-[#1E3A8A] ml-1" title="Salin Kode PNR">
                    <span class="material-symbols-outlined text-base">content_copy</span>
                </button>
            </div>
        </div>

        <!-- Luxury Digital Boarding Pass / E-Ticket Card -->
        <div class="ticket-card bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden mb-8">
            
            <!-- Ticket Top Header -->
            <div class="bg-gradient-to-r from-[#1E3A8A] to-[#172554] p-6 sm:p-8 text-white flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-2xl">flight_takeoff</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black tracking-tight leading-none"><?php echo $airline; ?></h3>
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#06BCF9] uppercase">Official E-Ticket & Boarding Pass</span>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-[10px] text-white/60 uppercase tracking-widest block">NOMOR E-TIKET</span>
                    <span class="text-xs font-mono font-bold text-[#06BCF9]"><?php echo $eticket_no; ?></span>
                </div>
            </div>

            <!-- Ticket Body -->
            <div class="p-6 sm:p-8">
                
                <!-- Flight Path Big Visual -->
                <div class="flex items-center justify-between gap-4 py-4 border-b border-slate-100">
                    <div>
                        <span class="text-3xl sm:text-5xl font-black text-[#1E3A8A] tracking-tight"><?php echo $from_code; ?></span>
                        <p class="text-xs font-bold text-slate-700 mt-1"><?php echo $from; ?></p>
                        <p class="text-xs text-slate-400"><?php echo $depart_formatted; ?> • <?php echo $depart_time; ?> WIB</p>
                    </div>

                    <div class="flex-1 px-4 text-center">
                        <span class="text-[11px] font-bold text-slate-400 block"><?php echo $flight_id; ?> • 7j 15m</span>
                        <div class="relative flex items-center justify-center my-2">
                            <div class="w-full h-0.5 bg-slate-200"></div>
                            <span class="material-symbols-outlined text-base text-[#06BCF9] bg-white px-2">flight</span>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Langsung (Non-Stop)</span>
                    </div>

                    <div class="text-right">
                        <span class="text-3xl sm:text-5xl font-black text-[#1E3A8A] tracking-tight"><?php echo $to_code; ?></span>
                        <p class="text-xs font-bold text-slate-700 mt-1"><?php echo $to; ?></p>
                        <p class="text-xs text-slate-400"><?php echo $depart_formatted; ?> • 17:45 JST</p>
                    </div>
                </div>

                <!-- Passenger & Flight Details Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 py-6 border-b border-slate-100 text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">NAMA PENUMPANG</span>
                        <p class="font-black text-slate-800 text-sm mt-0.5"><?php echo $passenger_name; ?></p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">NOMOR KURSI</span>
                        <p class="font-black text-[#1E3A8A] text-sm mt-0.5"><?php echo $seat; ?> (Kelas <?php echo $cabin_class; ?>)</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">TERMINAL / GATE</span>
                        <p class="font-black text-slate-800 text-sm mt-0.5">Terminal 3 • Gate 14B</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">WAKTU BOARDING</span>
                        <p class="font-black text-emerald-600 text-sm mt-0.5">07:45 WIB (45m Sebelum)</p>
                    </div>
                </div>

                <!-- Payment Receipt Bar -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pt-6">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">METODE PEMBAYARAN</span>
                        <p class="text-xs font-bold text-slate-700 mt-0.5"><?php echo $payment_method; ?> • Lunas</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">TOTAL DIBAYARKAN</span>
                        <p class="text-lg font-black text-[#1E3A8A]">Rp <?php echo number_format($amount, 0, ',', '.'); ?></p>
                    </div>
                    
                    <!-- Barcode Graphic Simulation -->
                    <div class="flex items-center gap-2 p-2 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="material-symbols-outlined text-4xl text-slate-800">qr_code_2</span>
                        <div class="text-[10px] font-mono text-slate-400">
                            <span>SCAN PASSENGER</span>
                            <span class="block font-bold text-slate-600"><?php echo $booking_code; ?></span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Action Control Buttons (Hidden on Print) -->
        <div class="no-print flex flex-wrap items-center justify-center gap-4">
            
            <!-- Cetak E-Tiket Button -->
            <button type="button" onclick="window.print()" 
                    class="px-6 py-3.5 bg-[#1E3A8A] hover:bg-[#172554] text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-[#1E3A8A]/20 transition-all hover:scale-105 active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">print</span>
                <span>Cetak / Unduh E-Tiket PDF</span>
            </button>

            <!-- Kirim Ulang Email -->
            <button type="button" onclick="alert('E-tiket berhasil dikirimkan ulang ke email: <?php echo $contact_email; ?>')" 
                    class="px-6 py-3.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm rounded-2xl border border-slate-200 shadow-sm transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-lg text-[#06BCF9]">mail</span>
                <span>Kirim Ulang ke Email</span>
            </button>

            <!-- Check-in Online Link -->
            <a href="check_in_nusaflight_clean.php?pnr=<?php echo urlencode($booking_code); ?>&lastname=<?php echo urlencode(explode(' ', $passenger_name)[1] ?? $passenger_name); ?>" 
               class="px-6 py-3.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-sm rounded-2xl border border-emerald-200 shadow-sm transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">how_to_reg</span>
                <span>Lakukan Check-in Mandiri</span>
            </a>

            <!-- Kembali ke Beranda -->
            <a href="index.php" 
               class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm rounded-2xl transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">home</span>
                <span>Kembali ke Beranda</span>
            </a>

        </div>

    </main>

    <!-- Universal Consistent Footer -->
    <div class="no-print">
        @include('components.footer')
    </div>

    <script>
    function copyPnr() {
        const pnr = document.getElementById('booking-pnr-text').textContent;
        navigator.clipboard.writeText(pnr);
        alert('Kode Booking ' + pnr + ' berhasil disalin!');
    }
    </script>
</body>
</html>