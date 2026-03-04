<?php

namespace App\Http\Controllers;

use App\Models\Imigration\Passport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PassportController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'action'    => 'required|in:name,nik,passport',
        ]);

        if ($request->action == 'name')
        {
            return $this->name($request);
        }

        if ($request->action == 'nik')
        {
            return $this->nik($request);
        }

        if ($request->action == 'passport')
        {
            return $this->show($request);
        }

        abort(404);
    }

    public function name(Request $request)
    {
        $request->validate([
            'search'    => 'required|string|min:4|max:255',
            'limit'     => 'nullable|lte:100'
        ]);

        $limit = 25;
        if ($request->filled('limit') && is_numeric($request->limit)){
            $limit = $request->limit;
        }

        $search = Str::upper($request->search);

        return response()->json(
            Passport::findByName($search)
                ->paginate($limit)
                ->withQueryString()
                ->through(fn($data) => [
                    'name'                      => $data->name,
                    'birth'                     => $data->place_of_birth . ', ' . $data->date_of_birth,
                    'identity_type'             => $data->identity_type,
                    'identity_no'               => $data->identity_no,
                    'passport_number'           => $data->passport_number,
                    'passport_date_of_issue'    => $data->passport_date_of_issue,
                    'passport_date_of_expiry'   => $data->passport_date_of_expiry,
                ])

        );
    }

    public function nik(Request $request)
    {
        $request->validate([
            'search'    => 'required|numeric|digits:16',
            'limit'     => 'nullable|lte:100'
        ]);

        $limit = 25;
        if ($request->filled('limit') && is_numeric($request->limit)) {
            $limit = $request->limit;
        }

            return response()->json(
            Passport::findBy([
                'nik'   => $request->search
            ])
                ->paginate($limit)
                ->withQueryString()
                ->through(fn($data) => [
                    'name'                      => $data->name,
                    'birth'                     => $data->place_of_birth . ', ' . $data->date_of_birth,
                    'identity_type'             => $data->identity_type,
                    'identity_no'               => $data->identity_no,
                    'passport_number'           => $data->passport_number,
                    'passport_date_of_issue'    => $data->passport_date_of_issue,
                    'passport_date_of_expiry'   => $data->passport_date_of_expiry,
                ])
        );
    }

    public function show(Request $request)
    {
        $request->validate([
            'search'    => 'required|string',
        ]);

        $search = Str::upper($request->search);

        $result = Cache::remember(
            'Imigration|Passport|' . md5(Str::upper($search) . '|!SociEye!|'),
            7200,
            fn () => Passport::findBy([
                'no_paspor'   => $search
            ])->first()
        );

        if ($result)
        {
            if (!session()->has('view_passport|' . md5($search . '|~!SociEye!~') ))
            {
                session()->put('view_passport|' . md5($search . '|~!SociEye!~'), 1);
                activity('imigration')
                    ->causedBy(auth()->user())
                    ->event('view')
                    ->withProperties([
                        'type'  => 'passport',
                        'data'  => $result
                    ])
                    ->log(':causer.name view Passport No ' . $search . ' ('.$result->name.')');
            }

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
}
