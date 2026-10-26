<?php

namespace Database\Seeders;

use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Passenger;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users (Admin and Customer)
        User::updateOrCreate(
            ['email' => 'admin@nusaflight.com'],
            [
                'name' => 'Admin NusaFlight',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@nusaflight.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Airports
        $airportsData = [
            ['code' => 'CGK', 'city' => 'Jakarta', 'name' => 'Bandar Udara Internasional Soekarno-Hatta', 'terminal' => 'Terminal 3', 'timezone' => 'WIB'],
            ['code' => 'DPS', 'city' => 'Bali / Denpasar', 'name' => 'Bandar Udara Internasional I Gusti Ngurah Rai', 'terminal' => 'Terminal Domestik & Intl', 'timezone' => 'WITA'],
            ['code' => 'SUB', 'city' => 'Surabaya', 'name' => 'Bandar Udara Internasional Juanda', 'terminal' => 'Terminal 1 & 2', 'timezone' => 'WIB'],
            ['code' => 'KNO', 'city' => 'Medan', 'name' => 'Bandar Udara Internasional Kualanamu', 'terminal' => 'Terminal Utama', 'timezone' => 'WIB'],
            ['code' => 'YIA', 'city' => 'Yogyakarta', 'name' => 'Bandar Udara Internasional Yogyakarta', 'terminal' => 'Terminal Utama', 'timezone' => 'WIB'],
            ['code' => 'UPG', 'city' => 'Makassar', 'name' => 'Bandar Udara Internasional Sultan Hasanuddin', 'terminal' => 'Terminal Utama', 'timezone' => 'WITA'],
            ['code' => 'BPN', 'city' => 'Balikpapan', 'name' => 'Bandar Udara Internasional SAMS Sepinggan', 'terminal' => 'Terminal Utama', 'timezone' => 'WITA'],
            ['code' => 'SRG', 'city' => 'Semarang', 'name' => 'Bandar Udara Internasional Jenderal Ahmad Yani', 'terminal' => 'Terminal Baru', 'timezone' => 'WIB'],
            ['code' => 'PLM', 'city' => 'Palembang', 'name' => 'Bandar Udara Internasional Sultan Mahmud Badaruddin II', 'terminal' => 'Terminal 1', 'timezone' => 'WIB'],
            ['code' => 'BDJ', 'city' => 'Banjarmasin', 'name' => 'Bandar Udara Internasional Syamsudin Noor', 'terminal' => 'Terminal Baru', 'timezone' => 'WITA'],
            ['code' => 'LOP', 'city' => 'Lombok', 'name' => 'Bandar Udara Internasional Zainuddin Abdul Madjid', 'terminal' => 'Terminal Utama', 'timezone' => 'WITA'],
            ['code' => 'MDC', 'city' => 'Manado', 'name' => 'Bandar Udara Internasional Sam Ratulangi', 'terminal' => 'Terminal Utama', 'timezone' => 'WITA'],
            ['code' => 'HND', 'city' => 'Tokyo', 'name' => 'Tokyo Haneda International Airport', 'terminal' => 'Terminal 3 International', 'timezone' => 'JST'],
            ['code' => 'SIN', 'city' => 'Singapura', 'name' => 'Singapore Changi Airport', 'terminal' => 'Terminal 2 & 3', 'timezone' => 'SGT'],
        ];

        $airportModels = [];
        foreach ($airportsData as $data) {
            $airportModels[$data['code']] = Airport::updateOrCreate(['code' => $data['code']], $data);
        }

        // 3. Flights
        $flightsData = [
            // Jakarta (CGK) -> Bali (DPS)
            [
                'flight_number' => 'NF-101',
                'airline' => 'Nusaflight Express',
                'airline_class' => 'Airbus A320-200',
                'aircraft' => 'Airbus A320-200 (PK-NFA)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['DPS']->id,
                'depart_time' => '07:30',
                'arrive_time' => '10:15',
                'duration' => '1j 45m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 1250000,
                'tax_price' => 137500,
                'total_price' => 1387500,
                'baggage' => '20 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg', 'USB Port', 'Snack Ringan'],
                'seats_left' => 6,
                'badge' => 'Paling Populer',
                'badge_color' => 'bg-emerald-500',
                'time_category' => 'pagi',
                'status' => 'ON TIME',
                'gate' => 'Gate 14B',
                'terminal' => 'Terminal 3',
                'altitude' => '36,000 ft',
                'speed' => '840 km/h',
            ],
            [
                'flight_number' => 'NF-204',
                'airline' => 'Nusaflight Royal',
                'airline_class' => 'Boeing 737-800 NextGen',
                'aircraft' => 'Boeing 737-800 (PK-NFB)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['DPS']->id,
                'depart_time' => '11:15',
                'arrive_time' => '14:00',
                'duration' => '1j 45m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 1450000,
                'tax_price' => 159500,
                'total_price' => 1609500,
                'baggage' => '25 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 25kg', 'Kabin 7kg', 'In-flight Meal', 'Wi-Fi Hotspot'],
                'seats_left' => 9,
                'badge' => 'Tercepat',
                'badge_color' => 'bg-[#06BCF9]',
                'time_category' => 'siang',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 11A',
                'terminal' => 'Terminal 3',
                'altitude' => '37,000 ft',
                'speed' => '850 km/h',
            ],
            [
                'flight_number' => 'NF-412',
                'airline' => 'Nusaflight Smart',
                'airline_class' => 'Airbus A321neo',
                'aircraft' => 'Airbus A321neo (PK-NFC)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['DPS']->id,
                'depart_time' => '16:45',
                'arrive_time' => '19:30',
                'duration' => '1j 45m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 1120000,
                'tax_price' => 123200,
                'total_price' => 1243200,
                'baggage' => '20 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg', 'Hiburan Layar Sentuh'],
                'seats_left' => 3,
                'badge' => 'Harga Terbaik',
                'badge_color' => 'bg-amber-500',
                'time_category' => 'sore',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 12',
                'terminal' => 'Terminal 3',
                'altitude' => '35,000 ft',
                'speed' => '830 km/h',
            ],
            [
                'flight_number' => 'NF-508',
                'airline' => 'Nusaflight Night',
                'airline_class' => 'Boeing 737 MAX 8',
                'aircraft' => 'Boeing 737 MAX 8 (PK-NFD)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['DPS']->id,
                'depart_time' => '20:10',
                'arrive_time' => '22:55',
                'duration' => '1j 45m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 980000,
                'tax_price' => 107800,
                'total_price' => 1087800,
                'baggage' => '20 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg', 'Power Outlet'],
                'seats_left' => 12,
                'badge' => 'Super Hemat',
                'badge_color' => 'bg-purple-600',
                'time_category' => 'malam',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 16',
                'terminal' => 'Terminal 3',
                'altitude' => '38,000 ft',
                'speed' => '860 km/h',
            ],

            // Bali (DPS) -> Jakarta (CGK)
            [
                'flight_number' => 'NF-102',
                'airline' => 'Nusaflight Express',
                'airline_class' => 'Airbus A320-200',
                'aircraft' => 'Airbus A320-200 (PK-NFA)',
                'origin_id' => $airportModels['DPS']->id,
                'destination_id' => $airportModels['CGK']->id,
                'depart_time' => '09:00',
                'arrive_time' => '09:50',
                'duration' => '1j 50m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 1290000,
                'tax_price' => 141900,
                'total_price' => 1431900,
                'baggage' => '20 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg', 'Snack'],
                'seats_left' => 8,
                'badge' => 'Paling Populer',
                'badge_color' => 'bg-emerald-500',
                'time_category' => 'pagi',
                'status' => 'ON TIME',
                'gate' => 'Gate 4',
                'terminal' => 'Terminal Domestik',
                'altitude' => '36,000 ft',
                'speed' => '840 km/h',
            ],
            [
                'flight_number' => 'NF-205',
                'airline' => 'Nusaflight Royal',
                'airline_class' => 'Boeing 737-800',
                'aircraft' => 'Boeing 737-800 (PK-NFB)',
                'origin_id' => $airportModels['DPS']->id,
                'destination_id' => $airportModels['CGK']->id,
                'depart_time' => '15:20',
                'arrive_time' => '16:10',
                'duration' => '1j 50m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 1410000,
                'tax_price' => 155100,
                'total_price' => 1565100,
                'baggage' => '25 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 25kg', 'Kabin 7kg', 'In-flight Meal'],
                'seats_left' => 14,
                'badge' => 'Rekomendasi',
                'badge_color' => 'bg-blue-600',
                'time_category' => 'siang',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 2',
                'terminal' => 'Terminal Domestik',
                'altitude' => '37,000 ft',
                'speed' => '850 km/h',
            ],

            // Jakarta (CGK) -> Surabaya (SUB)
            [
                'flight_number' => 'NF-301',
                'airline' => 'Nusaflight Express',
                'airline_class' => 'Boeing 737-800',
                'aircraft' => 'Boeing 737-800 (PK-NFE)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['SUB']->id,
                'depart_time' => '06:30',
                'arrive_time' => '07:55',
                'duration' => '1j 25m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 890000,
                'tax_price' => 97900,
                'total_price' => 987900,
                'baggage' => '20 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg', 'Air Mineral'],
                'seats_left' => 15,
                'badge' => 'Terpagi',
                'badge_color' => 'bg-emerald-500',
                'time_category' => 'pagi',
                'status' => 'DEPARTED',
                'gate' => 'Gate 8',
                'terminal' => 'Terminal 3',
                'altitude' => '32,000 ft',
                'speed' => '810 km/h',
            ],
            [
                'flight_number' => 'NF-302',
                'airline' => 'Nusaflight Express',
                'airline_class' => 'Boeing 737-800',
                'aircraft' => 'Boeing 737-800 (PK-NFE)',
                'origin_id' => $airportModels['SUB']->id,
                'destination_id' => $airportModels['CGK']->id,
                'depart_time' => '18:40',
                'arrive_time' => '20:05',
                'duration' => '1j 25m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 920000,
                'tax_price' => 101200,
                'total_price' => 1021200,
                'baggage' => '20 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg'],
                'seats_left' => 10,
                'badge' => 'Paling Populer',
                'badge_color' => 'bg-emerald-500',
                'time_category' => 'sore',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 5',
                'terminal' => 'Terminal 1',
                'altitude' => '32,000 ft',
                'speed' => '810 km/h',
            ],

            // Jakarta (CGK) -> Medan (KNO)
            [
                'flight_number' => 'NF-401',
                'airline' => 'Nusaflight Royal',
                'airline_class' => 'Airbus A330-300 Widebody',
                'aircraft' => 'Airbus A330-300 (PK-NFF)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['KNO']->id,
                'depart_time' => '08:00',
                'arrive_time' => '10:20',
                'duration' => '2j 20m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 1520000,
                'tax_price' => 167200,
                'total_price' => 1687200,
                'baggage' => '30 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 30kg', 'Kabin 7kg', 'Hot Meal', 'Personal Screen'],
                'seats_left' => 22,
                'badge' => 'Widebody Luas',
                'badge_color' => 'bg-blue-600',
                'time_category' => 'pagi',
                'status' => 'ON TIME',
                'gate' => 'Gate 18',
                'terminal' => 'Terminal 3',
                'altitude' => '39,000 ft',
                'speed' => '870 km/h',
            ],

            // Jakarta (CGK) -> Tokyo (HND)
            [
                'flight_number' => 'NF-701',
                'airline' => 'Nusaflight International',
                'airline_class' => 'Boeing 787-9 Dreamliner',
                'aircraft' => 'Boeing 787-9 (PK-NFG)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['HND']->id,
                'depart_time' => '08:30',
                'arrive_time' => '17:45',
                'duration' => '7j 15m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 4717500,
                'tax_price' => 518925,
                'total_price' => 5236425,
                'baggage' => '35 kg',
                'cabin_baggage' => '10 kg',
                'facilities' => ['Bagasi 35kg', 'Kabin 10kg', 'Full Dine Course', 'In-flight Entertainment', 'Wi-Fi'],
                'seats_left' => 8,
                'badge' => 'Dreamliner Ultra',
                'badge_color' => 'bg-indigo-600',
                'time_category' => 'pagi',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 22A',
                'terminal' => 'Terminal 3 Intl',
                'altitude' => '41,000 ft',
                'speed' => '910 km/h',
            ],
            [
                'flight_number' => 'NF-702',
                'airline' => 'Nusaflight International',
                'airline_class' => 'Boeing 787-9 Dreamliner',
                'aircraft' => 'Boeing 787-9 (PK-NFG)',
                'origin_id' => $airportModels['HND']->id,
                'destination_id' => $airportModels['CGK']->id,
                'depart_time' => '19:30',
                'arrive_time' => '01:45',
                'duration' => '7j 15m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 4850000,
                'tax_price' => 533500,
                'total_price' => 5383500,
                'baggage' => '35 kg',
                'cabin_baggage' => '10 kg',
                'facilities' => ['Bagasi 35kg', 'Kabin 10kg', 'Full Meal', 'Wi-Fi'],
                'seats_left' => 11,
                'badge' => 'Direct Return',
                'badge_color' => 'bg-indigo-600',
                'time_category' => 'sore',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 112',
                'terminal' => 'Terminal 3',
                'altitude' => '40,000 ft',
                'speed' => '900 km/h',
            ],

            // Jakarta (CGK) -> Singapore (SIN)
            [
                'flight_number' => 'NF-801',
                'airline' => 'Nusaflight Express',
                'airline_class' => 'Airbus A321neo',
                'aircraft' => 'Airbus A321neo (PK-NFH)',
                'origin_id' => $airportModels['CGK']->id,
                'destination_id' => $airportModels['SIN']->id,
                'depart_time' => '09:15',
                'arrive_time' => '12:00',
                'duration' => '1j 45m',
                'flight_type' => 'Langsung',
                'cabin_class' => 'Ekonomi',
                'base_price' => 1350000,
                'tax_price' => 148500,
                'total_price' => 1498500,
                'baggage' => '25 kg',
                'cabin_baggage' => '7 kg',
                'facilities' => ['Bagasi 25kg', 'Kabin 7kg', 'Snack Box'],
                'seats_left' => 19,
                'badge' => 'Internasional Cepat',
                'badge_color' => 'bg-emerald-600',
                'time_category' => 'pagi',
                'status' => 'SCHEDULED',
                'gate' => 'Gate 20',
                'terminal' => 'Terminal 3 Intl',
                'altitude' => '36,000 ft',
                'speed' => '840 km/h',
            ],
        ];

        $flightModels = [];
        foreach ($flightsData as $f) {
            $flightModels[$f['flight_number']] = Flight::updateOrCreate(
                ['flight_number' => $f['flight_number']],
                $f
            );
        }

        // 4. Sample Booking for NF8A92K (So user can test Check-in or view ticket immediately)
        $sampleFlight = $flightModels['NF-101'];
        $travelDate = now()->addDays(2)->format('Y-m-d');

        $booking = Booking::updateOrCreate(
            ['booking_code' => 'NF8A92K'],
            [
                'flight_id' => $sampleFlight->id,
                'travel_date' => $travelDate,
                'trip_type' => 'oneway',
                'contact_name' => 'Budi Santoso',
                'contact_email' => 'budi.santoso@example.com',
                'contact_phone' => '081234567890',
                'total_passengers' => 1,
                'cabin_class' => 'Ekonomi',
                'base_amount' => $sampleFlight->base_price,
                'tax_amount' => $sampleFlight->tax_price,
                'discount_amount' => 0,
                'final_amount' => $sampleFlight->total_price,
                'voucher_code' => null,
                'payment_method' => 'Virtual Account BCA',
                'payment_status' => 'PAID',
                'payment_time' => now()->subHours(3),
                'booking_status' => 'CONFIRMED',
            ]
        );

        $passenger = Passenger::updateOrCreate(
            ['booking_id' => $booking->id, 'eticket_number' => '126-8920194821'],
            [
                'title' => 'Tuan',
                'full_name' => 'Budi Santoso',
                'identity_type' => 'KTP',
                'identity_number' => '3171029384750001',
                'seat_number' => '14A',
                'is_checked_in' => false,
                'checked_in_at' => null,
                'boarding_pass_code' => null,
            ]
        );

        Seat::updateOrCreate(
            ['flight_id' => $sampleFlight->id, 'travel_date' => $travelDate, 'seat_number' => '14A'],
            [
                'booking_id' => $booking->id,
                'passenger_id' => $passenger->id,
                'is_occupied' => true,
            ]
        );

        // Pre-fill a few occupied seats on this flight to make seat selection realistic
        $occupiedSeatNumbers = ['1A', '2B', '3F', '14B', '15C', '16D'];
        foreach ($occupiedSeatNumbers as $sNo) {
            Seat::updateOrCreate(
                ['flight_id' => $sampleFlight->id, 'travel_date' => $travelDate, 'seat_number' => $sNo],
                ['is_occupied' => true]
            );
        }
    }
}
