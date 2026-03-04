<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\Msisdn;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class MsisdnController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'action'   => 'required|in:msisdn,nik'
        ]);

        if($request->action == 'msisdn')
        {
            return $this->msisdn($request);
        }

        if($request->action == 'nik')
        {
            return $this->nik($request);
        }

        abort(404);
    }

    public function msisdn(Request $request)
    {
        $request->validate([
            'search'    => ['required', 'numeric', 'regex:/^(62|0)8[1-9][0-9]{6,13}$/']
        ]);

        $msisdn = $request->search;
        preg_match('/^(62|0)8[1-9][0-9]{6,13}$/', $msisdn, $out);
        if (isset($out[1]) && $out[1] == '0')
            $msisdn = Str::replaceFirst('0', '62', $msisdn);

        $result = Msisdn::findBy(["no_peserta" => $msisdn])->get();

        if ($result->count() == 0)
            return response()->json([
                'status'    => false,
                'message'   => 'Data not found.'
            ], 404);

        return response()->json([
            'status'    => true,
            'data'      => [
                'msisdn'    => $result[0]->no_peserta,
                'provider'  => $result[0]->instansi,
                'info'      => $result->transform(function ($data) {
                    $nik = Citizen::findNik($data->pencarian)->first();
                    return [
                        "nik"                => $data->pencarian,
                        "name"               => $nik?->nama,
                        "birth"              => $nik?->lahir,
                        "address"            => $nik?->alamat,
                        "registered_date"    => Carbon::parse($data->tanggal)->format('d-m-Y'),
                    ];
                })->sortByDesc("registered_date")
                    ->values(),
            ]
        ]);
    }

    public function nik(Request $request)
    {
        $request->validate([
            'search'    => ['required', 'numeric', 'digits:16']
        ]);

        $result = Msisdn::findBy(["pencarian" => $request->search])->get();

        if ($result->count() == 0)
            return response()->json([
                'status'    => false,
                'message'   => 'Data not found.'
            ], 404);

        $nik = Citizen::findNik($request->search)->first();

        return response()->json([
            'status'    => true,
            'data'      => [
                'nik'           => $result[0]->pencarian,
                "name"          => $nik?->nama,
                "birth"         => $nik?->lahir,
                "address"       => $nik?->alamat,
                'msisdn'        => $result->transform(fn($data) => [
                    'msisdn'            => $data->no_peserta,
                    'provider'          => $data->instansi,
                    'registered_date'   => Carbon::parse($data->tanggal)->format('d-m-Y')
                ])->sortByDesc("registered_date")
                    ->values()
            ]
        ]);
    }
}
