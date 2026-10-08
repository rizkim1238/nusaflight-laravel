<?php
if (!function_exists('isLoggedIn')) {
    // auth loaded
}
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!-- Nusaflight Universal Header & Navbar -->
<header class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center">
        
        <!-- Brand Logo -->
        <a href="index.php" class="flex items-center gap-2.5 sm:gap-3 group text-decoration-none shrink-0">
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-tr from-[#1E3A8A] via-[#1E3A8A] to-[#06BCF9] flex items-center justify-center text-white shadow-md shadow-[#1E3A8A]/25 group-hover:scale-105 transition-transform shrink-0">
                <span class="material-symbols-outlined text-xl sm:text-2xl">flight_takeoff</span>
            </div>
            <div class="flex flex-col">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-[#1E3A8A] leading-none">Nusaflight</span>
                <span class="text-[8px] sm:text-[9px] font-bold tracking-[0.2em] text-[#06BCF9] uppercase mt-0.5">Sky & Horizon</span>
            </div>
        </a>

        <!-- Desktop Navigation Links: Streamlined & Clean (No Clutter) -->
        <nav class="hidden md:flex items-center gap-1 lg:gap-2">
            <a href="index.php" 
               class="px-4 py-2 rounded-xl text-sm font-semibold transition-all <?php echo ($current_page == 'index.php' || $current_page == 'beranda_airlane_desktop_baru_1.php') ? 'text-[#1E3A8A] bg-blue-50/90 font-bold' : 'text-slate-600 hover:text-[#1E3A8A] hover:bg-slate-50'; ?>">
                Pesan Tiket
            </a>

            <a href="check_in_nusaflight_clean.php" 
               class="px-4 py-2 rounded-xl text-sm font-semibold transition-all <?php echo ($current_page == 'check_in_nusaflight_clean.php') ? 'text-[#1E3A8A] bg-blue-50/90 font-bold' : 'text-slate-600 hover:text-[#1E3A8A] hover:bg-slate-50'; ?>">
                Check-in
            </a>

            <a href="status_penerbangan_nusaflight_clean.php" 
               class="px-4 py-2 rounded-xl text-sm font-semibold transition-all <?php echo ($current_page == 'status_penerbangan_nusaflight_clean.php') ? 'text-[#1E3A8A] bg-blue-50/90 font-bold' : 'text-slate-600 hover:text-[#1E3A8A] hover:bg-slate-50'; ?>">
                Status Penerbangan
            </a>

            <a href="konfirmasi_pemesanan_desktop_1.php" 
               class="px-4 py-2 rounded-xl text-sm font-semibold transition-all <?php echo ($current_page == 'konfirmasi_pemesanan_desktop_1.php') ? 'text-[#1E3A8A] bg-blue-50/90 font-bold' : 'text-slate-600 hover:text-[#1E3A8A] hover:bg-slate-50'; ?>">
                E-Tiket Saya
            </a>
        </nav>

        <!-- Right Side: Notifications, Profile/Auth, & Mobile Toggle -->
        <div class="flex items-center gap-2 sm:gap-3">
            
            <!-- Notifications Button -->
            <div class="relative">
                <button id="notif-toggle-btn" type="button" 
                        class="p-2 sm:p-2.5 text-slate-600 hover:text-[#1E3A8A] hover:bg-slate-100/80 rounded-full transition-all relative"
                        title="Notifikasi" aria-label="Notifikasi">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">notifications</span>
                    <span class="absolute top-1 sm:top-1.5 right-1 sm:right-1.5 w-2 sm:w-2.5 h-2 sm:h-2.5 bg-[#06BCF9] rounded-full ring-2 ring-white animate-pulse"></span>
                </button>

                <!-- Notifications Popover -->
                <div id="notif-popover" class="hidden absolute right-0 mt-2 w-72 sm:w-88 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 z-50">
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                        <span class="font-bold text-[#1E3A8A] text-xs sm:text-sm">Pemberitahuan</span>
                        <span class="text-[11px] text-[#06BCF9] font-semibold cursor-pointer hover:underline" onclick="document.querySelectorAll('.notif-dot').forEach(el => el.remove())">Tandai telah dibaca</span>
                    </div>
                    <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto mt-2">
                        <div class="py-3 flex gap-3 hover:bg-slate-50 p-2 rounded-xl cursor-pointer transition-colors">
                            <span class="w-8 h-8 rounded-full bg-blue-100 text-[#1E3A8A] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-base">flight_takeoff</span>
                            </span>
                            <div class="text-xs">
                                <p class="font-bold text-slate-800">Penerbangan NF-101 On Schedule</p>
                                <p class="text-slate-500 mt-0.5">Rute Jakarta (CGK) ke Tokyo (HND) berangkat pukul 08:30 WIB.</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">15 menit lalu</span>
                            </div>
                            <span class="notif-dot w-2 h-2 rounded-full bg-[#06BCF9] mt-1 shrink-0"></span>
                        </div>
                        <div class="py-3 flex gap-3 hover:bg-slate-50 p-2 rounded-xl cursor-pointer transition-colors">
                            <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-base">local_offer</span>
                            </span>
                            <div class="text-xs">
                                <p class="font-bold text-slate-800">Promo Spesial NusaHoliday 25%</p>
                                <p class="text-slate-500 mt-0.5">Gunakan kode voucher <b>NUSAHEMAT</b> untuk diskon rute favorit Anda.</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">2 jam lalu</span>
                            </div>
                            <span class="notif-dot w-2 h-2 rounded-full bg-[#06BCF9] mt-1 shrink-0"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Auth Status Area: Hidden on small mobile to avoid crowding; visible >= sm -->
            <?php if (isLoggedIn()): ?>
                <div class="relative">
                    <button id="user-menu-btn" type="button" 
                            class="flex items-center gap-2 p-1 sm:p-1.5 sm:pl-3 sm:pr-4 rounded-full bg-slate-50 border border-slate-200/80 hover:bg-slate-100 transition-all">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gradient-to-tr from-[#1E3A8A] to-[#06BCF9] text-white flex items-center justify-center font-bold text-xs uppercase shadow-sm">
                            <?php echo substr($_SESSION['username'] ?? 'U', 0, 1); ?>
                        </div>
                        <div class="text-left hidden lg:block">
                            <p class="text-xs font-bold text-slate-800 leading-tight"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                            <p class="text-[10px] font-semibold text-[#06BCF9] leading-none uppercase"><?php echo isAdmin() ? 'Administrator' : 'Anggota Eksekutif'; ?></p>
                        </div>
                        <span class="material-symbols-outlined text-slate-400 text-base sm:text-lg hidden sm:block">expand_more</span>
                    </button>

                    <!-- User Dropdown Menu -->
                    <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-slate-100 p-2 z-50">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-xs text-slate-400">Masuk sebagai</p>
                            <p class="text-sm font-bold text-[#1E3A8A]"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                        </div>
                        <?php if (isAdmin()): ?>
                            <a href="admin_dashboard_overview.php" class="flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-[#1E3A8A] hover:bg-blue-50 rounded-xl transition-colors mt-1">
                                <span class="material-symbols-outlined text-base">admin_panel_settings</span>
                                Panel Kontrol Admin
                            </a>
                        <?php endif; ?>
                        <a href="konfirmasi_pemesanan_desktop_1.php" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 rounded-xl transition-colors">
                            <span class="material-symbols-outlined text-base">receipt_long</span>
                            Riwayat & E-Tiket
                        </a>
                        <a href="check_in_nusaflight_clean.php" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 rounded-xl transition-colors">
                            <span class="material-symbols-outlined text-base">luggage</span>
                            Boarding Pass
                        </a>
                        <div class="my-1 border-t border-slate-100"></div>
                        <a href="logout.php" class="flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition-colors">
                            <span class="material-symbols-outlined text-base">logout</span>
                            Keluar Akun
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- On screens < sm (like mobile 440px), keep header clean: login button hidden here and placed in mobile drawer -->
                <a href="login.php" class="hidden sm:inline-flex items-center gap-1.5 px-4 sm:px-5 py-2 sm:py-2.5 bg-[#1E3A8A] hover:bg-[#172554] text-white rounded-xl font-bold text-xs sm:text-sm shadow-md shadow-[#1E3A8A]/20 transition-all hover:scale-[1.02] active:scale-95">
                    <span class="material-symbols-outlined text-base sm:text-lg">login</span>
                    <span>Masuk</span>
                </a>
            <?php endif; ?>

            <!-- Mobile Hamburger Menu Button -->
            <button id="mobile-menu-btn" type="button" class="md:hidden p-2 text-slate-700 hover:bg-slate-100 rounded-xl transition-colors" aria-label="Buka Menu">
                <span id="mobile-menu-icon" class="material-symbols-outlined text-2xl">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div id="mobile-menu-drawer" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-3 shadow-xl">
        
        <!-- Mobile Profile / Login Banner -->
        <?php if (isLoggedIn()): ?>
            <div class="p-3 bg-blue-50/70 border border-blue-100 rounded-2xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#1E3A8A] to-[#06BCF9] text-white flex items-center justify-center font-bold text-sm uppercase shadow-sm">
                        <?php echo substr($_SESSION['username'] ?? 'U', 0, 1); ?>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-[#1E3A8A]"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                        <p class="text-[10px] font-semibold text-[#06BCF9] uppercase"><?php echo isAdmin() ? 'Administrator' : 'Anggota Eksekutif'; ?></p>
                    </div>
                </div>
                <a href="logout.php" class="p-2 text-rose-600 hover:bg-rose-100/50 rounded-xl" title="Keluar">
                    <span class="material-symbols-outlined text-xl">logout</span>
                </a>
            </div>
        <?php else: ?>
            <div class="pb-2">
                <a href="login.php" class="w-full flex items-center justify-center gap-2 py-3 bg-[#1E3A8A] text-white rounded-xl font-bold text-sm shadow-md shadow-[#1E3A8A]/20">
                    <span class="material-symbols-outlined text-lg">login</span>
                    <span>Masuk ke Akun Nusaflight</span>
                </a>
            </div>
        <?php endif; ?>

        <!-- Nav Links in Mobile Drawer -->
        <div class="space-y-1">
            <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold <?php echo ($current_page == 'index.php') ? 'text-[#1E3A8A] bg-blue-50' : 'text-slate-700 hover:bg-slate-50'; ?>">
                <span class="material-symbols-outlined text-[#1E3A8A] text-xl">travel_explore</span>
                Pesan Tiket
            </a>
            <a href="hasil_pencarian_nusaflight_desktop.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold <?php echo ($current_page == 'hasil_pencarian_nusaflight_desktop.php') ? 'text-[#1E3A8A] bg-blue-50' : 'text-slate-700 hover:bg-slate-50'; ?>">
                <span class="material-symbols-outlined text-[#1E3A8A] text-xl">flight</span>
                Jadwal Penerbangan
            </a>
            <a href="check_in_nusaflight_clean.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold <?php echo ($current_page == 'check_in_nusaflight_clean.php') ? 'text-[#1E3A8A] bg-blue-50' : 'text-slate-700 hover:bg-slate-50'; ?>">
                <span class="material-symbols-outlined text-[#1E3A8A] text-xl">how_to_reg</span>
                Check-in Mandiri
            </a>
            <a href="status_penerbangan_nusaflight_clean.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold <?php echo ($current_page == 'status_penerbangan_nusaflight_clean.php') ? 'text-[#1E3A8A] bg-blue-50' : 'text-slate-700 hover:bg-slate-50'; ?>">
                <span class="material-symbols-outlined text-[#1E3A8A] text-xl">radar</span>
                Status Penerbangan
            </a>
            <a href="konfirmasi_pemesanan_desktop_1.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold <?php echo ($current_page == 'konfirmasi_pemesanan_desktop_1.php') ? 'text-[#1E3A8A] bg-blue-50' : 'text-slate-700 hover:bg-slate-50'; ?>">
                <span class="material-symbols-outlined text-[#1E3A8A] text-xl">confirmation_number</span>
                E-Tiket & Pemesanan Saya
            </a>
            <?php if (isAdmin()): ?>
                <a href="admin_dashboard_overview.php" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold text-purple-700 bg-purple-50">
                    <span class="material-symbols-outlined text-xl">admin_panel_settings</span>
                    Panel Kontrol Admin
                </a>
            <?php endif; ?>
        </div>

        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 px-2">
            <span>Bantuan 24/7: 0800-1-NUSA</span>
            <span class="font-bold text-[#06BCF9]">Garansi Harga Terbaik</span>
        </div>
    </div>
</header>

<script>
// Navbar Interactivity Scripts
document.addEventListener('DOMContentLoaded', function() {
    const notifBtn = document.getElementById('notif-toggle-btn');
    const notifPopover = document.getElementById('notif-popover');
    if (notifBtn && notifPopover) {
        notifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notifPopover.classList.toggle('hidden');
            const userDropdown = document.getElementById('user-menu-dropdown');
            if (userDropdown) userDropdown.classList.add('hidden');
        });
    }

    const userBtn = document.getElementById('user-menu-btn');
    const userDropdown = document.getElementById('user-menu-dropdown');
    if (userBtn && userDropdown) {
        userBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
            if (notifPopover) notifPopover.classList.add('hidden');
        });
    }

    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');
    const mobileIcon = document.getElementById('mobile-menu-icon');
    if (mobileBtn && mobileDrawer) {
        mobileBtn.addEventListener('click', () => {
            const isHidden = mobileDrawer.classList.toggle('hidden');
            if (mobileIcon) {
                mobileIcon.textContent = isHidden ? 'menu' : 'close';
            }
        });
    }

    document.addEventListener('click', (e) => {
        if (notifPopover && !notifPopover.contains(e.target) && e.target !== notifBtn) {
            notifPopover.classList.add('hidden');
        }
        if (userDropdown && !userDropdown.contains(e.target) && e.target !== userBtn) {
            userDropdown.classList.add('hidden');
        }
    });
});
</script>
