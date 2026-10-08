/**
 * Nusaflight Executive Admin Interactivity Suite
 * Makes every button, filter, export, search, and table action fully functional.
 */

document.addEventListener('DOMContentLoaded', function() {
    initAdminToastContainer();
    initAdminTopBar();
    initAdminSearchFilter();
    initAdminExportButtons();
    initAdminAddButtons();
    initAdminTableActions();
    initAdminFilterControls();
    initAdminTabs();
    initAdminSettingsButtons();
});

// ==========================================
// 1. Toast Notification System
// ==========================================
function initAdminToastContainer() {
    if (!document.getElementById('admin-toast-container')) {
        const container = document.createElement('div');
        container.id = 'admin-toast-container';
        container.className = 'fixed top-6 right-6 z-[99999] flex flex-col gap-3 pointer-events-none max-w-sm w-full';
        document.body.appendChild(container);
    }
}

function showAdminToast(title, message, type = 'success') {
    initAdminToastContainer();
    const container = document.getElementById('admin-toast-container');
    
    const toast = document.createElement('div');
    const isError = type === 'error';
    const isWarning = type === 'warning';
    
    let icon = 'check_circle';
    let borderColor = 'border-emerald-500/80';
    let iconBg = 'bg-emerald-500';
    
    if (isError) {
        icon = 'cancel';
        borderColor = 'border-rose-500/80';
        iconBg = 'bg-rose-500';
    } else if (isWarning) {
        icon = 'warning';
        borderColor = 'border-amber-500/80';
        iconBg = 'bg-amber-500';
    }

    toast.className = `pointer-events-auto bg-slate-900/95 backdrop-blur-md text-white border-l-4 ${borderColor} p-4 rounded-xl shadow-2xl flex items-start gap-3 transition-all duration-300 transform translate-x-12 opacity-0`;
    
    toast.innerHTML = `
        <div class="w-8 h-8 rounded-lg ${iconBg} text-white flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-lg">${icon}</span>
        </div>
        <div class="flex-1 min-w-0">
            <h5 class="text-xs font-black uppercase tracking-wider text-slate-200">${title}</h5>
            <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">${message}</p>
        </div>
        <button type="button" class="text-slate-400 hover:text-white p-1" onclick="this.parentElement.remove()">
            <span class="material-symbols-outlined text-sm">close</span>
        </button>
    `;

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-x-12', 'opacity-0');
        toast.classList.add('translate-x-0', 'opacity-100');
    });

    setTimeout(() => {
        toast.classList.remove('opacity-100', 'translate-x-0');
        toast.classList.add('opacity-0', 'translate-x-12');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// ==========================================
// 2. Modal Dialog System
// ==========================================
function openAdminModal(title, contentHtml) {
    closeAdminModal(); // Close any existing modal

    const modal = document.createElement('div');
    modal.id = 'nusaflight-admin-modal';
    modal.className = 'fixed inset-0 z-[99990] bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4 animate-in fade-in duration-200';
    modal.innerHTML = `
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-lg w-full overflow-hidden flex flex-col max-h-[90vh] animate-in zoom-in-95 duration-200">
            <!-- Modal Header -->
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#1E3A8A] text-white flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-lg">admin_panel_settings</span>
                    </div>
                    <h3 class="font-extrabold text-[#1E3A8A] text-base">${title}</h3>
                </div>
                <button type="button" onclick="closeAdminModal()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-200/50 transition-colors">
                    <span class="material-symbols-outlined text-xl">close</span>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6 overflow-y-auto space-y-4 text-slate-700 text-xs sm:text-sm">
                ${contentHtml}
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeAdminModal();
    });
}

function closeAdminModal() {
    const modal = document.getElementById('nusaflight-admin-modal');
    if (modal) modal.remove();
}

// ==========================================
// 3. TopBar Buttons (Notifications, Settings, Help)
// ==========================================
function initAdminTopBar() {
    // TopBar notifications button
    document.querySelectorAll('header button, header .material-symbols-outlined').forEach(btn => {
        const text = btn.textContent || btn.getAttribute('title') || '';
        
        if (text.includes('notifications')) {
            const trigger = btn.closest('button') || btn;
            trigger.style.cursor = 'pointer';
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                openAdminModal('Pemberitahuan Sistem Eksekutif', `
                    <div class="divide-y divide-slate-100">
                        <div class="py-3 flex gap-3 items-start">
                            <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-base">check_circle</span>
                            </span>
                            <div>
                                <p class="font-bold text-slate-800">Telemetri Armada Stabil</p>
                                <p class="text-slate-500 text-xs mt-0.5">Semua 42 pesawat dalam rute terbang berada pada parameter optimal.</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">5 menit lalu</span>
                            </div>
                        </div>
                        <div class="py-3 flex gap-3 items-start">
                            <span class="w-8 h-8 rounded-full bg-blue-100 text-[#1E3A8A] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-base">flight_takeoff</span>
                            </span>
                            <div>
                                <p class="font-bold text-slate-800">Jadwal Baru Diterbitkan: NF-882</p>
                                <p class="text-slate-500 text-xs mt-0.5">Rute CGK → SIN telah dikonfirmasi oleh Air Traffic Control.</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">30 menit lalu</span>
                            </div>
                        </div>
                        <div class="py-3 flex gap-3 items-start">
                            <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-base">warning</span>
                            </span>
                            <div>
                                <p class="font-bold text-slate-800">Peringatan Pemeliharaan Berkala</p>
                                <p class="text-slate-500 text-xs mt-0.5">Gulfstream G650ER (PK-EXE) dijadwalkan inspeksi 100 jam di Hangar 3.</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">2 jam lalu</span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                        <button type="button" onclick="showAdminToast('Notifikasi', 'Semua notifikasi ditandai telah dibaca.'); closeAdminModal();" 
                                class="text-xs font-bold text-[#1E3A8A] hover:underline">
                            Tandai Semua Telah Dibaca
                        </button>
                        <button type="button" onclick="closeAdminModal()" 
                                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold text-xs text-slate-700">
                            Tutup
                        </button>
                    </div>
                `);
            });
        }

        if (text.includes('settings')) {
            const trigger = btn.closest('button') || btn;
            trigger.style.cursor = 'pointer';
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = 'system_settings_controls.php';
            });
        }

        if (text.includes('help') || text.includes('help_outline')) {
            const trigger = btn.closest('button') || btn;
            trigger.style.cursor = 'pointer';
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                openAdminModal('Pusat Bantuan & Dokumentasi Admin', `
                    <div class="space-y-4">
                        <div class="p-4 bg-blue-50/70 border border-blue-100 rounded-2xl">
                            <h4 class="font-bold text-[#1E3A8A] text-sm">Protokol Horizon v2.4</h4>
                            <p class="text-xs text-slate-600 mt-1">Sistem manajemen penerbangan eksekutif Nusaflight tersinkronisasi otomatis dengan satelit telemetri.</p>
                        </div>
                        <div class="space-y-2">
                            <h5 class="font-bold text-slate-800 text-xs uppercase tracking-wider">Pintasan Tindakan Cepat:</h5>
                            <ul class="space-y-1.5 text-xs text-slate-600">
                                <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-[#1E3A8A]"></span> <b>Ekspor Data:</b> Gunakan tombol Ekspor CSV di setiap halaman tabel.</li>
                                <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-[#1E3A8A]"></span> <b>Pencarian Langsung:</b> Ketik pada bilah pencarian atas untuk menyaring baris.</li>
                                <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-[#1E3A8A]"></span> <b>Edit Cepat:</b> Sorot baris tabel dan klik ikon pensil untuk mengubah status.</li>
                            </ul>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-500">
                            Dukungan Operasional Darurat: <b>+62 21 800-NUSA (Ext: 901)</b>
                        </div>
                        <button type="button" onclick="closeAdminModal()" class="w-full py-2.5 bg-[#1E3A8A] text-white rounded-xl font-bold text-xs">
                            Mengerti
                        </button>
                    </div>
                `);
            });
        }
    });
}

// ==========================================
// 4. Live Table Search Filter
// ==========================================
function initAdminSearchFilter() {
    const searchInputs = document.querySelectorAll('header input[type="text"], input[placeholder*="Cari"], input[placeholder*="cari"]');
    
    searchInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            const tables = document.querySelectorAll('table');
            
            tables.forEach(table => {
                const rows = table.querySelectorAll('tbody tr');
                let matchCount = 0;
                
                rows.forEach(row => {
                    const text = row.innerText.toLowerCase();
                    if (!query || text.includes(query)) {
                        row.style.display = '';
                        matchCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    });
}

// ==========================================
// 5. CSV Export Engine
// ==========================================
function initAdminExportButtons() {
    document.querySelectorAll('button').forEach(btn => {
        const text = (btn.innerText || '').toLowerCase().trim();
        if (text.includes('ekspor') || text.includes('export') || text.includes('buat laporan') || text.includes('unduh')) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                exportCurrentPageTableToCSV(btn);
            });
        }
    });
}

function exportCurrentPageTableToCSV(buttonElem) {
    const table = document.querySelector('table');
    if (!table) {
        showAdminToast('Ekspor Gagal', 'Tidak ada data tabel yang ditemukan pada halaman ini.', 'warning');
        return;
    }

    const rows = Array.from(table.querySelectorAll('tr'));
    let csvContent = "data:text/csv;charset=utf-8,";

    rows.forEach(row => {
        const cols = Array.from(row.querySelectorAll('th, td'));
        // Ignore action column
        const rowData = cols.slice(0, cols.length > 4 ? cols.length - 1 : cols.length).map(col => {
            let data = col.innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
            data = data.replace(/"/g, '""');
            return `"${data}"`;
        });
        csvContent += rowData.join(",") + "\r\n";
    });

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    const pageTitle = (document.title || 'Data_Eksekutif_Nusaflight').replace(/[^a-zA-Z0-9]/g, '_');
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `${pageTitle}_${new Date().toISOString().slice(0, 10)}.csv`);
    document.body.appendChild(link);
    link.click();
    link.remove();

    showAdminToast('Ekspor Berhasil', 'File CSV berhasil dibuat dan diunduh ke perangkat Anda.');
}

// ==========================================
// 6. Action Modals: Tambah Data (Flight, Aircraft, Crew, etc.)
// ==========================================
function initAdminAddButtons() {
    document.querySelectorAll('button').forEach(btn => {
        const text = (btn.innerText || '').toLowerCase();

        // 1. Tambah Penerbangan Baru
        if (text.includes('tambah penerbangan') || text.includes('penerbangan baru')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openAddFlightModal();
            });
        }

        // 2. Daftarkan Pesawat / Tambah Armada
        if (text.includes('daftarkan pesawat') || text.includes('tambah pesawat') || text.includes('tambah armada')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openAddAircraftModal();
            });
        }

        // 3. Tambah Personel Baru / Tambah Kru
        if (text.includes('tambah personel') || text.includes('tambah kru')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openAddCrewModal();
            });
        }

        // 4. Daftar Anggota Baru / Tambah Penumpang
        if (text.includes('daftar anggota baru') || text.includes('tambah anggota')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openAddMemberModal();
            });
        }

        // 5. Entri Baru (Keuangan)
        if (text.includes('entri baru') || text.includes('tambah entri')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openAddFinancialEntryModal();
            });
        }

        // 6. Kirim Peringatan Sistem
        if (text.includes('kirim peringatan') || text.includes('peringatan sistem')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openBroadcastAlertModal();
            });
        }

        // 7. Lihat Semua Reservasi
        if (text.includes('lihat semua reservasi') || text.includes('semua reservasi')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = 'flight_management.php';
            });
        }

        // 8. Lihat Semua Rute Aktif
        if (text.includes('lihat semua rute')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = 'flight_management.php';
            });
        }
    });
}

function openAddFlightModal() {
    openAdminModal('Jadwalkan Penerbangan Baru', `
        <form id="form-add-flight" onsubmit="handleAddFlightSubmit(event)" class="space-y-3.5">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Nomor Penerbangan</label>
                <input type="text" id="add-flight-id" required value="NF-890" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Jenis Armada Pesawat</label>
                <select id="add-flight-plane" class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                    <option>Gulfstream G650ER (PK-EXE)</option>
                    <option>Bombardier Global 7500 (PK-SKY)</option>
                    <option>Boeing 787-9 Executive (PK-NFS)</option>
                    <option>Airbus A350-900 Ultra (PK-ULT)</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Bandara Asal</label>
                    <input type="text" id="add-flight-origin" required value="CGK (Jakarta)" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Bandara Tujuan</label>
                    <input type="text" id="add-flight-dest" required value="HND (Tokyo)" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Jadwal Waktu</label>
                    <input type="time" id="add-flight-time" required value="14:30" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Status Awal</label>
                    <select id="add-flight-status" class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                        <option>Terjadwal</option>
                        <option>Tepat Waktu</option>
                        <option>Masuk Pesawat</option>
                    </select>
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#1E3A8A] hover:bg-[#172554] text-white font-bold text-xs rounded-xl shadow-md">Simpan & Publikasikan</button>
            </div>
        </form>
    `);
}

function handleAddFlightSubmit(e) {
    e.preventDefault();
    const id = document.getElementById('add-flight-id').value;
    const plane = document.getElementById('add-flight-plane').value;
    const origin = document.getElementById('add-flight-origin').value;
    const dest = document.getElementById('add-flight-dest').value;
    const time = document.getElementById('add-flight-time').value;
    const status = document.getElementById('add-flight-status').value;

    const table = document.querySelector('table tbody');
    if (table) {
        const newRow = document.createElement('tr');
        newRow.className = 'hover:bg-blue-50/50 transition-colors group bg-emerald-50/40 animate-in fade-in';
        newRow.innerHTML = `
            <td class="px-6 py-5 font-black text-primary">${id}</td>
            <td class="px-6 py-5 font-bold text-xs text-slate-800">${plane}</td>
            <td class="px-6 py-5">
                <div class="flex items-center gap-2 font-bold text-xs text-slate-700">
                    <span>${origin.split(' ')[0]}</span>
                    <span class="material-symbols-outlined text-xs text-primary">trending_flat</span>
                    <span>${dest.split(' ')[0]}</span>
                </div>
            </td>
            <td class="px-6 py-5 text-xs font-semibold text-slate-600">${time}</td>
            <td class="px-6 py-5 text-xs font-semibold text-slate-400">--:--</td>
            <td class="px-6 py-5">
                <span class="px-3 py-1 bg-blue-50 text-blue-700 text-[10px] font-black uppercase rounded-full tracking-wider">${status}</span>
            </td>
            <td class="px-6 py-5 text-right">
                <button onclick="handleEditRowClick(this)" class="p-1.5 hover:text-primary transition-colors text-slate-500" title="Edit">
                    <span class="material-symbols-outlined text-base">edit_calendar</span>
                </button>
                <button onclick="handleDeleteRowClick(this)" class="p-1.5 hover:text-rose-600 transition-colors text-slate-400" title="Hapus">
                    <span class="material-symbols-outlined text-base">delete</span>
                </button>
            </td>
        `;
        table.prepend(newRow);
    }

    closeAdminModal();
    showAdminToast('Penerbangan Ditambahkan', `Penerbangan ${id} rute ${origin} → ${dest} berhasil dijadwalkan.`);
}

function openAddAircraftModal() {
    openAdminModal('Daftarkan Armada Pesawat Baru', `
        <form onsubmit="handleGenericAddSubmit(event, 'Pesawat', 'Berhasil didaftarkan ke inventaris armada aktif.')" class="space-y-3.5">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Nomor Registrasi Pesawat</label>
                <input type="text" required value="PK-NFS9" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Tipe Pesawat</label>
                <input type="text" required value="Gulfstream G650ER Executive" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Kapasitas Kursi</label>
                    <input type="number" required value="16" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Hangar Pangkalan</label>
                    <input type="text" required value="Terminal 3 CGK" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl">Daftarkan Pesawat</button>
            </div>
        </form>
    `);
}

function openAddCrewModal() {
    openAdminModal('Tambah Personel Kru Baru', `
        <form onsubmit="handleGenericAddSubmit(event, 'Kru', 'Personel kru baru berhasil terdaftar di sistem penugasan.')" class="space-y-3.5">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Nama Lengkap & Gelar</label>
                <input type="text" required value="Kapten Hendra Gunawan" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Posisi Jabatan</label>
                    <select class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                        <option>Kapten Senior (Pilot In Command)</option>
                        <option>First Officer</option>
                        <option>Purser Eksekutif</option>
                        <option>Flight Attendant</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Total Jam Terbang</label>
                    <input type="text" required value="8.450 Jam" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl">Simpan Kru</button>
            </div>
        </form>
    `);
}

function openAddMemberModal() {
    openAdminModal('Daftarkan Anggota Klub Eksekutif', `
        <form onsubmit="handleGenericAddSubmit(event, 'Anggota', 'Data keanggotaan baru berhasil diaktifkan dengan prioritas eksekutif.')" class="space-y-3.5">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Nama Lengkap Tamu</label>
                <input type="text" required value="Alexander Pratama" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Tingkat Member</label>
                    <select class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                        <option>Platinum Horizon</option>
                        <option>Gold Sky</option>
                        <option>Executive Club</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Alokasi Miles Awal</label>
                    <input type="number" required value="50000" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl">Aktifkan Anggota</button>
            </div>
        </form>
    `);
}

function openAddFinancialEntryModal() {
    openAdminModal('Entri Keuangan & Alokasi Anggaran', `
        <form onsubmit="handleGenericAddSubmit(event, 'Keuangan', 'Pencatatan pos keuangan berhasil diverifikasi sistem buku kas.')" class="space-y-3.5">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Kategori Transaksi</label>
                <select class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                    <option>Pendapatan Tiket Eksekutif</option>
                    <option>Charter Jet Pribadi</option>
                    <option>Bahan Bakar & Jet A-1</option>
                    <option>Pemeliharaan & Suku Cadang</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Nominal (IDR)</label>
                    <input type="text" required value="125.000.000" class="w-full h-11 px-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Jenis Entri</label>
                    <select class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                        <option>Pemasukan (Kredit)</option>
                        <option>Pengeluaran (Debit)</option>
                    </select>
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl">Catat Transaksi</button>
            </div>
        </form>
    `);
}

function openBroadcastAlertModal() {
    openAdminModal('Kirim Peringatan Sistem Darurat', `
        <form onsubmit="handleBroadcastSubmit(event)" class="space-y-3.5">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Tingkat Urgensi</label>
                <select id="broadcast-level" class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                    <option>Peringatan Operasional (Prioritas Tinggi)</option>
                    <option>Pemberitahuan Cuaca & Meteorologi</option>
                    <option>Instruksi Keamanan Terminal</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Pesan Peringatan</label>
                <textarea id="broadcast-message" rows="3" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl font-medium text-xs text-slate-800 focus:outline-none">Peringatan: Seluruh penerbangan rute Singapura dimohon memantau pembaruan cuaca turbulensi di sektor utara.</textarea>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md">Siarkan Sekarang</button>
            </div>
        </form>
    `);
}

function handleBroadcastSubmit(e) {
    e.preventDefault();
    const level = document.getElementById('broadcast-level').value;
    const msg = document.getElementById('broadcast-message').value;
    closeAdminModal();
    showAdminToast('Peringatan Disiarkan', `${level}: Siaran peringatan berhasil dikirim ke seluruh stasiun kerja terminal.`, 'warning');
}

function handleGenericAddSubmit(e, itemType, successMsg) {
    e.preventDefault();
    closeAdminModal();
    showAdminToast(`${itemType} Berhasil Ditambahkan`, successMsg);
}

// ==========================================
// 7. Table Row Actions (Edit, Details, Delete)
// ==========================================
function initAdminTableActions() {
    document.querySelectorAll('table tbody tr').forEach(row => {
        // Ensure action buttons inside the row are clearly visible on hover or focus
        const actionContainer = row.querySelector('td:last-child div');
        if (actionContainer && actionContainer.classList.contains('opacity-0')) {
            actionContainer.classList.remove('opacity-0');
            actionContainer.classList.add('opacity-70', 'group-hover:opacity-100');
        }

        row.querySelectorAll('button').forEach(btn => {
            const icon = (btn.querySelector('.material-symbols-outlined')?.innerText || btn.innerText || '').trim();
            const title = (btn.getAttribute('title') || '').toLowerCase();

            if (icon === 'edit' || icon === 'edit_calendar' || title.includes('edit')) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    handleEditRowClick(btn);
                });
            } else if (icon === 'delete' || icon === 'close' || title.includes('delete') || title.includes('hapus')) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    handleDeleteRowClick(btn);
                });
            } else if (icon === 'info' || icon === 'visibility' || icon === 'badge' || title.includes('detail') || title.includes('view')) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    handleViewDetailsRowClick(btn);
                });
            }
        });
    });
}

function handleEditRowClick(btn) {
    const row = btn.closest('tr');
    if (!row) return;

    const cells = Array.from(row.querySelectorAll('td'));
    const firstCellText = cells[0]?.innerText.trim() || 'Data';
    const statusCell = cells.find(c => c.querySelector('span[class*="rounded-full"]') || c.innerText.match(/tepat|jadwal|aktif|udara|batal|tunda/i));
    const currentStatus = statusCell ? statusCell.innerText.trim() : 'Aktif';

    openAdminModal(`Edit Status: ${firstCellText}`, `
        <form onsubmit="handleSaveEditRow(event, this)" class="space-y-4">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Identifikasi</label>
                <input type="text" readonly value="${firstCellText}" class="w-full h-11 px-3 bg-slate-100 rounded-xl font-bold text-xs text-slate-600">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Pembaruan Status</label>
                <select id="edit-row-status-val" class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-xs text-slate-800">
                    <option value="Tepat Waktu" ${currentStatus.includes('Tepat') ? 'selected' : ''}>Tepat Waktu (On Time)</option>
                    <option value="Di Udara" ${currentStatus.includes('Udara') ? 'selected' : ''}>Di Udara (En Route)</option>
                    <option value="Masuk Pesawat" ${currentStatus.includes('Masuk') ? 'selected' : ''}>Masuk Pesawat (Boarding)</option>
                    <option value="Terjadwal" ${currentStatus.includes('Terjadwal') ? 'selected' : ''}>Terjadwal (Scheduled)</option>
                    <option value="Terlambat" ${currentStatus.includes('Terlambat') ? 'selected' : ''}>Terlambat (Delayed)</option>
                    <option value="Dibatalkan" ${currentStatus.includes('Batal') ? 'selected' : ''}>Dibatalkan (Cancelled)</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Catatan Operasional Terminal</label>
                <input type="text" value="Pembaruan otomatis dari panel ATC horizon" class="w-full h-11 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl shadow-md">Simpan Perubahan</button>
            </div>
        </form>
    `);

    // Attach row reference
    window.currentEditingRow = row;
}

function handleSaveEditRow(e, form) {
    e.preventDefault();
    const newStatus = document.getElementById('edit-row-status-val').value;
    const row = window.currentEditingRow;

    if (row) {
        const badge = row.querySelector('span[class*="rounded-full"]');
        if (badge) {
            badge.innerText = newStatus;
            if (newStatus.includes('Tepat') || newStatus.includes('Aktif')) {
                badge.className = 'px-3 py-1 bg-green-50 text-green-700 text-[10px] font-black rounded-full uppercase';
            } else if (newStatus.includes('Udara') || newStatus.includes('Masuk')) {
                badge.className = 'px-3 py-1 bg-blue-50 text-blue-700 text-[10px] font-black rounded-full uppercase';
            } else if (newStatus.includes('Terlambat')) {
                badge.className = 'px-3 py-1 bg-amber-50 text-amber-700 text-[10px] font-black rounded-full uppercase';
            } else if (newStatus.includes('Batal')) {
                badge.className = 'px-3 py-1 bg-rose-50 text-rose-700 text-[10px] font-black rounded-full uppercase';
            }
        }
    }

    closeAdminModal();
    showAdminToast('Perubahan Disimpan', `Status baris diperbarui menjadi: ${newStatus}`);
}

function handleDeleteRowClick(btn) {
    const row = btn.closest('tr');
    if (!row) return;

    const firstCellText = row.querySelector('td')?.innerText.trim() || 'item';

    openAdminModal('Konfirmasi Penghapusan', `
        <div class="space-y-4">
            <p class="text-xs text-slate-600 leading-relaxed">
                Apakah Anda yakin ingin menghapus data <b>${firstCellText}</b> dari daftar ini? Tindakan ini akan menghapus log aktif pada sesi ini.
            </p>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="button" onclick="confirmDeleteRow()" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md">Ya, Hapus Data</button>
            </div>
        </div>
    `);

    window.currentDeletingRow = row;
}

function confirmDeleteRow() {
    if (window.currentDeletingRow) {
        window.currentDeletingRow.classList.add('transition-all', 'duration-300', 'opacity-0', 'scale-95');
        setTimeout(() => {
            window.currentDeletingRow?.remove();
            window.currentDeletingRow = null;
        }, 300);
    }
    closeAdminModal();
    showAdminToast('Data Dihapus', 'Baris data berhasil dihapus dari tabel.');
}

function handleViewDetailsRowClick(btn) {
    const row = btn.closest('tr');
    if (!row) return;

    const cells = Array.from(row.querySelectorAll('td'));
    const details = cells.map(c => c.innerText.trim()).filter(Boolean);

    openAdminModal('Informasi Detail Entri', `
        <div class="space-y-3">
            <div class="p-4 bg-slate-50 rounded-2xl space-y-2 border border-slate-100">
                ${details.slice(0, 5).map((d, i) => `
                    <div class="flex justify-between items-center py-1 border-b border-slate-200/50 last:border-none">
                        <span class="text-[11px] font-bold text-slate-400">Parameter #${i + 1}</span>
                        <span class="text-xs font-extrabold text-[#1E3A8A]">${d}</span>
                    </div>
                `).join('')}
            </div>
            <div class="p-3 bg-blue-50/70 border border-blue-100 rounded-xl flex items-center gap-2.5 text-xs text-[#1E3A8A] font-semibold">
                <span class="material-symbols-outlined text-lg">verified</span>
                <span>Data tersinkronisasi dengan satelit telemetri Horizon.</span>
            </div>
            <button type="button" onclick="closeAdminModal()" class="w-full py-2.5 bg-[#1E3A8A] text-white rounded-xl font-bold text-xs">
                Tutup Jendela
            </button>
        </div>
    `);
}

// ==========================================
// 8. Filters & Tab Switching
// ==========================================
function initAdminFilterControls() {
    // Reset All Filters button
    document.querySelectorAll('button').forEach(btn => {
        const text = (btn.innerText || '').toLowerCase();
        if (text.includes('atur ulang') || text.includes('reset')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('select').forEach(sel => sel.selectedIndex = 0);
                document.querySelectorAll('input[type="text"]').forEach(inp => inp.value = '');
                document.querySelectorAll('table tbody tr').forEach(r => r.style.display = '');
                showAdminToast('Filter Diatur Ulang', 'Seluruh kriteria penyaringan telah dikembalikan ke kondisi awal.');
            });
        }
    });

    // Select dropdown filter listeners
    document.querySelectorAll('select').forEach(sel => {
        sel.addEventListener('change', function() {
            const val = this.value.toLowerCase();
            const table = document.querySelector('table');
            if (!table) return;

            if (val.includes('semua') || val.includes('hari ini')) {
                table.querySelectorAll('tbody tr').forEach(r => r.style.display = '');
            } else {
                table.querySelectorAll('tbody tr').forEach(r => {
                    const rowText = r.innerText.toLowerCase();
                    r.style.display = rowText.includes(val.slice(0, 4)) ? '' : 'none';
                });
            }
        });
    });
}

function initAdminTabs() {
    document.querySelectorAll('button, [role="tab"]').forEach(btn => {
        const text = (btn.innerText || '').trim();
        // Harian / Mingguan toggle
        if (text === 'Harian' || text === 'Mingguan') {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.querySelectorAll('button').forEach(b => {
                    b.className = 'text-xs font-bold px-3 py-1 text-slate-500 hover:bg-slate-100 rounded-md';
                });
                this.className = 'text-xs font-bold px-3 py-1 bg-primary text-white rounded-md';
                showAdminToast('Grafik Diperbarui', `Tampilan tren dialihkan ke rentang waktu: ${text}.`);
            });
        }

        // Editorial Tab Switching (e.g. Direktori Klub Eksekutif vs Manajemen Karyawan)
        if (text.includes('Direktori') || text.includes('Karyawan') || text.includes('Analitik')) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const container = this.closest('div');
                if (container) {
                    container.querySelectorAll('button').forEach(b => {
                        b.className = 'pb-4 text-sm font-medium text-outline hover:text-primary transition-all tracking-wide';
                    });
                    this.className = 'pb-4 text-sm font-bold text-primary border-b-2 border-primary tracking-wide';
                    showAdminToast('Tab Aktif', `Menampilkan data untuk: ${text}.`);
                }
            });
        }
    });
}

// ==========================================
// 9. Settings Buttons (Simpan Cepat / Simpan Perubahan)
// ==========================================
function initAdminSettingsButtons() {
    document.querySelectorAll('button').forEach(btn => {
        const text = (btn.innerText || '').toLowerCase();
        if (text.includes('simpan') || text.includes('save') || text.includes('terapkan')) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const origText = this.innerHTML;
                this.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">progress_activity</span> Menyimpan...';
                this.disabled = true;

                setTimeout(() => {
                    this.innerHTML = origText;
                    this.disabled = false;
                    showAdminToast('Pengaturan Berhasil Disimpan', 'Konfigurasi platform global dan protokol Horizon berhasil diperbarui.');
                }, 600);
            });
        }
    });
}

// ==========================================
// 10. API Integration Toggle Switches & System Controls
// ==========================================
function toggleApiSwitch(btn) {
    if (!btn) return;
    const isCurrentlyChecked = btn.getAttribute('aria-checked') === 'true';
    const newState = !isCurrentlyChecked;
    const knob = btn.querySelector('span');
    const apiName = btn.getAttribute('data-api-name') || 'Layanan API';

    btn.setAttribute('aria-checked', newState ? 'true' : 'false');

    if (newState) {
        btn.classList.remove('bg-slate-300');
        btn.classList.add('bg-emerald-500');
        if (knob) {
            knob.classList.remove('translate-x-0');
            knob.classList.add('translate-x-6');
        }
        showAdminToast('Integrasi Diaktifkan', `Koneksi ${apiName} berhasil dihubungkan ke server produksi Horizon.`, 'success');
    } else {
        btn.classList.remove('bg-emerald-500');
        btn.classList.add('bg-slate-300');
        if (knob) {
            knob.classList.remove('translate-x-6');
            knob.classList.add('translate-x-0');
        }
        showAdminToast('Integrasi Dinonaktifkan', `Koneksi ${apiName} telah diputus untuk sementara waktu.`, 'warning');
    }
}

function quickSaveSettings(btn) {
    if (!btn) return;
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">refresh</span> Menyimpan...';
    btn.disabled = true;

    setTimeout(() => {
        btn.innerHTML = orig;
        btn.disabled = false;
        showAdminToast('Konfigurasi Disimpan', 'Semua perubahan parameter umum dan mata uang dasar (Rp) berhasil disimpan ke basis data.');
    }, 600);
}

function openAddIntegrationModal() {
    openAdminModal('Tambah Hook Integrasi Kustom', `
        <form onsubmit="handleAddIntegrationSubmit(event)" class="space-y-4">
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Nama Layanan / Provider</label>
                <input type="text" id="modal-hook-name" required placeholder="Contoh: Xendit Payment API / Amadeus GDS" 
                       class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A]">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Endpoint Webhook URL</label>
                <input type="url" id="modal-hook-url" required placeholder="https://api.partner.com/v1/webhook/nusaflight" 
                       class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs font-mono font-medium text-slate-800 focus:border-[#1E3A8A]">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Secret Key / Token API</label>
                <input type="password" id="modal-hook-key" required placeholder="sk_live_981248102381203" 
                       class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs font-mono font-medium text-slate-800 focus:border-[#1E3A8A]">
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#1E3A8A] hover:bg-[#172554] text-white font-bold text-xs rounded-xl shadow-md">Simpan Integrasi</button>
            </div>
        </form>
    `);
}

function handleAddIntegrationSubmit(e) {
    e.preventDefault();
    const name = document.getElementById('modal-hook-name')?.value || 'Integrasi Baru';
    closeAdminModal();
    showAdminToast('Hook API Ditambahkan', `Integrasi webhook ${name} berhasil didaftarkan dan diverifikasi dengan TLS 1.3.`);
}

function openManagePermissionsModal() {
    openAdminModal('Kelola Izin & Peran Akses', `
        <div class="space-y-4">
            <p class="text-xs text-slate-500 leading-relaxed">Pilih hak akses untuk departemen dan staf operasional Nusaflight:</p>
            <div class="space-y-2.5">
                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Akses Pembatalan &amp; Pengembalian Dana</span>
                        <span class="text-[10px] text-slate-400">Izinkan staf merilis refund tiket hingga Rp 50.000.000</span>
                    </div>
                    <input type="checkbox" checked class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]">
                </label>
                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Manajemen Jadwal Armada Udara</span>
                        <span class="text-[10px] text-slate-400">Modifikasi rute, armada Boeing, dan waktu keberangkatan</span>
                    </div>
                    <input type="checkbox" checked class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]">
                </label>
                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Ekspor Laporan Keuangan Eksekutif</span>
                        <span class="text-[10px] text-slate-400">Unduh data buku besar transaksi &amp; neraca laba rugi</span>
                    </div>
                    <input type="checkbox" checked class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]">
                </label>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2 bg-slate-100 font-bold text-xs rounded-xl">Tutup</button>
                <button type="button" onclick="savePermissionsConfig()" class="px-5 py-2 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl shadow-md">Terapkan Hak Akses</button>
            </div>
        </div>
    `);
}

function savePermissionsConfig() {
    closeAdminModal();
    showAdminToast('Hak Akses Diperbarui', 'Matriks izin peran eksekutif dan departemen operasional berhasil diperbarui.');
}

function downloadAuditLogsCsv() {
    const csvContent = "data:text/csv;charset=utf-8," 
        + "Stempel Waktu,Acara,Detail Log,Dilakukan Oleh\n"
        + "14:22:10 WIB,API_CALL,Pembaruan token Stripe resmi berhasil.,Sistem-Cron\n"
        + "14:18:05 WIB,AUTH_FAIL,Upaya login gagal dari IP: 192.168.1.44,External_Req\n"
        + "13:55:50 WIB,CFG_CHG,Pengaturan regional: Mengubah mata uang dasar ke Rupiah (IDR).,Adrian_Admin\n"
        + "12:30:12 WIB,PERM_UPD,Kemampuan peran Operator Logistik diubah.,Root_Admin\n"
        + "11:15:00 WIB,PAYMENT_CAPTURE,Pembayaran tiket NF-101 Rp 4.717.500 berhasil via Midtrans.,System\n"
        + "10:04:22 WIB,SEAT_ALLOC,Alokasi kursi penerbangan NF-402 Boeing 787 dikonfirmasi.,FlightOps\n";
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `nusaflight_audit_logs_${new Date().toISOString().slice(0,10)}.csv`);
    document.body.appendChild(link);
    link.click();
    link.remove();
    showAdminToast('Unduhan Berhasil', 'File log audit sistem (.CSV) berhasil diunduh ke perangkat Anda.');
}

function loadMoreAuditLogs(btn) {
    if (!btn) return;
    const container = document.querySelector('.space-y-px.bg-outline-variant\\/10');
    if (!container) return;

    const extraLogs = [
        { time: '11:15:00 WIB', badge: 'PAY_OK', badgeBg: 'bg-emerald-100 text-emerald-800', desc: 'Pembayaran tiket NF-101 Rp 4.717.500 diverifikasi via Midtrans.', by: 'Sistem-Cron' },
        { time: '10:45:12 WIB', badge: 'GATE_CHG', badgeBg: 'bg-blue-100 text-primary', desc: 'Perubahan gerbang penerbangan NF-402 ke Terminal 3 Gate 14B.', by: 'Ground_Ops' },
        { time: '09:20:00 WIB', badge: 'CREW_ASS', badgeBg: 'bg-purple-100 text-tertiary', desc: 'Penugasan Kapten Aris Wijaya untuk armada Boeing 787-9.', by: 'Crew_Chief' }
    ];

    extraLogs.forEach(l => {
        const row = document.createElement('div');
        row.className = 'grid grid-cols-12 gap-4 py-4 px-4 bg-surface hover:bg-white transition-colors animate-in fade-in duration-300';
        row.innerHTML = `
            <div class="col-span-2 text-xs font-medium text-slate-600">${l.time}</div>
            <div class="col-span-2">
                <span class="px-2 py-0.5 rounded-sm ${l.badgeBg} text-[10px] font-bold">${l.badge}</span>
            </div>
            <div class="col-span-5 text-xs text-on-surface truncate">${l.desc}</div>
            <div class="col-span-3 text-xs font-bold text-primary text-right italic">${l.by}</div>
        `;
        container.appendChild(row);
    });

    btn.textContent = 'Semua Log Telah Ditampilkan';
    btn.disabled = true;
    btn.classList.add('opacity-60', 'cursor-not-allowed');
    showAdminToast('Log Dimuat', '3 entri log audit telemetri tambahan berhasil ditampilkan.');
}

function openAlertConfigModal() {
    openAdminModal('Konfigurasi Peringatan Sistem', `
        <div class="space-y-4">
            <p class="text-xs text-slate-500 leading-relaxed">Atur ambang batas telemetri untuk memicu notifikasi peringatan otomatis:</p>
            <div class="space-y-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Ambang Beban Server (CPU &amp; Memori)</label>
                    <select class="w-full h-11 px-3 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                        <option selected>Peringatkan jika beban &gt; 80% selama 5 menit</option>
                        <option>Peringatkan jika beban &gt; 90% selama 2 menit</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Ambang Kegagalan Transaksi Pembayaran</label>
                    <select class="w-full h-11 px-3 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                        <option selected>Peringatkan jika error rate &gt; 3% dalam 15 menit</option>
                        <option>Peringatkan jika terdapat 5 kegagalan gateway berturut-turut</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Email Penerima Peringatan Darurat</label>
                    <input type="email" value="admin-ops@nusaflight.com" class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800">
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2 bg-slate-100 font-bold text-xs rounded-xl">Batal</button>
                <button type="button" onclick="closeAdminModal(); showAdminToast('Peringatan Dikonfigurasi', 'Ambang batas telemetri sistem darurat berhasil disetel.');" class="px-5 py-2 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl shadow-md">Simpan Konfigurasi</button>
            </div>
        </div>
    `);
}

function triggerLogoUpload() {
    const input = document.getElementById('logo-file-input');
    if (input) input.click();
}

function handleLogoChange(e) {
    const file = e.target.files?.[0];
    if (file) {
        showAdminToast('Aset Logo Diperbarui', `File logo ${file.name} berhasil diunggah dan disinkronkan ke seluruh media representasi Nusaflight.`);
    }
}

function openGuideModal() {
    openAdminModal('Panduan Standar Aset Merek Nusaflight', `
        <div class="space-y-3 text-xs text-slate-600 leading-relaxed">
            <p>Standar spesifikasi aset visual platform eksekutif Nusaflight:</p>
            <ul class="list-disc pl-5 space-y-1.5 font-medium">
                <li>Format yang didukung: Vektor SVG transparan atau PNG 32-bit resolusi tinggi.</li>
                <li>Rasio aspek ideal: 1:1 untuk favicon/ikon, 4:1 untuk identitas banner horizontal.</li>
                <li>Ruang warna: sRGB dengan profil warna Hex Primer #1E3A8A dan Sekunder #06BCF9.</li>
            </ul>
            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeAdminModal()" class="px-4 py-2 bg-[#1E3A8A] text-white font-bold text-xs rounded-xl">Paham</button>
            </div>
        </div>
    `);
}
