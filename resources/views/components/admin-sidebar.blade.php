<?php
$current_admin_page = basename($_SERVER['PHP_SELF'] ?? 'admin_dashboard_overview.php');
?>
<style>
    /* Sembunyikan scrollbar bawaan browser */
    .no-scrollbar::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    .no-scrollbar {
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
    }
</style>
<!-- Nusaflight Universal Admin Sidebar -->
<aside class="h-screen w-72 flex flex-col sticky left-0 top-0 bg-slate-900 text-slate-300 p-5 space-y-3 border-r border-slate-800 shrink-0 z-40 font-['Plus_Jakarta_Sans']">
    
    <!-- Admin Brand Header -->
    <div class="mb-4 px-2">
        <a href="admin_dashboard_overview.php" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#1E3A8A] to-[#06BCF9] flex items-center justify-center text-white shadow-md shadow-[#06BCF9]/20">
                <span class="material-symbols-outlined text-2xl">admin_panel_settings</span>
            </div>
            <div>
                <span class="text-xl font-extrabold text-white tracking-tight leading-none block">Nusaflight</span>
                <span class="text-[9px] font-bold tracking-[0.2em] text-[#06BCF9] uppercase">Panel Admin Eksekutif</span>
            </div>
        </a>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 space-y-1 overflow-y-auto no-scrollbar pr-0" style="scrollbar-width: none; -ms-overflow-style: none;">
        
        <!-- 1. Ringkasan Dasbor -->
        <a href="admin_dashboard_overview.php" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all <?php echo ($current_admin_page == 'admin_dashboard_overview.php') ? 'bg-[#1E3A8A] text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?>">
            <span class="material-symbols-outlined text-lg">dashboard</span>
            <span>Ringkasan Dasbor</span>
        </a>

        <!-- 2. Status Armada -->
        <a href="fleet_status_overview.php" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all <?php echo ($current_admin_page == 'fleet_status_overview.php') ? 'bg-[#1E3A8A] text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?>">
            <span class="material-symbols-outlined text-lg">flight_class</span>
            <span>Status Armada</span>
        </a>

        <!-- 3. Logistik Penerbangan -->
        <a href="flight_management.php" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all <?php echo ($current_admin_page == 'flight_management.php') ? 'bg-[#1E3A8A] text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?>">
            <span class="material-symbols-outlined text-lg">timeline</span>
            <span>Jadwal Penerbangan</span>
        </a>

        <!-- 4. Manajemen Kru -->
        <a href="crew_management_portal.php" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all <?php echo ($current_admin_page == 'crew_management_portal.php') ? 'bg-[#1E3A8A] text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?>">
            <span class="material-symbols-outlined text-lg">groups</span>
            <span>Manajemen Kru</span>
        </a>

        <!-- 5. Laporan Keuangan -->
        <a href="financial_performance_reports.php" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all <?php echo ($current_admin_page == 'financial_performance_reports.php') ? 'bg-[#1E3A8A] text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?>">
            <span class="material-symbols-outlined text-lg">payments</span>
            <span>Laporan Keuangan</span>
        </a>

        <!-- 6. Tamu & Penumpang -->
        <a href="user_management.php" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all <?php echo ($current_admin_page == 'user_management.php') ? 'bg-[#1E3A8A] text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?>">
            <span class="material-symbols-outlined text-lg">people</span>
            <span>Data Penumpang</span>
        </a>

        <!-- 7. Pengaturan Sistem -->
        <a href="system_settings_controls.php" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all <?php echo ($current_admin_page == 'system_settings_controls.php') ? 'bg-[#1E3A8A] text-white shadow-md' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?>">
            <span class="material-symbols-outlined text-lg">settings</span>
            <span>Pengaturan Sistem</span>
        </a>

    </nav>

    <!-- Bottom Actions -->
    <div class="pt-4 border-t border-slate-800 space-y-2">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold text-[#06BCF9] bg-[#06BCF9]/10 hover:bg-[#06BCF9]/20 transition-colors">
            <span class="material-symbols-outlined text-base">public</span>
            <span>Lihat Web Nusaflight</span>
        </a>

        <a href="logout.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition-colors">
            <span class="material-symbols-outlined text-base">logout</span>
            <span>Keluar Sesi Admin</span>
        </a>
    </div>

</aside>

<!-- Universal Interactive Admin Suite Script -->
<script src="components/admin_interactivity.js"></script>
