<?php

namespace App\Http\Controllers;

use App\Supports\Jasaraharja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'search' => 'required|regex:/([a-zA-Z]+)([0-9]+)([a-zA-Z]+)/',
        ]);

        $jasaraharja = new Jasaraharja();
        $search = Str::upper($request->search);

        $result = Cache::remember(
            'vehicle|'.md5($search . '|~!SociEye!~'),
            7200,
            fn () => $jasaraharja->searchVrn($search)
        );

        if (!is_null($result))
        {
            if (!session()->has('view_nopol|' . md5($search . '|~!SociEye!~') ))
            {
                session()->put('view_nopol|' . md5($search . '|~!SociEye!~'), 1);
                activity('vehicle')
                    ->causedBy(auth()->user())
                    ->event('view')
                    ->withProperties([
                        'type'  => 'nopol',
                        'data'  => $result
                    ])
                    ->log(':causer.name view Vehicle Registration Number ' . $search . ' ('.$result['pemilik'].')');
            }
        }

        return response()->json([
            'status'    => true,
            'data'      => $result
        ]);
    }
}
