<?php

namespace App\Http\Controllers;

use App\Models\Region\Kab;
use App\Models\Region\Kec;
use App\Models\Region\Kel;
use App\Models\Region\Pov;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function prov()
    {
        return response()->json([
            'status'    => true,
            'data'      => Pov::query()
                ->select('NO_PROP as id', 'NAMA_PROP as name')
                ->whereNot('NO_PROP', 99)
                ->orderBy('NO_PROP', 'ASC')
                ->get()
        ]);
    }

    public function kab(Request $request)
    {
        $request->validate([
            'prov' => 'required|numeric'
        ]);

        $result = Kab::query()
            ->select('NO_KAB as id', 'NAMA_KAB as name')
            ->where('NO_PROP', $request->prov)
            ->orderBy('NO_KAB', 'ASC')
            ->get();

        if ($result->count())
        {
            return response()->json([
                'status'    => true,
                'data'      => $result
            ]);
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }

    public function kec(Request $request)
    {
        $request->validate([
            'prov' => 'required|numeric',
            'kab' => 'required|numeric'
        ]);

        $result = Kec::query()
            ->select('NO_KEC as id', 'NAMA_KEC as name')
            ->where([
                'NO_PROP' => $request->prov,
                'NO_KAB' => $request->kab,
            ])
            ->orderBy('NO_KEC', 'ASC')
            ->get();

        if ($result->count())
        {
            return response()->json([
                'status' => true,
                'data' => $result
            ]);
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }

    public function kel(Request $request)
    {
        $request->validate([
            'prov' => 'required|numeric',
            'kab' => 'required|numeric',
            'kec' => 'required|numeric'
        ]);

        $result = Kel::query()
            ->select('NO_KEL as id', 'NAMA_KEL as name')
            ->where([
                'NO_PROP' => $request->prov,
                'NO_KAB' => $request->kab,
                'NO_KEC' => $request->kec,
            ])
            ->orderBy('NO_KEL', 'ASC')
            ->get();

        if ($result->count())
        {
            return response()->json([
                'status' => true,
                'data' => $result
            ]);
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }
}
