<?php

namespace App\Http\Controllers;

use App\Models\Leak\MyPertamina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MyPertaminaController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'action'    => 'required|in:name,email,msisdn,nik'
        ]);

        if ($request->action == 'name')
            return $this->name($request);

        if ($request->action == 'email')
            return $this->email($request);

        if ($request->action == 'msisdn')
            return $this->msisdn($request);

        if ($request->action == 'nik')
            return $this->nik($request);

        abort(404);
    }

    public function name(Request $request)
    {
        $request->validate([
            'search'    => 'required|string|max:255',
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        $result = MyPertamina::select(
            'ID as id',
            'CUSTCODE as cust_code',
            'CUSTNAME as name',
            'IDENTITYTYPE as identity_type',
            'IDENTITYCODE as identity_number',
            'EMAIL as email',
            DB::raw('REPLACE(CUSTPHONE, "+", "") as msisdn'),
            DB::raw('REPLACE(CONTACTPHONE, "+", "") as contact_msisdn'),
            'CUSTADDRESS as address'
        )
            ->whereFullText('CUSTNAME', $request->search)
            ->paginate($limit)
            ->withQueryString();

        return response()->json($result);
    }

    public function email(Request $request)
    {
        $request->validate([
            'search'    => 'required|email',
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        $result = MyPertamina::select(
            'ID as id',
            'CUSTCODE as cust_code',
            'CUSTNAME as name',
            'IDENTITYTYPE as identity_type',
            'IDENTITYCODE as identity_number',
            'EMAIL as email',
            DB::raw('REPLACE(CUSTPHONE, "+", "") as msisdn'),
            DB::raw('REPLACE(CONTACTPHONE, "+", "") as contact_msisdn'),
            'CUSTADDRESS as address'
        )
            ->where('EMAIL', $request->search)
            ->paginate($limit)
            ->withQueryString();

        return response()->json($result);
    }

    public function nik(Request $request)
    {
        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        $request->validate([
            'search'    => 'required|numeric|digits:16',
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $result = MyPertamina::select(
            'ID as id',
            'CUSTCODE as cust_code',
            'CUSTNAME as name',
            'IDENTITYTYPE as identity_type',
            'IDENTITYCODE as identity_number',
            'EMAIL as email',
            DB::raw('REPLACE(CUSTPHONE, "+", "") as msisdn'),
            DB::raw('REPLACE(CONTACTPHONE, "+", "") as contact_msisdn'),
            'CUSTADDRESS as address'
        )
            ->where('IDENTITYCODE', $request->search)
            ->paginate($limit)
            ->withQueryString();

        return response()->json($result);
    }

    public function msisdn(Request $request)
    {
        $request->validate([
            'search'    => ['required', 'numeric', 'regex:/^(62|0)[1-9][1-9][0-9]{6,13}$/'],
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        $msisdn = $request->search;
        preg_match('/^(62|0)[1-9][1-9][0-9]{6,13}$/', $msisdn, $out);

        if ( isset($out[1]) && $out[1] == '0' )
            $msisdn = Str::replaceFirst('0', '+62', $msisdn);

        if ( isset($out[1]) && $out[1] == '62' )
            $msisdn = Str::replaceFirst('62', '+62', $msisdn);

        $result = MyPertamina::select(
            'ID as id',
            'CUSTCODE as cust_code',
            'CUSTNAME as name',
            'IDENTITYTYPE as identity_type',
            'IDENTITYCODE as identity_number',
            'EMAIL as email',
            DB::raw('REPLACE(CUSTPHONE, "+", "") as msisdn'),
            DB::raw('REPLACE(CONTACTPHONE, "+", "") as contact_msisdn'),
            'CUSTADDRESS as address'
        )
            ->where('CUSTPHONE', $msisdn)
            ->orWhere('CONTACTPHONE', $msisdn)
            ->paginate($limit);

        return response()->json($result);
    }

    public function show(Request $request)
    {
        $result = MyPertamina::find($request->id);
        if (!$result)
            return response()->json([
                'status'    => false,
                'message'   => 'Data not found'
            ], 404);

        return response()->json([
            'status'    => true,
            'data'      => [
                'id'                => $result->ID,
                'cust_code'         => $result->CUSTCODE,
                'name'              => $result->CUSTNAME,
                'identity_type'     => $result->IDENTITYTYPE,
                'identity_number'   => $result->IDENTITYCODE,
                'email'             => $result->EMAIL,
                'msisdn'            => Str::replace('+', '', $result->CUSTPHONE),
                'contact_msisdn'    => Str::replace('+', '', $result->CONTACTPHONE),
                'address'           => $result->CUSTADDRESS,
                'gender'            => $result->GENDER,
                'birth_place'       => $result->BIRTHPLACE,
                'birth_date'        => $result->BIRTHDATE,
                'min_balance'       => $result->MINBALANCE,
                'max_balance'       => $result->MAXBALANCE,
                'daily_income'      => $result->DAILYINCOME,
                'monthly_income'    => $result->MONTHLYINCOME,
                'annual_income'     => $result->ANNUALINCOME,
            ]
        ]);
    }
}
