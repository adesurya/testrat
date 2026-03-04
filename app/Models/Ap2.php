<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Ap2 extends Model
{
    use HasFactory;

    protected $connection = 'ap2';
    protected $table = 'manifest_pax_apps_milestone as man';
    protected $primaryKey = 'pax_id';

    public $timestamps = false;
    public $incrementing = false;

    public function scopeList($query)
    {
        $query->select(
            DB::raw('(SELECT airline_name FROM airline WHERE airline_code = man.airline_code) as airline_name'),
            'man.flight_no',
            'man.flight_date',
            'man.origin',
            DB::raw('(SELECT city_name FROM origin WHERE airport_code = man.origin) as origin_name'),
            'man.destination',
            DB::raw('(SELECT city_name FROM destination WHERE airport_code = man.destination) as destination_name'),
            DB::raw('( SELECT COUNT( * ) FROM manifest_pax_apps_milestone WHERE flight_no = man.flight_no AND flight_date = man.flight_date GROUP BY flight_no, flight_date ) AS passenger_count')
        )
            ->distinct()
            ->orderByDesc('man.flight_date')
        ;
    }

    public function scopeGetPax($query, $flight_no, $date)
    {
        $query->select(
            'a.airline_name',
            'man.flight_no',
            'man.flight_date',
            'man.origin',
            'o.city_name as origin_name',
            'man.destination',
            'd.city_name as destination_name',
            'man.pax_name',
            'man.seat_no',
            'man.ticket_number',
            'man.gate',
        )
            ->leftJoin('origin as o', 'o.airport_code', '=', 'man.origin')
            ->leftJoin('destination as d', 'd.airport_code', '=', 'man.destination')
            ->leftJoin('airline as a', 'a.airline_code', '=', 'man.airline_code')
            ->where([
                'man.flight_no'     => $flight_no,
                'man.flight_date'   => $date,
            ])
            ->orderByDesc('man.process_time')
        ;
    }

    public function scopeTodayFlight($query)
    {
        $query
            ->where('flight_date', Carbon::now('Asia/Jakarta')->format('Y-m-d'))
            ->groupBy(['flight_no', 'flight_date'])
        ;
    }

    public function scopeTodayPassenger($query)
    {
        $query
            ->where('flight_date', Carbon::now('Asia/Jakarta')->format('Y-m-d'))
        ;
    }

    public function scopeSearchByName($query, $name)
    {
        //$nameFts    = whereLikeFmt(Str::upper($name));
        $query->select(
            DB::raw('(SELECT airline_name FROM airline WHERE airline_code = man.airline_code) as airline_name'),
            'man.flight_no',
            'man.flight_date',
            'man.origin',
            DB::raw('(SELECT city_name FROM origin WHERE airport_code = man.origin) as origin_name'),
            'man.destination',
            DB::raw('(SELECT city_name FROM destination WHERE airport_code = man.destination) as destination_name'),
            'man.pax_name',
            'man.seat_no',
            'man.ticket_number',
            'man.gate',
        )
            ->distinct()
            //->whereRaw("(MATCH (`pax_name`) AGAINST (? IN NATURAL LANGUAGE MODE)) > 15", [ $nameFts ])
            ->whereFullText(['pax_name'], $name);
            //->orderByDesc('man.flight_date')
        ;
    }
}
