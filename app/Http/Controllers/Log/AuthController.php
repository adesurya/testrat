<?php

namespace App\Http\Controllers\Log;

use App\Http\Controllers\Controller;
use App\Models\AuthenticationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $authLogs = AuthenticationLog::whereHas('user')
            ->with('user')
            ->orderBy('id', 'DESC');

        $limit = 50;
        if (request()->filled('limit') && is_numeric(request('limit')))
        {
            $limit = request('limit');
        }

        if (request()->filled('search'))
        {
            $authLogs
                ->where('ip_address',  'LIKE', request('search') . '%')
                ->orWhereHas('user', function ($q) {
                    $q
                        ->where('name', 'LIKE', request('search') . '%')
                        ->orWhere('username', '=', request('search'));
                })
            ;
        }

        if (request()->filled('fromDate') && request()->filled('toDate'))
        {
            try {
                $startDate  = Carbon::createFromFormat('Y-m-d', request('fromDate'))->toDateTimeString();
                $endDate    = Carbon::createFromFormat('Y-m-d', request('toDate'))->toDateTimeString();

                $authLogs->whereBetween('login_at', [
                    $startDate,
                    $endDate
                ]);

            } catch (\Exception $e) {
                logger($e->getMessage());
            }
        }

        return response()->json(
            $authLogs
                ->paginate($limit)
                ->withQueryString()
                ->through(function ($log) {
                    return [
                        'user'          => [
                            'id'        => $log->user_id,
                            'name'      => $log->user->name
                        ],
                        'user_agent'     => $log->user_agent,
                        'ip_address'     => $log->ip_address,
                        'login_at'       => $log->login_at ? Carbon::parse($log->login_at)->format('d/m/Y H:i:s') : '-',
                        'logout_at'      => $log->logout_at ? Carbon::parse($log->logout_at)->format('d/m/Y H:i:s') : '-',
                    ];
                })
        );
    }
}
