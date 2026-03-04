<?php

namespace App\Http\Controllers;

use App\Supports\GeoIp;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function index(Request $request)
    {
        $ip = $request->getClientIp();

        $geoIp = new GeoIp($ip);
        $ipAddr = $geoIp->get();

        return response()->json([
            'ip_address'    => $ip,
            'country_code'  => $ipAddr->country_code,
            'country_name'  => $ipAddr->country_name
        ]);
    }
}
