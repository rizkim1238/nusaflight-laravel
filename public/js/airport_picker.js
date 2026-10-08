/**
 * Nusaflight Airport Autocomplete & Picker Component
 * Fully responsive: desktop anchored popup, mobile modal sheet
 */
const NUSAFLIGHT_AIRPORTS = [
    // Domestik Populer
    { code: 'CGK', city: 'Jakarta', airport: 'Bandara Internasional Soekarno-Hatta', country: 'Indonesia', category: 'Domestik' },
    { code: 'HLP', city: 'Jakarta', airport: 'Bandara Halim Perdanakusuma', country: 'Indonesia', category: 'Domestik' },
    { code: 'DPS', city: 'Denpasar / Bali', airport: 'Bandara I Gusti Ngurah Rai', country: 'Indonesia', category: 'Domestik' },
    { code: 'SUB', city: 'Surabaya', airport: 'Bandara Internasional Juanda', country: 'Indonesia', category: 'Domestik' },
    { code: 'YIA', city: 'Yogyakarta', airport: 'Bandara Internasional Yogyakarta', country: 'Indonesia', category: 'Domestik' },
    { code: 'KNO', city: 'Medan', airport: 'Bandara Internasional Kualanamu', country: 'Indonesia', category: 'Domestik' },
    { code: 'UPG', city: 'Makassar', airport: 'Bandara Sultan Hasanuddin', country: 'Indonesia', category: 'Domestik' },
    { code: 'BPN', city: 'Balikpapan', airport: 'Bandara Sultan Aji Muhammad Sulaiman', country: 'Indonesia', category: 'Domestik' },
    { code: 'SRG', city: 'Semarang', airport: 'Bandara Jenderal Ahmad Yani', country: 'Indonesia', category: 'Domestik' },
    { code: 'SOC', city: 'Solo', airport: 'Bandara Adi Soemarmo', country: 'Indonesia', category: 'Domestik' },
    { code: 'LOP', city: 'Lombok', airport: 'Bandara Internasional Lombok', country: 'Indonesia', category: 'Domestik' },
    { code: 'PLM', city: 'Palembang', airport: 'Bandara Sultan Mahmud Badaruddin II', country: 'Indonesia', category: 'Domestik' },
    { code: 'BTH', city: 'Batam', airport: 'Bandara Hang Nadim', country: 'Indonesia', category: 'Domestik' },
    { code: 'MDC', city: 'Manado', airport: 'Bandara Sam Ratulangi', country: 'Indonesia', category: 'Domestik' },
    { code: 'DJJ', city: 'Jayapura', airport: 'Bandara Sentani', country: 'Indonesia', category: 'Domestik' },
    
    // Internasional Populer
    { code: 'SIN', city: 'Singapura', airport: 'Singapore Changi Airport', country: 'Singapura', category: 'Internasional' },
    { code: 'KUL', city: 'Kuala Lumpur', airport: 'Kuala Lumpur International Airport', country: 'Malaysia', category: 'Internasional' },
    { code: 'HND', city: 'Tokyo', airport: 'Tokyo Haneda International Airport', country: 'Jepang', category: 'Internasional' },
    { code: 'NRT', city: 'Tokyo', airport: 'Narita International Airport', country: 'Jepang', category: 'Internasional' },
    { code: 'KIX', city: 'Osaka', airport: 'Kansai International Airport', country: 'Jepang', category: 'Internasional' },
    { code: 'ICN', city: 'Seoul', airport: 'Incheon International Airport', country: 'Korea Selatan', category: 'Internasional' },
    { code: 'BKK', city: 'Bangkok', airport: 'Suvarnabhumi Airport', country: 'Thailand', category: 'Internasional' },
    { code: 'HKG', city: 'Hong Kong', airport: 'Hong Kong International Airport', country: 'Hong Kong', category: 'Internasional' },
    { code: 'SYD', city: 'Sydney', airport: 'Kingsford Smith Airport', country: 'Australia', category: 'Internasional' },
    { code: 'MEL', city: 'Melbourne', airport: 'Melbourne Airport', country: 'Australia', category: 'Internasional' },
    { code: 'DXB', city: 'Dubai', airport: 'Dubai International Airport', country: 'Uni Emirat Arab', category: 'Internasional' },
    { code: 'DOH', city: 'Doha', airport: 'Hamad International Airport', country: 'Qatar', category: 'Internasional' },
    { code: 'LHR', city: 'London', airport: 'Heathrow Airport', country: 'Inggris', category: 'Internasional' },
    { code: 'CDG', city: 'Paris', airport: 'Charles de Gaulle Airport', country: 'Prancis', category: 'Internasional' },
    { code: 'AMS', city: 'Amsterdam', airport: 'Amsterdam Airport Schiphol', country: 'Belanda', category: 'Internasional' },
    { code: 'SFO', city: 'San Francisco', airport: 'San Francisco International Airport', country: 'Amerika Serikat', category: 'Internasional' }
];

let activeAirportTargetInput = null;
let activeAirportCodeInput = null;
let currentAirportCategory = 'all';

function initAirportPicker() {
    // Inject dropdown element if not exists
    if (!document.getElementById('nusaflight-airport-dropdown')) {
        // Overlay container for mobile sheet & desktop floating popover
        const container = document.createElement('div');
        container.id = 'nusaflight-airport-container';
        container.className = 'hidden';
        container.innerHTML = `
            <!-- Mobile Backdrop (visible only on mobile) -->
            <div id="nusaflight-airport-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-[9998] md:hidden transition-opacity"></div>
            
            <!-- Picker Dialog Box -->
            <div id="nusaflight-airport-dropdown" 
                 class="z-[9999] bg-white shadow-2xl border border-slate-200 text-slate-800 overflow-hidden flex flex-col transition-all duration-200">
                
                <!-- Header / Search Bar -->
                <div class="p-3.5 bg-slate-50 border-b border-slate-100 flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-400 text-xl">search</span>
                    <input id="nusaflight-airport-search" type="text" placeholder="Cari kota, negara, atau kode bandara..." 
                           class="w-full bg-transparent border-none text-xs sm:text-sm font-semibold focus:outline-none placeholder:text-slate-400">
                    <button type="button" onclick="closeAirportDropdown()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200/60 transition-colors" title="Tutup">
                        <span class="material-symbols-outlined text-lg">close</span>
                    </button>
                </div>

                <!-- Category Tabs -->
                <div class="flex border-b border-slate-100 text-xs font-bold text-slate-500 bg-white">
                    <button type="button" onclick="filterAirportCategory('all')" id="tab-airport-all" class="flex-1 py-2.5 text-[#1E3A8A] border-b-2 border-[#1E3A8A] font-bold">Semua</button>
                    <button type="button" onclick="filterAirportCategory('Domestik')" id="tab-airport-dom" class="flex-1 py-2.5 hover:text-[#1E3A8A] transition-colors">Domestik</button>
                    <button type="button" onclick="filterAirportCategory('Internasional')" id="tab-airport-int" class="flex-1 py-2.5 hover:text-[#1E3A8A] transition-colors">Internasional</button>
                </div>

                <!-- List of Airports -->
                <div id="nusaflight-airport-list" class="max-h-[60vh] md:max-h-72 overflow-y-auto divide-y divide-slate-100 p-1.5 overscroll-contain">
                </div>
            </div>
        `;
        document.body.appendChild(container);

        const searchInput = document.getElementById('nusaflight-airport-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                renderAirportList(e.target.value, currentAirportCategory);
            });
        }

        // Close on backdrop click (mobile)
        const backdrop = document.getElementById('nusaflight-airport-backdrop');
        if (backdrop) {
            backdrop.addEventListener('click', closeAirportDropdown);
        }

        // Close on click outside (desktop)
        document.addEventListener('click', (e) => {
            const container = document.getElementById('nusaflight-airport-container');
            const dropdown = document.getElementById('nusaflight-airport-dropdown');
            if (container && !container.classList.contains('hidden') && dropdown && !dropdown.contains(e.target) && !e.target.closest('[data-airport-input]')) {
                closeAirportDropdown();
            }
        });

        // Close immediately on scroll on ANY element to guarantee it NEVER floats or follows the scroll
        window.addEventListener('scroll', () => {
            const container = document.getElementById('nusaflight-airport-container');
            if (container && !container.classList.contains('hidden')) {
                // If on mobile bottom sheet, keep it open unless window scrolled; on desktop close immediately
                if (window.innerWidth >= 768) {
                    closeAirportDropdown();
                }
            }
        }, { capture: true, passive: true });

        // Close on window resize
        window.addEventListener('resize', () => {
            const container = document.getElementById('nusaflight-airport-container');
            if (container && !container.classList.contains('hidden')) {
                closeAirportDropdown();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeAirportDropdown();
        });
    }

    // Attach listeners to all inputs with data-airport-input
    document.querySelectorAll('[data-airport-input]').forEach(input => {
        input.addEventListener('focus', function(e) {
            openAirportDropdown(this);
        });
        input.addEventListener('click', function(e) {
            e.stopPropagation();
            openAirportDropdown(this);
        });
    });
}

function filterAirportCategory(cat) {
    currentAirportCategory = cat;
    ['all', 'dom', 'int'].forEach(t => {
        const el = document.getElementById('tab-airport-' + t);
        if (el) {
            el.className = 'flex-1 py-2.5 text-slate-500 hover:text-[#1E3A8A] transition-colors';
        }
    });
    const activeTab = cat === 'all' ? 'tab-airport-all' : (cat === 'Domestik' ? 'tab-airport-dom' : 'tab-airport-int');
    const tabEl = document.getElementById(activeTab);
    if (tabEl) {
        tabEl.className = 'flex-1 py-2.5 text-[#1E3A8A] border-b-2 border-[#1E3A8A] font-bold';
    }
    const q = document.getElementById('nusaflight-airport-search')?.value || '';
    renderAirportList(q, cat);
}

function openAirportDropdown(inputElem) {
    activeAirportTargetInput = inputElem;
    activeAirportCodeInput = document.getElementById(inputElem.dataset.airportCodeTarget);

    const container = document.getElementById('nusaflight-airport-container');
    const dropdown = document.getElementById('nusaflight-airport-dropdown');
    if (!container || !dropdown) return;

    const isMobile = window.innerWidth < 768;

    if (isMobile) {
        // Mobile UX: Full native bottom sheet with backdrop
        dropdown.className = 'fixed bottom-0 left-0 right-0 z-[9999] bg-white rounded-t-3xl shadow-2xl border-t border-slate-200 text-slate-800 overflow-hidden flex flex-col max-h-[80vh] w-full animate-in slide-in-from-bottom duration-200';
        dropdown.style.position = 'fixed';
        dropdown.style.top = 'auto';
        dropdown.style.bottom = '0px';
        dropdown.style.left = '0px';
        dropdown.style.right = '0px';
        dropdown.style.width = '100%';
        dropdown.style.maxWidth = '100%';
        // Prevent body background scroll while mobile sheet is open
        document.body.style.overflow = 'hidden';
    } else {
        // Desktop UX: Anchored right under the input field
        const rect = inputElem.getBoundingClientRect();
        dropdown.className = 'fixed z-[9999] bg-white rounded-2xl shadow-2xl border border-slate-200 text-slate-800 overflow-hidden flex flex-col w-[360px] animate-in fade-in duration-150';
        dropdown.style.position = 'fixed';
        dropdown.style.bottom = 'auto';
        dropdown.style.right = 'auto';
        dropdown.style.width = '360px';
        dropdown.style.top = `${rect.bottom + 6}px`;
        
        let leftPos = rect.left;
        // Keep within screen edges
        if (leftPos + 360 > window.innerWidth - 16) {
            leftPos = window.innerWidth - 376;
        }
        dropdown.style.left = `${Math.max(16, leftPos)}px`;
    }

    container.classList.remove('hidden');

    const searchInput = document.getElementById('nusaflight-airport-search');
    if (searchInput) {
        searchInput.value = '';
        setTimeout(() => searchInput.focus(), 100);
    }

    renderAirportList('', currentAirportCategory);
}

function closeAirportDropdown() {
    const container = document.getElementById('nusaflight-airport-container');
    if (container) {
        container.classList.add('hidden');
    }
    // Restore body scroll if it was locked on mobile
    document.body.style.overflow = '';
}

// Helper to find the opposite input (Origin <-> Destination)
function getOppositeInput(inputElem) {
    if (!inputElem) return null;
    const form = inputElem.closest('form') || document;
    if (inputElem.id === 'input-origin') return document.getElementById('input-destination');
    if (inputElem.id === 'input-destination') return document.getElementById('input-origin');
    if (inputElem.name === 'from') return form.querySelector('input[name="to"]');
    if (inputElem.name === 'to') return form.querySelector('input[name="from"]');
    return null;
}

function getOppositeAirportCode(inputElem) {
    const opp = getOppositeInput(inputElem);
    if (!opp) return '';
    if (opp.dataset.airportCodeTarget) {
        const codeEl = document.getElementById(opp.dataset.airportCodeTarget);
        if (codeEl && codeEl.value) return codeEl.value.trim().toUpperCase();
    }
    const m = opp.value.match(/\(([A-Z]{3})\)/i);
    if (m) return m[1].toUpperCase();
    return opp.value.trim().toUpperCase();
}

function handleSameAirportAttempt(city, code) {
    showRouteToast(`Rute tidak valid: Kota asal dan tujuan tidak boleh sama (${city} - ${code})! Silakan pilih kota lain.`, 'error');
}

// Global Floating Toast Notification
function showRouteToast(message, type = 'error') {
    let container = document.getElementById('nusaflight-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'nusaflight-toast-container';
        container.className = 'fixed top-20 sm:top-24 left-1/2 -translate-x-1/2 z-[100000] flex flex-col items-center pointer-events-none px-4 w-full max-w-md';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const isError = type === 'error';
    toast.className = `pointer-events-auto w-full mb-3 p-4 rounded-2xl shadow-2xl border flex items-center gap-3 transition-all transform duration-300 translate-y-[-10px] opacity-0 ${
        isError 
            ? 'bg-rose-900/95 text-white border-rose-700/80 shadow-rose-950/40 backdrop-blur-md' 
            : 'bg-emerald-900/95 text-white border-emerald-700/80 shadow-emerald-950/40 backdrop-blur-md'
    }`;
    
    toast.innerHTML = `
        <span class="w-8 h-8 rounded-xl ${isError ? 'bg-rose-700' : 'bg-emerald-700'} flex items-center justify-center shrink-0 text-white font-bold">
            <span class="material-symbols-outlined text-lg">${isError ? 'cancel' : 'check_circle'}</span>
        </span>
        <div class="flex-1 text-xs font-bold leading-snug">${message}</div>
        <button type="button" class="text-white/70 hover:text-white p-1" onclick="this.parentElement.remove()">
            <span class="material-symbols-outlined text-base">close</span>
        </button>
    `;

    container.appendChild(toast);

    // Trigger enter animation
    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-[-10px]', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
    });

    // Auto remove after 3.5 seconds
    setTimeout(() => {
        toast.classList.remove('opacity-100');
        toast.classList.add('opacity-0', 'translate-y-[-10px]');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

function renderAirportList(query = '', category = 'all') {
    const listContainer = document.getElementById('nusaflight-airport-list');
    if (!listContainer) return;

    const oppCode = getOppositeAirportCode(activeAirportTargetInput);
    const q = query.toLowerCase().trim();
    const filtered = NUSAFLIGHT_AIRPORTS.filter(item => {
        const matchCat = category === 'all' || item.category === category;
        const matchQ = !q || 
            item.city.toLowerCase().includes(q) ||
            item.code.toLowerCase().includes(q) ||
            item.airport.toLowerCase().includes(q) ||
            item.country.toLowerCase().includes(q);
        return matchCat && matchQ;
    });

    if (filtered.length === 0) {
        listContainer.innerHTML = `
            <div class="py-6 text-center text-slate-400 text-xs">
                <span class="material-symbols-outlined text-2xl mb-1 block text-slate-300">travel_explore</span>
                Bandara atau kota tidak ditemukan
            </div>
        `;
        return;
    }

    listContainer.innerHTML = filtered.map(item => {
        const isSameAsOpposite = oppCode && (item.code.toUpperCase() === oppCode);
        
        if (isSameAsOpposite) {
            // Disabled item with clear explanation
            return `
                <div onclick="handleSameAirportAttempt('${item.city}', '${item.code}')" 
                     class="px-3 py-2.5 bg-slate-50/80 rounded-xl cursor-not-allowed flex items-center justify-between opacity-50 border border-dashed border-rose-300 group transition-all"
                     title="Tidak dapat dipilih karena sama dengan kota yang sudah dipilih">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-extrabold text-xs shrink-0">
                            ${item.code}
                        </span>
                        <div class="min-w-0">
                            <p class="font-bold text-xs text-slate-500 line-through truncate">
                                ${item.city} (${item.code})
                            </p>
                            <p class="text-[10px] text-rose-600 font-bold truncate">
                                Rute sama (Tidak dapat dipilih)
                            </p>
                        </div>
                    </div>
                    <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 shrink-0 ml-2">
                        Sama
                    </span>
                </div>
            `;
        }

        return `
            <div onclick="selectAirport('${item.code}', '${item.city}', '${item.airport}')" 
                 class="px-3 py-2.5 hover:bg-blue-50/70 rounded-xl cursor-pointer flex items-center justify-between transition-colors group">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-lg ${item.category === 'Domestik' ? 'bg-blue-100 text-[#1E3A8A]' : 'bg-emerald-100 text-emerald-800'} flex items-center justify-center font-extrabold text-xs shrink-0">
                        ${item.code}
                    </span>
                    <div class="min-w-0">
                        <p class="font-bold text-xs text-slate-800 group-hover:text-[#1E3A8A] transition-colors truncate">
                            ${item.city} (${item.code})
                        </p>
                        <p class="text-[10px] text-slate-400 truncate max-w-[180px] sm:max-w-[220px]">
                            ${item.airport}
                        </p>
                    </div>
                </div>
                <span class="text-[9px] font-bold px-2 py-0.5 rounded-full ${item.category === 'Domestik' ? 'bg-slate-100 text-slate-600' : 'bg-emerald-50 text-emerald-700'} shrink-0 ml-2">
                    ${item.country}
                </span>
            </div>
        `;
    }).join('');
}

function selectAirport(code, city, airport) {
    const oppCode = getOppositeAirportCode(activeAirportTargetInput);
    if (oppCode && code.toUpperCase() === oppCode) {
        showRouteToast(`Rute tidak valid: Kota keberangkatan dan tujuan tidak boleh sama (${city} - ${code})! Silakan pilih kota lain.`, 'error');
        if (activeAirportTargetInput) {
            activeAirportTargetInput.classList.add('ring-2', 'ring-rose-500', 'border-rose-500');
            setTimeout(() => activeAirportTargetInput.classList.remove('ring-2', 'ring-rose-500', 'border-rose-500'), 2000);
        }
        return;
    }

    if (activeAirportTargetInput) {
        activeAirportTargetInput.value = `${city} (${code})`;
        if (activeAirportCodeInput) {
            activeAirportCodeInput.value = code;
        }
        activeAirportTargetInput.dispatchEvent(new Event('change'));
    }
    closeAirportDropdown();
}

// Location Swap Function
function swapAirports(fromInputId, toInputId, fromCodeId, toCodeId) {
    const fromInput = document.getElementById(fromInputId);
    const toInput = document.getElementById(toInputId);
    if (!fromInput || !toInput) return;

    if (fromInput.value && toInput.value && fromInput.value.trim().toLowerCase() === toInput.value.trim().toLowerCase()) {
        showRouteToast('Kota keberangkatan dan tujuan saat ini sudah sama.', 'warning');
        return;
    }

    const tempVal = fromInput.value;
    fromInput.value = toInput.value;
    toInput.value = tempVal;

    if (fromCodeId && toCodeId) {
        const fromCode = document.getElementById(fromCodeId);
        const toCode = document.getElementById(toCodeId);
        if (fromCode && toCode) {
            const tempCode = fromCode.value;
            fromCode.value = toCode.value;
            toCode.value = tempCode;
        }
    }

    // Animate swap button icon
    const swapBtnIcon = document.getElementById('swap-icon');
    if (swapBtnIcon) {
        swapBtnIcon.classList.add('rotate-180');
        setTimeout(() => swapBtnIcon.classList.remove('rotate-180'), 300);
    }
}
