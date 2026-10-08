<?php 
// auth loaded 

$flight_id = htmlspecialchars($_GET['flight_id'] ?? 'NF-101');
$airline = htmlspecialchars($_GET['airline'] ?? 'Nusaflight');
$amount = intval($_GET['final_price'] ?? 4717500);
$from = htmlspecialchars($_GET['from'] ?? 'Jakarta (CGK)');
$to = htmlspecialchars($_GET['to'] ?? 'Tokyo (HND)');
$depart = htmlspecialchars($_GET['depart'] ?? date('Y-m-d', strtotime('+3 days')));
$depart_time = htmlspecialchars($_GET['time'] ?? '08:30');
$cabin_class = htmlspecialchars($_GET['class'] ?? 'Ekonomi');
$passenger_name = htmlspecialchars($_GET['passenger_name'] ?? 'Budi Santoso');
$contact_email = htmlspecialchars($_GET['contact_email'] ?? 'budi@example.com');
$seat = htmlspecialchars($_GET['seat'] ?? '3A');

// Generate unique booking reference code (PNR)
$booking_code = 'NF-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Pembayaran Tiket Penerbangan - Nusaflight</title>
    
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
        .method-card.active {
            border-color: #1E3A8A !important;
            background: #EFF6FF !important;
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

                <!-- Step 2: Done -->
                <div class="flex items-center gap-2.5 opacity-80">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shadow-md">✓</div>
                    <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider hidden sm:inline">Pilih Kursi</span>
                </div>

                <div class="flex-1 h-0.5 mx-3 bg-[#1E3A8A]"></div>

                <!-- Step 3: Payment Active -->
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-[#1E3A8A] text-white flex items-center justify-center font-bold text-xs shadow-md">3</div>
                    <span class="text-xs font-bold text-[#1E3A8A] uppercase tracking-wider">Pembayaran</span>
                </div>

                <div class="flex-1 h-0.5 mx-3 bg-slate-200"></div>

                <!-- Step 4: Done -->
                <div class="flex items-center gap-2.5 opacity-60">
                    <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs">4</div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider hidden sm:inline">E-Tiket</span>
                </div>

            </div>
        </div>

        <!-- Session Countdown Timer Banner -->
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-amber-900">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-amber-600 text-2xl">timer</span>
                <div>
                    <span class="font-extrabold text-sm block">Selesaikan Pembayaran Anda Segera</span>
                    <span class="text-xs text-amber-700">Harga tiket & kursi Anda dikunci hingga batas waktu berakhir.</span>
                </div>
            </div>
            <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl shadow-sm border border-amber-200">
                <span class="text-xs font-bold text-amber-600 uppercase">Sisa Waktu:</span>
                <span id="countdown-timer" class="font-black text-lg text-amber-700 tracking-wider">14:59</span>
            </div>
        </div>

        <form id="payment-form" action="konfirmasi_pemesanan_desktop_1.php" method="GET" onsubmit="handlePaymentSubmit(event)">
            <!-- Hidden inputs forwarded to confirmation page -->
            <input type="hidden" name="booking_code" value="<?php echo $booking_code; ?>">
            <input type="hidden" name="flight_id" value="<?php echo $flight_id; ?>">
            <input type="hidden" name="airline" value="<?php echo $airline; ?>">
            <input type="hidden" name="from" value="<?php echo $from; ?>">
            <input type="hidden" name="to" value="<?php echo $to; ?>">
            <input type="hidden" name="depart" value="<?php echo $depart; ?>">
            <input type="hidden" name="time" value="<?php echo $depart_time; ?>">
            <input type="hidden" name="class" value="<?php echo $cabin_class; ?>">
            <input type="hidden" name="passenger_name" value="<?php echo $passenger_name; ?>">
            <input type="hidden" name="contact_email" value="<?php echo $contact_email; ?>">
            <input type="hidden" name="seat" value="<?php echo $seat; ?>">
            <input type="hidden" name="final_amount" id="input-final-amount" value="<?php echo $amount; ?>">
            <input type="hidden" name="payment_method" id="input-payment-method" value="Virtual Account BCA">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Payment Methods Selection -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                        <h3 class="font-extrabold text-base text-[#1E3A8A] mb-2">Pilih Metode Pembayaran</h3>
                        <p class="text-xs text-slate-400 mb-6">Pilih salah satu metode pembayaran yang aman dan instan di bawah ini.</p>

                        <!-- Method Tabs / Cards -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
                            
                            <!-- Tab 1: Virtual Account -->
                            <div onclick="selectPaymentMethod('va')" id="tab-va" 
                                 class="method-card active p-4 rounded-2xl border-2 border-slate-200 cursor-pointer flex flex-col justify-between transition-all">
                                <div class="flex justify-between items-start mb-3">
                                    <span class="material-symbols-outlined text-2xl text-[#1E3A8A]">account_balance</span>
                                    <span class="w-3 h-3 rounded-full bg-[#1E3A8A]"></span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-xs text-slate-800">Virtual Account</h4>
                                    <p class="text-[10px] text-slate-400 mt-0.5">BCA, Mandiri, BNI, BRI</p>
                                </div>
                            </div>

                            <!-- Tab 2: Kartu Kredit / Debit -->
                            <div onclick="selectPaymentMethod('cc')" id="tab-cc" 
                                 class="method-card p-4 rounded-2xl border-2 border-slate-200 cursor-pointer flex flex-col justify-between transition-all">
                                <div class="flex justify-between items-start mb-3">
                                    <span class="material-symbols-outlined text-2xl text-[#1E3A8A]">credit_card</span>
                                    <span class="w-3 h-3 rounded-full bg-slate-200"></span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-xs text-slate-800">Kartu Kredit / Debit</h4>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Visa, Mastercard, JCB</p>
                                </div>
                            </div>

                            <!-- Tab 3: QRIS & E-Wallet -->
                            <div onclick="selectPaymentMethod('qris')" id="tab-qris" 
                                 class="method-card p-4 rounded-2xl border-2 border-slate-200 cursor-pointer flex flex-col justify-between transition-all">
                                <div class="flex justify-between items-start mb-3">
                                    <span class="material-symbols-outlined text-2xl text-[#1E3A8A]">qr_code_scanner</span>
                                    <span class="w-3 h-3 rounded-full bg-slate-200"></span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-xs text-slate-800">QRIS & E-Wallet</h4>
                                    <p class="text-[10px] text-slate-400 mt-0.5">GoPay, OVO, ShopeePay</p>
                                </div>
                            </div>

                        </div>

                        <!-- Panel Detail 1: Virtual Account Form -->
                        <div id="panel-va" class="space-y-4 pt-4 border-t border-slate-100">
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Pilih Bank Virtual Account</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <label class="p-3 rounded-xl border border-slate-200 hover:border-[#1E3A8A] flex flex-col items-center cursor-pointer transition-colors text-center bg-blue-50/50">
                                    <input type="radio" name="va_bank" value="BCA" checked onchange="updateVaDisplay('BCA')" class="sr-only">
                                    <span class="font-black text-xs text-[#1E3A8A] mb-1">BCA</span>
                                    <span class="text-[10px] text-slate-500">Virtual Account</span>
                                </label>
                                <label class="p-3 rounded-xl border border-slate-200 hover:border-[#1E3A8A] flex flex-col items-center cursor-pointer transition-colors text-center">
                                    <input type="radio" name="va_bank" value="Mandiri" onchange="updateVaDisplay('Mandiri')" class="sr-only">
                                    <span class="font-black text-xs text-blue-900 mb-1">MANDIRI</span>
                                    <span class="text-[10px] text-slate-500">Virtual Account</span>
                                </label>
                                <label class="p-3 rounded-xl border border-slate-200 hover:border-[#1E3A8A] flex flex-col items-center cursor-pointer transition-colors text-center">
                                    <input type="radio" name="va_bank" value="BNI" onchange="updateVaDisplay('BNI')" class="sr-only">
                                    <span class="font-black text-xs text-orange-600 mb-1">BNI</span>
                                    <span class="text-[10px] text-slate-500">Virtual Account</span>
                                </label>
                                <label class="p-3 rounded-xl border border-slate-200 hover:border-[#1E3A8A] flex flex-col items-center cursor-pointer transition-colors text-center">
                                    <input type="radio" name="va_bank" value="BRI" onchange="updateVaDisplay('BRI')" class="sr-only">
                                    <span class="font-black text-xs text-blue-700 mb-1">BRI</span>
                                    <span class="text-[10px] text-slate-500">Virtual Account</span>
                                </label>
                            </div>

                            <div class="mt-4 p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div>
                                    <span id="va-bank-name" class="text-xs text-slate-400 block font-medium">Nomor Virtual Account BCA</span>
                                    <span id="va-number" class="text-xl font-black text-[#1E3A8A] tracking-wider">8001 2938 1029 3844</span>
                                </div>
                                <button type="button" onclick="copyVaNumber()" class="px-4 py-2 bg-white text-[#1E3A8A] font-bold text-xs rounded-xl border border-slate-200 hover:bg-slate-100 transition-colors flex items-center gap-1.5 shadow-sm">
                                    <span class="material-symbols-outlined text-sm">content_copy</span>
                                    <span id="copy-btn-text">Salin Nomor</span>
                                </button>
                            </div>
                        </div>

                        <!-- Panel Detail 2: Kartu Kredit Form -->
                        <div id="panel-cc" class="hidden space-y-4 pt-4 border-t border-slate-100">
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Informasi Kartu Kredit / Debit</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">NOMOR KARTU</label>
                                    <input type="text" placeholder="4111 2222 3333 4444" value="4111 2222 3333 4444" 
                                           class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">MASA BERLAKU (MM/YY)</label>
                                        <input type="text" placeholder="12/28" value="12/28" 
                                               class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">CVV (3 DIGIT)</label>
                                        <input type="password" placeholder="888" value="888" 
                                               class="w-full h-12 px-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Detail 3: QRIS & E-Wallet Form -->
                        <div id="panel-qris" class="hidden space-y-4 pt-4 border-t border-slate-100 text-center">
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Pindai Kode QRIS Nusaflight</h4>
                            <div class="w-48 h-48 mx-auto p-3 bg-white rounded-2xl border-2 border-dashed border-[#1E3A8A] flex flex-col items-center justify-center">
                                <span class="material-symbols-outlined text-8xl text-slate-800">qr_code_2</span>
                                <span class="text-[9px] font-bold text-[#06BCF9]">NUSAFLIGHT QRIS RESMI</span>
                            </div>
                            <p class="text-xs text-slate-500">Mendukung GoPay, OVO, Dana, ShopeePay, LinkAja, dan BCA Mobile.</p>
                        </div>

                    </div>

                    <!-- Security Assurance Card -->
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200/80 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-2xl">security</span>
                        </div>
                        <div class="text-xs text-slate-600">
                            <h5 class="font-extrabold text-slate-800">Transaksi Dijamin Aman 100%</h5>
                            <p class="text-slate-400 mt-0.5 leading-relaxed">Sistem pembayaran Nusaflight dilindungi enkripsi SSL 256-bit berstandar perbankan internasional PCI-DSS Level 1.</p>
                        </div>
                    </div>

                </div>

                <!-- Right Sticky Summary Column -->
                <div class="lg:col-span-4 sticky top-24 space-y-6">
                    
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">DETAIL RESERVASI</span>
                                <h4 class="font-extrabold text-sm text-[#1E3A8A]"><?php echo $airline; ?> (<?php echo $flight_id; ?>)</h4>
                            </div>
                            <span class="text-xs font-bold text-[#06BCF9]">Kursi <?php echo $seat; ?></span>
                        </div>

                        <div class="py-4 space-y-2 text-xs border-b border-slate-100 text-slate-600">
                            <p class="font-bold text-slate-800"><?php echo $from; ?> → <?php echo $to; ?></p>
                            <p class="text-slate-500"><?php echo date('d M Y', strtotime($depart)); ?> • Pukul <?php echo $depart_time; ?></p>
                            <p class="text-slate-500">Nama Penumpang: <b><?php echo $passenger_name; ?></b></p>
                        </div>

                        <!-- Voucher Code Input -->
                        <div class="py-4 border-b border-slate-100">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">KODE VOUCHER / PROMO</label>
                            <div class="flex gap-2">
                                <input type="text" id="voucher-code-input" placeholder="Contoh: NUSAHEMAT" 
                                       class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-bold uppercase text-slate-800">
                                <button type="button" onclick="applyPromoCode()" class="px-4 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl hover:bg-[#172554] transition-colors">
                                    Pakai
                                </button>
                            </div>
                            <p id="voucher-msg" class="text-[11px] mt-1.5 hidden font-bold"></p>
                        </div>

                        <div class="pt-4 flex justify-between items-end mb-6">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">TOTAL PEMBAYARAN</span>
                                <span id="display-payment-total" class="text-2xl font-black text-[#1E3A8A] tracking-tight">
                                    Rp <?php echo number_format($amount, 0, ',', '.'); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Submit Payment Button -->
                        <button type="submit" id="btn-pay-submit" 
                                class="w-full py-4 bg-[#1E3A8A] hover:bg-[#172554] text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-[#1E3A8A]/25 transition-all hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-base">lock</span>
                            <span id="btn-pay-text">Konfirmasi & Bayar Sekarang</span>
                        </button>
                    </div>

                </div>

            </div>
        </form>

    </main>

    <!-- Payment Processing Loading Overlay Modal -->
    <div id="payment-loading-modal" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-md hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl space-y-4">
            <div class="w-16 h-16 mx-auto rounded-full bg-blue-50 text-[#1E3A8A] flex items-center justify-center animate-spin">
                <span class="material-symbols-outlined text-3xl">refresh</span>
            </div>
            <h3 class="text-lg font-black text-[#1E3A8A]">Memproses Pembayaran...</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Mohon jangan menutup halaman ini. Sistem Nusaflight sedang memverifikasi transaksi dan menerbitkan tiket digital Anda.
            </p>
        </div>
    </div>

    <!-- Universal Consistent Footer -->
    @include('components.footer')

    <script>
    // 1. Countdown Session Timer (15 minutes)
    let timeLeft = 14 * 60 + 59;
    const timerElem = document.getElementById('countdown-timer');

    setInterval(() => {
        if (timeLeft <= 0) return;
        timeLeft--;
        const mins = Math.floor(timeLeft / 60);
        const secs = timeLeft % 60;
        timerElem.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }, 1000);

    // 2. Select Payment Method Tab
    function selectPaymentMethod(type) {
        ['va', 'cc', 'qris'].forEach(t => {
            const tab = document.getElementById('tab-' + t);
            const panel = document.getElementById('panel-' + t);
            tab.classList.remove('active');
            tab.querySelector('span:last-child').className = 'w-3 h-3 rounded-full bg-slate-200';
            panel.classList.add('hidden');
        });

        const activeTab = document.getElementById('tab-' + type);
        const activePanel = document.getElementById('panel-' + type);
        activeTab.classList.add('active');
        activeTab.querySelector('span:last-child').className = 'w-3 h-3 rounded-full bg-[#1E3A8A]';
        activePanel.classList.remove('hidden');

        let methodName = 'Virtual Account BCA';
        if (type === 'cc') methodName = 'Kartu Kredit / Debit Visa';
        else if (type === 'qris') methodName = 'QRIS E-Wallet Instan';

        document.getElementById('input-payment-method').value = methodName;
    }

    // 3. Update VA Bank selection
    function updateVaDisplay(bank) {
        document.getElementById('va-bank-name').textContent = `Nomor Virtual Account ${bank}`;
        const numbers = {
            'BCA': '8001 2938 1029 3844',
            'Mandiri': '8870 1823 4910 2819',
            'BNI': '9881 2930 1823 9102',
            'BRI': '1029 3810 2938 1928'
        };
        document.getElementById('va-number').textContent = numbers[bank] || '8001 2938 1029 3844';
        document.getElementById('input-payment-method').value = `Virtual Account ${bank}`;
    }

    function copyVaNumber() {
        const num = document.getElementById('va-number').textContent.replace(/\s+/g, '');
        navigator.clipboard.writeText(num);
        const btnText = document.getElementById('copy-btn-text');
        btnText.textContent = '✓ Disalin!';
        setTimeout(() => btnText.textContent = 'Salin Nomor', 2500);
    }

    // 4. Promo Voucher Application
    let currentAmount = <?php echo $amount; ?>;
    function applyPromoCode() {
        const code = document.getElementById('voucher-code-input').value.trim().toUpperCase();
        const msg = document.getElementById('voucher-msg');
        msg.classList.remove('hidden', 'text-emerald-600', 'text-rose-600');

        if (code === 'NUSAHEMAT') {
            const discount = Math.round(currentAmount * 0.1);
            currentAmount = currentAmount - discount;
            document.getElementById('input-final-amount').value = currentAmount;
            document.getElementById('display-payment-total').textContent = 'Rp ' + currentAmount.toLocaleString('id-ID');
            msg.classList.add('text-emerald-600');
            msg.textContent = `✓ Voucher NUSAHEMAT berhasil! Hemat Rp ${discount.toLocaleString('id-ID')}`;
        } else {
            msg.classList.add('text-rose-600');
            msg.textContent = '✕ Kode voucher tidak valid atau sudah kedaluwarsa.';
        }
    }

    // 5. Submit Handler with Real Smooth Processing Experience
    function handlePaymentSubmit(e) {
        e.preventDefault();
        const modal = document.getElementById('payment-loading-modal');
        modal.classList.remove('hidden');

        setTimeout(() => {
            document.getElementById('payment-form').submit();
        }, 1200);
    }
    </script>
</body>
</html>