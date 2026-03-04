<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\Region\Pov;
use App\Supports\Dukcapil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use JetBrains\PhpStorm\Pure;

class CitizenController extends Controller
{
    private Dukcapil $dukcapil;

    #[Pure] public function __construct()
    {
        $this->dukcapil = new Dukcapil();
    }

    public function nik(Request $request)
    {
        $request->validate([
            'search'    => 'required|numeric|digits:16'
        ]);

        try {
            $search = $request->search;

            /*$citizen = Cache::rememberForever(
                'CitizenNIKInfo|' . md5(Str::upper($search) . '|SocEye|'),
                fn () => $this->dukcapil->searchNik($search)
            );*/

            $citizen = Citizen::getNik($search)->first();

            if ($citizen) // isset key NIK
            {
                $citizen = $citizen->toArray(); //
                $citizen = array_change_key_case($citizen, CASE_UPPER); //
                $citizen['FOTO'] = null;

                if (!session()->has('view_nik|' . md5($citizen['NIK'] . '|~!SociEye!~') ))
                {
                    session()->put('view_nik|' . md5($citizen['NIK'] . '|~!SociEye!~'), 1);
                    activity('citizen')
                        ->causedBy(auth()->user())
                        ->event('view')
                        ->withProperties([
                            'type'  => 'nik',
                            'data'  => $citizen
                        ])
                        ->log(':causer.name view Citizen NIK ' . $citizen['NIK'] . ' ('.$citizen['NAMA_LGKP'].')');
                }

                return response()->json([
                    'status'    => true,
                    'data'      => $citizen
                ]);
            }
        }
        catch (\Exception $e) {
            logger($e->getMessage());
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }

    public function kk(Request $request)
    {
        $request->validate([
            'search'    => 'required|numeric|digits:16'
        ]);

        try {
            $search = $request->search;

            /*$result = Cache::rememberForever(
                'CitizenFamilyCard|' . md5(Str::upper($search) . '|SocEye|'),
                fn () => $this->dukcapil->searchKk(Str::upper($search))
            );*/

            $result = Citizen::getKk($search)
                ->get()
                ->map(fn($data) => array_change_key_case($data->toArray(), CASE_UPPER));

            if ($result->count())
            {
                if (!session()->has('view_kk|' . md5($search . '|~!SociEye!~') ))
                {
                    session()->put('view_kk|' . md5($search . '|~!SociEye!~'), 1);
                    activity('citizen')
                        ->causedBy(auth()->user())
                        ->event('view')
                        ->withProperties([
                            'type'  => 'kk',
                            'data'  => $result
                        ])
                        ->log(':causer.name view Citizen Family Card No ' . $search);
                }

                return response()->json([
                    'status'    => true,
                    'data'      => $result
                ]);
            }
        }
        catch (\Exception $e) {
            logger($e->getMessage());
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }

    public function name(Request $request)
    {
        $request->validate([
            'search'            => 'required|string|min:4|max:255',
            'limit'             => 'nullable|numeric|lte:100',

            'filter'            => 'array|nullable',
            //'filter.*'          => 'nullable|numeric',
        ]);

        $limit = 25;
        try {
            $name = Str::upper($request->search);

            $result = Citizen::searchName($name);

            if ($request->filled('limit') && $request->limit > 1)
            {
                $limit = $request->limit;
            }

            if ($request->filled('filter') && $request->filled('filter.pob'))
            {
                $result->where('BIODATA_WNI.TMPT_LHR', $request->filter['pob']);
            }

            if ($request->filled('filter') && $request->filled('filter.prov'))
            {
                $result->where('BIODATA_WNI.no_prop', $request->filter['prov']);
            }

            if ($request->filled('filter') && $request->filled('filter.kab'))
            {
                $result->where('BIODATA_WNI.no_kab', $request->filter['kab']);
            }

            if ($request->filled('filter') && $request->filled('filter.kec'))
            {
                $result->where('BIODATA_WNI.no_kec', $request->filter['kec']);
            }

            if ($request->filled('filter') && $request->filled('filter.kel'))
            {
                $result->where('BIODATA_WNI.no_kel', $request->filter['kel']);
            }

            return response()->json(
                $result->paginate($limit)
                    ->withQueryString()
            );

        }
        catch (\Exception $e) {
            logger($e->getMessage());
        }

        return response()->json([
            'status'    => false,
            'message'   => 'Data not found'
        ], 404);
    }
}
