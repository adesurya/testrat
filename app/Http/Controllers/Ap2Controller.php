<?php

namespace App\Http\Controllers;

use App\Models\Ap2;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class Ap2Controller extends Controller
{
    public function index(Request $request)
    {
        $data = Ap2::list();

        $limit = 25;
        if ($request->filled('limit') && is_numeric($request->limit))
        {
            $limit = $request->limit;
        }

        if ($request->filled('date'))
        {
            $data = $data->where('flight_date', $request->date);
        }

        if ($request->filled('flightNo'))
        {
            $data = $data->where('flight_no', $request->flightNo);
        }

        return response()->json(
            $data
                ->paginate($limit)
                ->through(function ($data) {
                    $date = Carbon::parse($data->flight_date)->format('Y-m-d');
                    return [
                        'id'                => Crypt::encryptString($data->flight_no . '|' . $date),
                        'airline_name'      => $data->airline_name,
                        'flight_no'         => $data->flight_no,
                        'flight_date'       => $date,
                        'origin'            => $data->origin,
                        'origin_name'       => $data->origin_name,
                        'destination'       => $data->destination,
                        'destination_name'  => $data->destination_name,
                        'passenger_count'   => $data->passenger_count,
                    ];
                })
                ->withQueryString()
        );
    }

    public function todayStatistic()
    {
        $fCount = Cache::remember(
            'count|'.md5('todayFlightCount2|!MataSiluman!'),
            7200,
            fn () => Ap2::todayFlight()->count()
        );

        $pCount = Cache::remember(
            'count|'.md5('todayPassengerCount2|!MataSiluman!'),
            7200,
            fn () => Ap2::todayPassenger()->count()
        );

        return response()->json([
            'status'    => true,
            'data'      => [
                'total_flight'      => (int) $fCount,
                'total_passenger'   => (int) $pCount
            ]
        ]);
    }

    public function show(Request $request)
    {
        try {
            $id = Crypt::decryptString($request->id);
            $id = explode('|', $id);

            $flight_no = $id[0];
            $flight_date = $id[1];

            $data = Ap2::getPax($flight_no, $flight_date)->get()
                ->transform(function($data) {
                    return [
                        'airline_name'      => $data->airline_name,
                        'flight_no'         => $data->flight_no,
                        'flight_date'       => Carbon::parse($data->flight_date)->format('Y-m-d'),
                        'origin'            => $data->origin,
                        'origin_name'       => $data->origin_name,
                        'destination'       => $data->destination,
                        'destination_name'  => $data->destination_name,
                        'passenger_name'    => $data->pax_name,
                        'seat_no'           => $data->seat_no,
                    ];
                });

            return response()->json([
                'status'    => true,
                'data'      => [
                    'info'  => [
                        'airline_name'      => $data[0]['airline_name'],
                        'flight_no'         => $data[0]['flight_no'],
                        'flight_date'       => $data[0]['flight_date'],
                        'origin'            => $data[0]['origin'],
                        'origin_name'       => $data[0]['origin_name'],
                        'destination'       => $data[0]['destination'],
                        'destination_name'  => $data[0]['destination_name'],
                    ],
                    'passengers' => $data->transform(fn ($data) => [
                        'name'              => Str::squish($data['passenger_name']),
                        'seat_no'           => $data['seat_no'],
                    ])->all(),
                    'passenger_count'   => $data->count()
                ]
            ]);
        } catch (\Exception $e) {

        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found',
        ], 404);
    }

    public function searchPassenger(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'min:4', 'max:255'],
            'date'          => ['nullable', 'date_format:Y-m-d'],
            'flightNo'      => ['nullable', 'string', 'min:3'],
            'origin'        => ['nullable', 'string', 'min:3'],
            'destination'   => ['nullable', 'string', 'min:3']
        ]);

        $limit = 25;
        if ($request->filled('limit') && is_numeric($request->limit))
        {
            $limit = $request->limit;
        }

        $data = Ap2::searchByName(Str::upper($request->name));

        if ($request->filled('date'))
        {
            $data->where('flight_date', $request->date);
        }

        if ($request->filled('flightNo'))
        {
            $data->where('flight_no', $request->flightNo);
        }

        if ($request->filled('origin'))
        {
            $data->where('origin', $request->origin);
        }

        if ($request->filled('destination'))
        {
            $data->where('destination', $request->destination);
        }

        return response()->json(
            $data
                ->paginate($limit)
                ->through(function ($data) {
                    $date = Carbon::parse($data->flight_date)->format('Y-m-d');
                    return [
                        'id'                => Crypt::encryptString($data->flight_no . '|' . $date),
                        'airline_name'      => $data->airline_name,
                        'flight_no'         => $data->flight_no,
                        'flight_date'       => $date,
                        'origin'            => $data->origin,
                        'origin_name'       => $data->origin_name,
                        'destination'       => $data->destination,
                        'destination_name'  => $data->destination_name,
                        'passenger_name'    => $data->pax_name,
                        'seat_no'           => $data->seat_no,
                    ];
                })
                ->withQueryString()
        );
    }
}
