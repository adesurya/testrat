<?php

namespace App\Http\Controllers;

use App\Supports\Gojek;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use JetBrains\PhpStorm\Pure;

class GojekController extends Controller
{
    private Gojek $gojek;

    #[Pure] public function __construct()
    {
        $this->gojek = new Gojek();
    }

    public function search(Request $request)
    {
        $request->validate([
            'search'    => 'string|required'
        ]);

        $search = $request->search;

        preg_match('/^(62|0)8[1-9][0-9]{6,13}$/', $search, $out);

        if (isset($out[1]) && $out[1] == '0')
            $search = Str::replaceFirst('0', '62', $search);

        $result = $this->gojek->search([
            'query'     => $search,
            'page'      => $request->get('page'),
            'perPage'   => $request->get('limit')
        ]);

        if (is_null($result))
        {
            return response()->json([
                'status'    => false,
                'message'   => 'Session gojek telah berakhir harap hubungin administrator'
            ], 401);
        }

        return response()->json([
            'status'    => true,
            'data'      => $result
        ]);
    }

    public function bookings(Request $request)
    {
        $request->validate([
            'customer_id'    => 'numeric|required'
        ]);

        $result = $this->gojek->bookings([
            'customer_id'   => $request->customer_id,
            'page'          => $request->get('page'),
            'perPage'       => $request->get('limit')
        ]);

        if (is_null($result))
        {
            return response()->json([
                'status'    => false,
                'message'   => 'Session gojek telah berakhir harap hubungin administrator'
            ], 401);
        }

        return response()->json([
            'status'            => true,
            'data'              => $result
        ]);
    }
}
