<?php

use Illuminate\Support\Facades\Route;

require_once app_path('Helpers/auth.php');

// 1. Home / Index
Route::get('/', function() { return view('flights.index'); })->name('home');
Route::get('/index.php', function() { return view('flights.index'); });

// 2. Flight Search Results
Route::match(['get', 'post'], '/search', function() { return view('flights.search'); })->name('flights.search');
Route::match(['get', 'post'], '/hasil_pencarian_nusaflight_desktop.php', function() { return view('flights.search'); });

// 3. Flight Journey Details
Route::match(['get', 'post'], '/flight/{id?}', function() { return view('flights.detail'); })->name('flights.detail');
Route::match(['get', 'post'], '/detail_perjalanan_nusaflight_desktop_lengkap.php', function() { return view('flights.detail'); });

// 4. Passenger Form
Route::match(['get', 'post'], '/booking/passenger', function() { return view('booking.passenger'); })->name('booking.passenger');
Route::match(['get', 'post'], '/formulir_penumpang_nusaflight_desktop_lengkap.php', function() { return view('booking.passenger'); });
Route::match(['get', 'post'], '/data_penumpang_nusaflight_desktop.php', function() { return view('booking.passenger'); });

// 5. Seat Selection
Route::match(['get', 'post'], '/booking/seats', function() { return view('booking.seats'); })->name('booking.seats');
Route::match(['get', 'post'], '/pilih_kursi_nusaflight_desktop.php', function() { return view('booking.seats'); });

// 6. Payment
Route::match(['get', 'post'], '/booking/payment', function() { return view('booking.payment'); })->name('booking.payment');
Route::match(['get', 'post'], '/pembayaran_nusaflight_desktop.php', function() { return view('booking.payment'); });
Route::match(['get', 'post'], '/checkout_pembayaran_desktop_1.php', function() { return view('booking.payment'); });

// 7. Booking Confirmation & E-Ticket
Route::match(['get', 'post'], '/booking/confirmation', function() { return view('booking.confirmation'); })->name('booking.confirmation');
Route::match(['get', 'post'], '/konfirmasi_pemesanan_desktop_1.php', function() { return view('booking.confirmation'); });

// 8. Web Check-in
Route::match(['get', 'post'], '/check-in', function() { return view('checkin.index'); })->name('checkin');
Route::match(['get', 'post'], '/check_in_nusaflight_clean.php', function() { return view('checkin.index'); });

// 9. Flight Status Live Tracker
Route::match(['get', 'post'], '/flight-status', function() { return view('flight_status.index'); })->name('flights.status');
Route::match(['get', 'post'], '/status_penerbangan_nusaflight_clean.php', function() { return view('flight_status.index'); });

// 10. Auth: Login & Logout
Route::match(['get', 'post'], '/login', function() { return view('auth.login'); })->name('login');
Route::match(['get', 'post'], '/login.php', function() { return view('auth.login'); });
Route::match(['get', 'post'], '/login_process.php', function() {
    $role = request('role', 'user');
    session(['user_id' => 1, 'username' => request('username', 'Pengguna'), 'role' => $role]);
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = request('username', 'Pengguna');
    $_SESSION['role'] = $role;
    return redirect($role === 'admin' ? '/admin' : '/');
});
Route::get('/logout', function() {
    session()->flush();
    @session_destroy();
    return redirect('/');
})->name('logout');
Route::get('/logout.php', function() {
    session()->flush();
    @session_destroy();
    return redirect('/');
});

// 11. Admin Portal Routes
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('/', function() { return view('admin.dashboard'); })->name('dashboard');
    Route::get('/fleet', function() { return view('admin.fleet'); })->name('fleet');
    Route::get('/flights', function() { return view('admin.flights'); })->name('flights');
    Route::get('/crew', function() { return view('admin.crew'); })->name('crew');
    Route::get('/finance', function() { return view('admin.finance'); })->name('finance');
    Route::get('/users', function() { return view('admin.users'); })->name('users');
    Route::get('/settings', function() { return view('admin.settings'); })->name('settings');
});

// Admin Direct File Aliases
Route::get('/admin_dashboard_overview.php', function() { return view('admin.dashboard'); });
Route::get('/fleet_status_overview.php', function() { return view('admin.fleet'); });
Route::get('/flight_management.php', function() { return view('admin.flights'); });
Route::get('/crew_management_portal.php', function() { return view('admin.crew'); });
Route::get('/financial_performance_reports.php', function() { return view('admin.finance'); });
Route::get('/user_management.php', function() { return view('admin.users'); });
Route::get('/system_settings_controls.php', function() { return view('admin.settings'); });