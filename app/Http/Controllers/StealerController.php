<?php

namespace App\Http\Controllers;

use App\Models\Leak\Stealer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StealerController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'search'    => 'required',
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        $result = Stealer::where('username', $request->search)
            ->paginate($limit)
            ->withQueryString()
            ->through(function ($data) {
                return [
                    'username'      => $data->Username,
                    'password'      => $data->Pass,
                    'url'           => $data->URL,
                ];
            });

        return response()->json($result);
    }
}
