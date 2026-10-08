<?php 
// auth loaded 

if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin_dashboard_overview.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = $_GET['error'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Masuk Akun - Nusaflight</title>
    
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
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- Top Simple Header -->
    <header class="p-6 max-w-7xl mx-auto w-full flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#1E3A8A] to-[#06BCF9] flex items-center justify-center text-white shadow-md">
                <span class="material-symbols-outlined text-2xl">flight_takeoff</span>
            </div>
            <div>
                <span class="text-2xl font-extrabold text-[#1E3A8A] tracking-tight leading-none block">Nusaflight</span>
                <span class="text-[9px] font-bold tracking-[0.2em] text-[#06BCF9] uppercase">Sky & Horizon</span>
            </div>
        </a>

        <a href="index.php" class="text-xs font-bold text-slate-500 hover:text-[#1E3A8A] flex items-center gap-1">
            <span class="material-symbols-outlined text-base">arrow_back</span>
            <span>Kembali ke Beranda</span>
        </a>
    </header>

    <main class="flex-grow flex items-center justify-center px-4 py-8">
        <div class="bg-white rounded-3xl p-8 sm:p-10 max-w-md w-full shadow-xl border border-slate-200/80">
            
            <div class="text-center mb-8">
                <h1 class="text-2xl sm:text-3xl font-black text-[#1E3A8A] tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola e-tiket dan perjalanan udara Anda.</p>
            </div>

            <!-- Error Notification Alert -->
            <?php if ($error === 'invalid_credentials'): ?>
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-3">
                    <span class="material-symbols-outlined text-rose-600 text-xl shrink-0">error</span>
                    <span>Username atau kata sandi tidak sesuai. Silakan coba kembali.</span>
                </div>
            <?php endif; ?>

            <!-- Quick Auto-Fill Demo Badges -->
            <div class="mb-6 p-3.5 bg-blue-50/70 border border-blue-100 rounded-2xl">
                <span class="text-[10px] font-bold text-[#1E3A8A] uppercase tracking-wider block mb-2">AKUN UJI COBA CEPAT (KLIK UNTUK ISI):</span>
                <div class="flex gap-2">
                    <button type="button" onclick="fillCredentials('admin', '123')" 
                            class="flex-1 py-1.5 px-2 bg-white hover:bg-blue-100/70 border border-blue-200 rounded-xl text-[11px] font-bold text-[#1E3A8A] transition-colors text-center shadow-sm">
                        👑 Admin (123)
                    </button>
                    <button type="button" onclick="fillCredentials('user', '123')" 
                            class="flex-1 py-1.5 px-2 bg-white hover:bg-blue-100/70 border border-blue-200 rounded-xl text-[11px] font-bold text-slate-700 transition-colors text-center shadow-sm">
                        👤 Pengguna (123)
                    </button>
                </div>
            </div>

            <form action="login_process.php" method="POST" class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">USERNAME / EMAIL</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">person</span>
                        <input type="text" name="username" id="login-username" required placeholder="admin atau user"
                               class="w-full h-12 pl-11 pr-4 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">KATA SANDI</label>
                        <a href="javascript:void(0)" onclick="alert('Gunakan password demo: 123')" class="text-[11px] font-bold text-[#06BCF9] hover:underline">Lupa sandi?</a>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">lock</span>
                        <input type="password" name="password" id="login-password" required placeholder="Masukkan kata sandi (123)"
                               class="w-full h-12 pl-11 pr-11 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 focus:border-[#1E3A8A] focus:ring-1 focus:ring-[#1E3A8A]">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <span id="eye-icon" class="material-symbols-outlined text-lg">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2 py-1">
                    <input type="checkbox" id="remember" checked class="w-4 h-4 rounded text-[#1E3A8A] focus:ring-[#1E3A8A]/30">
                    <label for="remember" class="text-xs font-semibold text-slate-600">Ingat sesi saya di peramban ini</label>
                </div>

                <button type="submit" 
                        class="w-full h-12 bg-[#1E3A8A] hover:bg-[#172554] text-white font-extrabold text-sm rounded-xl shadow-lg shadow-[#1E3A8A]/25 transition-all hover:scale-[1.01] active:scale-95 flex items-center justify-center gap-2 mt-2">
                    <span>Masuk ke Akun</span>
                    <span class="material-symbols-outlined text-base">login</span>
                </button>
            </form>

            <div class="mt-8 text-center text-xs text-slate-500">
                <span>Belum memiliki akun?</span>
                <a href="javascript:void(0)" onclick="fillCredentials('user', '123')" class="font-bold text-[#1E3A8A] hover:underline ml-1">Masuk dengan Akun Tamu</a>
            </div>

        </div>
    </main>

    <!-- Footer Simple Copyright -->
    <footer class="p-6 text-center text-xs text-slate-400 border-t border-slate-100">
        © 2024 Nusaflight Airlines. Seluruh hak cipta dilindungi undang-undang.
    </footer>

    <script>
    function fillCredentials(user, pass) {
        document.getElementById('login-username').value = user;
        document.getElementById('login-password').value = pass;
    }

    function togglePasswordVisibility() {
        const pass = document.getElementById('login-password');
        const eye = document.getElementById('eye-icon');
        if (pass.type === 'password') {
            pass.type = 'text';
            eye.textContent = 'visibility_off';
        } else {
            pass.type = 'password';
            eye.textContent = 'visibility';
        }
    }
    </script>
</body>
</html>