<?php

namespace App\Http\Controllers\Log;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::query()
            ->whereHas('causer')
            ->orderBy('created_at', 'DESC');

        $limit = 25;
        if (request()->filled('limit') && is_numeric(request('limit'))) {
            $limit = request('limit');
        }

        if (request()->filled('user'))
        {
            $activities->whereHas('causer', function($causer) {
                $causer->where('name', request('user'));
            });
        }

        if (request()->filled('search'))
        {
            $activities->where('description', 'like', '%' . request('search') . '%');
        }

        if (request()->filled('fromDate') && request()->filled('toDate'))
        {
            try {
                $startDate  = Carbon::createFromFormat('Y-m-d', request('fromDate'))->toDateTimeString();
                $endDate    = Carbon::createFromFormat('Y-m-d', request('toDate'))->toDateTimeString();

                $activities->whereBetween('created_at', [
                    $startDate,
                    $endDate
                ]);

            } catch (\Exception $e) {
                logger($e->getMessage());
            }
        }

        return response()->json(
            $activities
                ->paginate($limit)
                ->withQueryString()
                ->through(function ($log) {
                    return [
                        'type'          => $log->log_name,
                        'causer'        => [
                            'id'        => optional($log->causer)->id,
                            'name'      => optional($log->causer)->name,
                        ],
                        'description'   => $log->description,
                        'date'          => $log->created_at->format('d/m/Y H:i:s')
                    ];
                })
        );
    }
}
