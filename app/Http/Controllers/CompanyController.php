<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    public function search(Request $request)
    {
        try {
            $request->validate([
                'action'    => 'required|in:name,manager,nik,nib,npwp',
                'search'    => 'required'
            ]);

            $type = $request->action;
            $search = Str::upper($request->search);

            $searching = null;

            switch ($type)
            {
                case 'name':
                    $searching = 'nama_perusahaan';
                    break;

                case 'manager':
                    $searching = 'nama_pengurus';
                    break;

                case 'nib':
                    $searching = 'nib';
                    break;

                case 'nik':
                    $searching = 'nomor_identitas';
                    break;

                case 'npwp':
                    $searching = 'npwp_perusahaan';
                    break;
            }

            $oss = new \App\Supports\Oss();

            $result = Cache::remember(
                'company|'.md5($searching . $search . '|~!SociEye!~'),
                7200,
                fn () => $oss->search([
                    $searching => $search
                ])
            );

            return response()->json(
                $result->transform(fn($data) => [
                    'id'                    => $data['id'],
                    'jenis_perusahaan'      => $data['jenis_perusahaan'],
                    'nama'                  => $data['nama'],
                    'status_penanaman_modal'=> $data['status_penanaman_modal'],
                    'skala_usaha'           => $data['skala_usaha'],
                    'nik'                   => $data['nik'],
                    'npwp'                  => $data['npwp'],
                    'nib'                   => $data['nib'],
                    'nib_terbit'            => $data['tanggal_terbit_oss'],
                    'alamat'                => $data['alamat'],
                    'status_nib'            => $data['status_nib'],
                ])
                    ->paginate(25)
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

    public function show(Request $request)
    {
        $result = Company::find($request->id);

        if ($result)
        {
            if (!session()->has('view_company|' . md5($request->id . '|~!SociEye!~') ))
            {
                session()->put('view_company|' . md5($request->id . '|~!SociEye!~'), 1);
                activity('company')
                    ->causedBy(auth()->user())
                    ->event('view')
                    ->withProperties([
                        'type'  => 'company',
                        'data'  => $result
                    ])
                    ->log(':causer.name view Company ' . $result->nama);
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
