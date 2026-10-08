<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal - NusaFlight Executive')</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        accent: '#06BCF9',
                        slate: {
                            850: '#0f172a',
                            950: '#020617'
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-950 text-slate-100 flex min-h-screen antialiased selection:bg-[#06BCF9]/20 selection:text-[#06BCF9]">

    <!-- Admin Sidebar -->
    @include('components.admin-sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        
        <!-- Top Navigation Bar -->
        <header class="h-20 bg-slate-900/90 backdrop-blur-md border-b border-slate-800 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30">
            <!-- Search & Breadcrumb -->
            <div class="flex items-center gap-4 flex-1 max-w-xl">
                <div class="relative w-full">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
                    <input type="text" id="admin-global-search" placeholder="Cari penerbangan, armada, tiket, atau data pengguna..." 
                           class="w-full bg-slate-800/80 border border-slate-700/80 rounded-xl pl-10 pr-4 py-2 text-xs text-slate-200 placeholder-slate-400 focus:outline-none focus:border-[#06BCF9] transition-all">
                </div>
            </div>

            <!-- Actions Right -->
            <div class="flex items-center gap-3">
                <!-- Status Badge -->
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[11px] font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sistem Aktif & Terpantau</span>
                </div>

                <!-- Notif Button -->
                <button type="button" class="p-2.5 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all relative" title="Notifikasi Sistem" onclick="if(window.openAdminModal) openAdminModal('Pemberitahuan Sistem', '<p class=\'text-slate-300 text-sm\'>Semua sistem telemetry penerbangan NusaFlight beroperasi normal. Tidak ada insiden aktif.</p>')">
                    <span class="material-symbols-outlined text-xl">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-[#06BCF9] rounded-full ring-2 ring-slate-900"></span>
                </button>

                <!-- Profile -->
                <div class="flex items-center gap-3 pl-3 border-l border-slate-800">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#1E3A8A] to-[#06BCF9] flex items-center justify-center text-white font-bold text-xs uppercase shadow-sm">
                        AD
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-xs font-bold text-white leading-tight">Admin Operasional</p>
                        <p class="text-[10px] text-[#06BCF9] leading-none uppercase font-semibold">Super Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Dynamic Content -->
        <main class="flex-1 p-6 sm:p-8 space-y-6">
            @yield('content')
        </main>
    </div>

    <!-- Admin Interactive Suite Script -->
    <script src="{{ asset('js/admin_interactivity.js') }}"></script>
    @stack('scripts')
</body>
</html>