<!-- Nusaflight Universal Footer -->
<footer class="w-full bg-slate-900 text-slate-300 pt-16 pb-10 border-t border-slate-800 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
            
            <!-- Brand & Tagline -->
            <div class="lg:col-span-2 space-y-4">
                <a href="index.php" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#1E3A8A] to-[#06BCF9] flex items-center justify-center text-white shadow-md">
                        <span class="material-symbols-outlined text-2xl">flight_takeoff</span>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold text-white tracking-tight leading-none block">Nusaflight</span>
                        <span class="text-[9px] font-bold tracking-[0.2em] text-[#06BCF9] uppercase">Kemewahan Perjalanan Udara</span>
                    </div>
                </a>
                <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                    Menghubungkan keindahan nusantara dan destinasi global terkemuka dengan kenyamanan kelas eksekutif, keandalan waktu, dan pelayanan sepenuh hati.
                </p>
                <div class="flex items-center gap-3 pt-2">
                    <a href="javascript:void(0)" onclick="alert('Mengunjungi Twitter / X @Nusaflight')" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-[#06BCF9] hover:text-slate-950 flex items-center justify-center text-slate-400 transition-all">
                        <span class="material-symbols-outlined text-sm">public</span>
                    </a>
                    <a href="javascript:void(0)" onclick="alert('Mengunjungi Instagram @Nusaflight.id')" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-[#06BCF9] hover:text-slate-950 flex items-center justify-center text-slate-400 transition-all">
                        <span class="material-symbols-outlined text-sm">photo_camera</span>
                    </a>
                    <a href="javascript:void(0)" onclick="alert('Layanan WhatsApp Resmi Nusaflight: +62 811-9876-5432')" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-[#06BCF9] hover:text-slate-950 flex items-center justify-center text-slate-400 transition-all">
                        <span class="material-symbols-outlined text-sm">chat</span>
                    </a>
                    <a href="javascript:void(0)" onclick="alert('Email Dukungan 24/7: support@nusaflight.com')" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-[#06BCF9] hover:text-slate-950 flex items-center justify-center text-slate-400 transition-all">
                        <span class="material-symbols-outlined text-sm">mail</span>
                    </a>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-widest text-[#06BCF9]">Layanan Utama</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="index.php" class="hover:text-white transition-colors">Pesan Tiket</a></li>
                    <li><a href="hasil_pencarian_nusaflight_desktop.php" class="hover:text-white transition-colors">Jadwal & Tarif</a></li>
                    <li><a href="check_in_nusaflight_clean.php" class="hover:text-white transition-colors">Check-in Mandiri</a></li>
                    <li><a href="status_penerbangan_nusaflight_clean.php" class="hover:text-white transition-colors">Status Penerbangan</a></li>
                    <li><a href="konfirmasi_pemesanan_desktop_1.php" class="hover:text-white transition-colors">E-Tiket & Boarding Pass</a></li>
                </ul>
            </div>

            <!-- Dukungan & Kebijakan -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-widest text-[#06BCF9]">Bantuan & Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="javascript:void(0)" onclick="showFooterModal('Pusat Bantuan', 'Layanan bantuan pelanggan Nusaflight siap 24 jam setiap hari melalui call center 1500-888 atau WhatsApp resmi.')" class="hover:text-white transition-colors">Pusat Bantuan</a></li>
                    <li><a href="javascript:void(0)" onclick="showFooterModal('Ketentuan Refund', 'Kebijakan pembatalan fleksibel: Pengembalian dana 100% jika dibatalkan >72 jam sebelum jadwal keberangkatan.')" class="hover:text-white transition-colors">Ketentuan Refund & Reschedule</a></li>
                    <li><a href="javascript:void(0)" onclick="showFooterModal('Kebijakan Bagasi', 'Kabin gratis 7kg, bagasi terdaftar gratis 20kg (Ekonomi) dan 40kg (Bisnis/First Class).')" class="hover:text-white transition-colors">Informasi Bagasi</a></li>
                    <li><a href="javascript:void(0)" onclick="showFooterModal('Syarat & Ketentuan', 'Seluruh transaksi dan penerbangan tunduk pada regulasi penerbangan sipil Indonesia dan standar IATA.')" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="javascript:void(0)" onclick="showFooterModal('Kebijakan Privasi', 'Data pribadi dan informasi pembayaran dilindungi dengan enkripsi SSL 256-bit berstandar internasional.')" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <!-- Newsletter Subscription -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-widest text-[#06BCF9]">Buletin Eksklusif</h4>
                <p class="text-xs text-slate-400">Dapatkan informasi promo flash sale dan rute penerbangan baru langsung di inbox Anda.</p>
                <form id="footer-newsletter-form" class="space-y-2" onsubmit="event.preventDefault(); submitNewsletter();">
                    <div class="relative">
                        <input id="newsletter-email" type="email" required placeholder="Alamat email Anda..." 
                               class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder:text-slate-500 focus:outline-none focus:border-[#06BCF9] transition-all">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#06BCF9] hover:bg-[#009fd6] text-slate-950 font-bold text-xs rounded-xl transition-all shadow-md active:scale-95">
                        Berlangganan Promo
                    </button>
                </form>
                <p id="newsletter-status" class="text-[11px] text-emerald-400 hidden font-medium">✓ Berhasil terdaftar! Cek email konfirmasi Anda.</p>
            </div>
        </div>

        <!-- Bottom Copyright & Credit -->
        <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
            <p>© 2024 Nusaflight Airlines. Seluruh hak cipta dilindungi undang-undang.</p>
            <div class="flex items-center gap-4">
                <span>Versi Sistem 2.4 (Enterprise)</span>
                <span>•</span>
                <span class="flex items-center gap-1 text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span>
                    Sistem Operasional Normal
                </span>
            </div>
        </div>
    </div>
</footer>

<!-- Reusable Simple Modal for Footer / Information -->
<div id="footer-info-modal" class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-slate-800">
        <div class="flex justify-between items-center mb-4">
            <h3 id="footer-modal-title" class="font-extrabold text-lg text-[#1E3A8A]">Informasi</h3>
            <button onclick="closeFooterModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>
        <p id="footer-modal-content" class="text-sm text-slate-600 leading-relaxed mb-6"></p>
        <button onclick="closeFooterModal()" class="w-full py-2.5 bg-[#1E3A8A] text-white font-bold rounded-xl text-sm">Tutup</button>
    </div>
</div>

<script>
function showFooterModal(title, text) {
    document.getElementById('footer-modal-title').textContent = title;
    document.getElementById('footer-modal-content').textContent = text;
    document.getElementById('footer-info-modal').classList.remove('hidden');
}
function closeFooterModal() {
    document.getElementById('footer-info-modal').classList.add('hidden');
}
function submitNewsletter() {
    const email = document.getElementById('newsletter-email').value;
    if (email) {
        document.getElementById('newsletter-status').classList.remove('hidden');
        document.getElementById('newsletter-email').value = '';
        setTimeout(() => {
            const st = document.getElementById('newsletter-status');
            if (st) st.classList.add('hidden');
        }, 5000);
    }
}
</script>
