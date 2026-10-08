<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function passenger(Request $request)
    {
        $flightId = $request->query('flight_id', 'NF-102');
        return view('booking.passenger', compact('flightId'));
    }

    public function storePassenger(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'nik' => 'nullable|string'
        ]);

        session(['passenger_data' => $data]);
        return redirect()->route('booking.seats', ['flight_id' => $request->input('flight_id', 'NF-102')]);
    }

    public function seats(Request $request)
    {
        $flightId = $request->query('flight_id', 'NF-102');
        return view('booking.seats', compact('flightId'));
    }

    public function storeSeats(Request $request)
    {
        $seat = $request->input('seat', '14A');
        session(['selected_seat' => $seat]);
        return redirect()->route('booking.payment', ['flight_id' => $request->input('flight_id', 'NF-102')]);
    }

    public function payment(Request $request)
    {
        $flightId = $request->query('flight_id', 'NF-102');
        $seat = session('selected_seat', '14A');
        $passenger = session('passenger_data', [
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi.santoso@example.com',
            'phone' => '08123456789'
        ]);

        return view('booking.payment', compact('flightId', 'seat', 'passenger'));
    }

    public function processPayment(Request $request)
    {
        $method = $request->input('payment_method', 'QRIS');
        $bookingCode = 'NF' . strtoupper(substr(md5(uniqid()), 0, 6));

        session([
            'booking_code' => $bookingCode,
            'payment_method' => $method,
            'payment_status' => 'PAID',
            'payment_time' => now()->format('d M Y, H:i') . ' WIB'
        ]);

        return redirect()->route('booking.confirmation');
    }

    public function confirmation()
    {
        $bookingCode = session('booking_code', 'NF8A92K');
        $seat = session('selected_seat', '14A');
        $passenger = session('passenger_data', [
            'first_name' => 'Budi',
            'last_name' => 'Santoso',
            'email' => 'budi.santoso@example.com'
        ]);
        $paymentMethod = session('payment_method', 'QRIS');

        return view('booking.confirmation', compact('bookingCode', 'seat', 'passenger', 'paymentMethod'));
    }

    public function checkin(Request $request)
    {
        $code = $request->query('code', session('booking_code', ''));
        $lastName = $request->query('last_name', '');
        $searched = !empty($code);

        return view('checkin.index', compact('code', 'lastName', 'searched'));
    }

    public function processCheckin(Request $request)
    {
        $code = $request->input('booking_code', 'NF8A92K');
        session(['checkin_success' => true, 'checked_in_code' => $code]);
        return redirect()->route('checkin', ['code' => $code, 'status' => 'success']);
    }
}