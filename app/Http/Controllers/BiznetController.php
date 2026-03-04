<?php

namespace App\Http\Controllers;

use App\Models\Biznet\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class BiznetController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'action'    => 'required|in:name,nik,email,msisdn',
        ]);

        if ($request->action == 'name')
        {
            return $this->name($request);
        }

        if ($request->action == 'nik')
        {
            return $this->nik($request);
        }

        if ($request->action == 'email')
        {
            return $this->email($request);
        }

        if ($request->action == 'msisdn')
        {
            return $this->msisdn($request);
        }

        abort(404);
    }

    public function name(Request $request)
    {
        $request->validate([
            'search'    => 'required|string',
            'limit'     => 'numeric'
        ]);

        $search = Str::upper($request->search);

        $result = Customer::findByName($search)
            ->paginate(25)
            ->withQueryString();

        return response()->json(
            $result
        );
    }

    public function nik(Request $request)
    {
        $request->validate([
            'search'    => 'required|numeric',
            'limit'     => 'numeric'
        ]);

        $result = Customer::findBy([
            'identification_number' => $request->search
        ])
            ->paginate(25)
            ->withQueryString();

        return response()->json(
            $result
        );
    }

    public function msisdn(Request $request)
    {
        $request->validate([
            'search'    => 'required|numeric',
            'limit'     => 'numeric'
        ]);

        $search = $request->search;

        preg_match('/^(62|0)8[1-9][0-9]{6,13}$/', $search, $out);

        if (isset($out[1]) && $out[1] == '0')
            $search = Str::replaceFirst('0', '62', $search);

        $result = Customer::findBy([
            'mobile_number' => '+'.$search
        ])
            ->paginate(25)
            ->withQueryString();

        return response()->json(
            $result
        );
    }

    public function email(Request $request)
    {
        $request->validate([
            'search'    => 'required|email',
            'limit'     => 'numeric'
        ]);

        $result = Customer::findBy([
            'email_id' => Str::upper($request->search)
        ])
            ->paginate(25)
            ->withQueryString();

        return response()->json(
            $result
        );
    }

    public function show(Request $request)
    {
        $result = Customer::where('bz_id', $request->id)->first();

        if (!$result)
            return response()->json([
                'status'    => false,
                'message'   => 'Data not found'
            ], 404);

        $data = [
            'biznet_id'             => $result->bz_id,
            'customer_segment'      => $result->customer_segment,
            'customer_category'     => $result->customer_category,
            'name'                  => $result->first_name . ' ' . $result->last_name,
            'dob'                   => $result->date_of_birth?->format('d-m-Y'),
            'identification_type'   => $result->identification_type,
            'identification_number' => $result->identification_number,
            'email'                 => Str::lower($result->email_id),
            'msisdn'                => Str::replace('+', '', $result->mobile_number),
            'addresses'     => $result->addresses->transform(fn($data) => [
                'type'      => $data->address_type,
                'address'   => $data->full_addr
            ]),
            'account'       => $result->contractAccounts->load('contract', 'contract.products')
        ];

        if (!session()->has('view_bz|' . md5($request->id . '|~!SociEye!~') ))
        {
            session()->put('view_bz|' . md5($request->id. '|~!SociEye!~'), 1);
            activity('biznet')
                ->causedBy(auth()->user())
                ->event('view')
                ->withProperties([
                    'type'  => 'biznet_id',
                    'data'  => $data
                ])
                ->log(':causer.name view Biznet ' . $result->bz_id . ' ('.$result->first_name . ' ' . $result->last_name.')');
        }

        return response()->json([
            'status'    => true,
            'data'      => $data
        ]);
    }
}
