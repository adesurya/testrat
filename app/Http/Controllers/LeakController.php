<?php

namespace App\Http\Controllers;

use App\Models\Leak\Bsi;
use App\Models\Leak\Travelio;
use App\Models\Leak\Trello;
use App\Models\Leak\TriCust;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LeakController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'action'    => 'required|in:name,email,msisdn',
        ]);

        if ($request->action == 'email')
            return $this->email($request);

        if ($request->action == 'name')
            return $this->name($request);

        if ($request->action == 'msisdn')
            return $this->msisdn($request);

        abort(404);
    }

    public function email(Request $request)
    {
        $request->validate([
            'search'    => 'required|email',
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $email = $request->search;

        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        $tri = TriCust::select(
            "CustomerName as name",
            "Email as email",
            DB::raw("(SELECT NULL) as msisdn"),
            "Address as address",
            DB::raw("(SELECT 'Tri Cust') as source")
        )->where("Email", $email);

        $bsi = Bsi::select(
            "Name as name",
            "email",
            "MSISDN as msisdn",
            DB::raw("(SELECT NULL) as address"),
            DB::raw("(SELECT 'BSI Data') as source")
        )->where("email", $email);

        $travelio = Travelio::select(
            "name",
            "email",
            "phone as msisdn",
            "address",
            DB::raw("(SELECT 'Travelio') as source")
        )->where("email", $email);

        $trello = Trello::select(
            "fullname as name",
            "email",
            DB::raw("(SELECT NULL) as msisdn"),
            DB::raw("(SELECT NULL) as address"),
            DB::raw("(SELECT 'Trello') as source")
        )->where("email", $email);

        return response()->json(
            $tri
                ->union($bsi)
                ->union($travelio)
                ->union($trello)
                ->paginate($limit)
                ->withQueryString()
        );
    }

    public function name(Request $request)
    {
        $request->validate([
            'search'    => 'required|string|max:255',
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $name = $request->search;
        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        $tri = TriCust::select(
            "CustomerName as name",
            "Email as email",
            DB::raw("(SELECT NULL) as msisdn"),
            "Address as address",
            DB::raw("(SELECT 'Tri Cust') as source")
        )->whereFullText("CustomerName", $name);

        $bsi = Bsi::select(
            "Name as name",
            "email",
            "MSISDN as msisdn",
            DB::raw("(SELECT NULL) as address"),
            DB::raw("(SELECT 'BSI Data') as source")
        )->whereFullText("Name", $name);

        $travelio = Travelio::select(
            "name",
            "email",
            "phone as msisdn",
            "address",
            DB::raw("(SELECT 'Travelio') as source")
        )->whereFullText("name", $name);

        $trello = Trello::select(
            "fullname as name",
            "email",
            DB::raw("(SELECT NULL) as msisdn"),
            DB::raw("(SELECT NULL) as address"),
            DB::raw("(SELECT 'Trello') as source")
        )->whereFullText("fullname", $name);

        return response()->json(
            $tri
                ->union($bsi)
                ->union($travelio)
                ->union($trello)
                ->paginate($limit)
                ->withQueryString()
        );
    }

    public function msisdn(Request $request)
    {
        $request->validate([
            'search'    => ['required', 'numeric', 'regex:/^(62|0)8[1-9][0-9]{6,13}$/'],
            'limit'     => 'nullable|numeric|lte:100',
        ]);

        $msisdn = $request->search;
        $limit = 25;
        if ($request->filled('limit') && $request->limit > 1)
        {
            $limit = $request->limit;
        }

        preg_match('/^(62|0)8[1-9][0-9]{6,13}$/', $msisdn, $out);

        if ( isset($out[1]) && $out[1] == '0' )
            $msisdn = Str::replaceFirst('0', '', $msisdn);

        if ( isset($out[1]) && $out[1] == '62' )
            $msisdn = Str::replaceFirst('62', '', $msisdn);

        $bsi = Bsi::select(
            "Name as name",
            "email",
            "MSISDN as msisdn",
            DB::raw("(SELECT NULL) as address"),
            DB::raw("(SELECT 'BSI Data') as source")
        )->where("MSISDN", $msisdn);

        $travelio = Travelio::select(
            "name",
            "email",
            "phone as msisdn",
            "address",
            DB::raw("(SELECT 'Travelio') as source")
        )->where("phone", '+62' . $msisdn)->orWhere("phone", '0' . $msisdn);

        return response()->json(
            $bsi
                ->union($travelio)
                ->paginate($limit)
                ->withQueryString()
        );
    }
}
