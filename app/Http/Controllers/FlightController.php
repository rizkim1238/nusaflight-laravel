<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FlightController extends Controller
{
    private $airports = [
        'CGK' => ['city' => 'Jakarta', 'name' => 'Soekarno-Hatta (CGK)'],
        'DPS' => ['city' => 'Bali / Denpasar', 'name' => 'Ngurah Rai (DPS)'],
        'SUB' => ['city' => 'Surabaya', 'name' => 'Juanda (SUB)'],
        'KNO' => ['city' => 'Medan', 'name' => 'Kualanamu (KNO)'],
        'YIA' => ['city' => 'Yogyakarta', 'name' => 'Yogyakarta Intl (YIA)'],
        'UPG' => ['city' => 'Makassar', 'name' => 'Sultan Hasanuddin (UPG)'],
        'BPN' => ['city' => 'Balikpapan', 'name' => 'SAMS Sepinggan (BPN)'],
        'SRG' => ['city' => 'Semarang', 'name' => 'Jenderal Ahmad Yani (SRG)'],
        'PLM' => ['city' => 'Palembang', 'name' => 'Sultan Mahmud Badaruddin II (PLM)'],
        'BDJ' => ['city' => 'Banjarmasin', 'name' => 'Syamsudin Noor (BDJ)'],
        'LOP' => ['city' => 'Lombok', 'name' => 'Zainuddin Abdul Madjid (LOP)'],
        'MDC' => ['city' => 'Manado', 'name' => 'Sam Ratulangi (MDC)']
    ];

    public function index()
    {
        return view('flights.index', [
            'airports' => $this->airports
        ]);
    }

    public function search(Request $request)
    {
        $from = $request->query('from', 'CGK');
        $to = $request->query('to', 'DPS');
        $departDate = $request->query('depart_date', date('Y-m-d'));
        $returnDate = $request->query('return_date', '');
        $tripType = $request->query('trip_type', 'one_way');
        $passengers = (int)$request->query('passengers', 1);
        $cabinClass = $request->query('cabin_class', 'economy');

        $isSameRoute = ($from === $to);

        $flights = [
            [
                'id' => 'NF-102',
                'airline' => 'NusaFlight Express',
                'flight_number' => 'NF 102',
                'aircraft' => 'Airbus A320-200',
                'origin' => $from,
                'origin_city' => $this->airports[$from]['city'] ?? $from,
                'depart_time' => '07:30',
                'destination' => $to,
                'dest_city' => $this->airports[$to]['city'] ?? $to,
                'arrival_time' => '10:15',
                'duration' => '1j 45m',
                'type' => 'Langsung',
                'price' => 1250000,
                'price_formatted' => 'Rp 1.250.000',
                'seats_left' => 4,
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg', 'USB Port', 'Snack']
            ],
            [
                'id' => 'NF-205',
                'airline' => 'NusaFlight Royal',
                'flight_number' => 'NF 205',
                'aircraft' => 'Boeing 737-800',
                'origin' => $from,
                'origin_city' => $this->airports[$from]['city'] ?? $from,
                'depart_time' => '11:15',
                'destination' => $to,
                'dest_city' => $this->airports[$to]['city'] ?? $to,
                'arrival_time' => '14:00',
                'duration' => '1j 45m',
                'type' => 'Langsung',
                'price' => 1450000,
                'price_formatted' => 'Rp 1.450.000',
                'seats_left' => 9,
                'facilities' => ['Bagasi 25kg', 'Kabin 7kg', 'In-flight Meal', 'Wi-Fi']
            ],
            [
                'id' => 'NF-412',
                'airline' => 'NusaFlight Smart',
                'flight_number' => 'NF 412',
                'aircraft' => 'Airbus A321neo',
                'origin' => $from,
                'origin_city' => $this->airports[$from]['city'] ?? $from,
                'depart_time' => '16:45',
                'destination' => $to,
                'dest_city' => $this->airports[$to]['city'] ?? $to,
                'arrival_time' => '19:30',
                'duration' => '1j 45m',
                'type' => 'Langsung',
                'price' => 1120000,
                'price_formatted' => 'Rp 1.120.000',
                'seats_left' => 2,
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg', 'Hiburan Layar']
            ],
            [
                'id' => 'NF-508',
                'airline' => 'NusaFlight Night',
                'flight_number' => 'NF 508',
                'aircraft' => 'Boeing 737 MAX 8',
                'origin' => $from,
                'origin_city' => $this->airports[$from]['city'] ?? $from,
                'depart_time' => '20:10',
                'destination' => $to,
                'dest_city' => $this->airports[$to]['city'] ?? $to,
                'arrival_time' => '22:55',
                'duration' => '1j 45m',
                'type' => 'Langsung',
                'price' => 980000,
                'price_formatted' => 'Rp 980.000',
                'seats_left' => 7,
                'facilities' => ['Bagasi 20kg', 'Kabin 7kg']
            ]
        ];

        return view('flights.search', compact(
            'from', 'to', 'departDate', 'returnDate', 'tripType',
            'passengers', 'cabinClass', 'isSameRoute', 'flights'
        ));
    }

    public function show($id)
    {
        $flight = [
            'id' => $id,
            'flight_number' => $id === 'NF-205' ? 'NF 205' : 'NF 102',
            'airline' => 'NusaFlight Express',
            'aircraft' => 'Airbus A320-200',
            'origin' => 'CGK',
            'origin_city' => 'Jakarta (CGK)',
            'origin_airport' => 'Bandar Udara Internasional Soekarno-Hatta, Terminal 3',
            'depart_time' => '07:30 WIB',
            'destination' => 'DPS',
            'dest_city' => 'Bali (DPS)',
            'dest_airport' => 'Bandar Udara Internasional I Gusti Ngurah Rai, Terminal Domestik',
            'arrival_time' => '10:15 WITA',
            'duration' => '1 Jam 45 Menit',
            'type' => 'Penerbangan Langsung',
            'cabin_class' => 'Ekonomi Premium',
            'price' => 1250000,
            'price_formatted' => 'Rp 1.250.000',
            'tax' => 125000,
            'total' => 1375000,
            'total_formatted' => 'Rp 1.375.000'
        ];

        return view('flights.detail', compact('flight'));
    }

    public function status(Request $request)
    {
        $code = $request->query('code', 'NF-102');
        $date = $request->query('date', date('Y-m-d'));

        $statusData = [
            'code' => $code,
            'airline' => 'NusaFlight Express',
            'aircraft' => 'Airbus A320-200 (PK-NFA)',
            'origin' => 'Jakarta (CGK)',
            'destination' => 'Bali Denpasar (DPS)',
            'status' => 'ON TIME',
            'sched_depart' => '07:30 WIB',
            'actual_depart' => '07:35 WIB',
            'sched_arrive' => '10:15 WITA',
            'est_arrive' => '10:12 WITA',
            'gate' => 'Gate 14B',
            'terminal' => 'Terminal 3',
            'altitude' => '36,000 ft',
            'speed' => '840 km/h'
        ];

        return view('flight_status.index', compact('code', 'date', 'statusData'));
    }
}