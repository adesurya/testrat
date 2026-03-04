<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Activity;
use App\Models\Permission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->roles()->pluck('name')->first();

        return response()
            ->json([
                'id'            => $user->id,
                'username'      => $user->username,
                'name'          => $user->name,
                'role'          => $role,
                'permissions'   => ($role == 'admin' && ($user->permissions->count() == 0))
                    ? Permission::all()->pluck('name')
                    : optional($user->permissions)->pluck('name'),
            ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|min:4',
            'current_password'  =>  ['nullable', 'required_with:password', 'current_password'],
            'password'          =>  ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user = auth()->user();

        $user->update($request->only('name'));

        if ($request->get('password')) {
            $user->update(['password' => $request->get('password')]);
        }

        return response()->json([
            'status'    => true,
            'message'   => 'Profile updated successfully.'
        ]);
    }

    public function activities(Request $request)
    {
        $activity = Activity::where('causer_id', auth()->user()->id)
            ->where('event', 'view');

        $limit = 25;
        if (request()->filled('limit') && is_numeric(request('limit'))) {
            $limit = request('limit');
        }

        return response()->json(
            $activity
                ->orderBy('created_at', 'DESC')
                ->paginate($limit)
                ->withQueryString()
                ->through(function ($log) {
                    return [
                        'id'    => $log->id,
                        'act'   => $log->log_name,
                        'desc'  => $log->description,
                        'props' => [
                            'type'      => $log->properties['type'],
                            'data'      => $this->getProps($log->properties)
                        ],
                        'date'  => $log->created_at->format('d/m/Y H:i:s')
                    ];
                })
        );
    }

    private function getProps($props)
    {
        switch ($props['type'])
        {
            case 'nik':
                return [
                    'nik'   => $props['data']['NIK'],
                    'nama'  => $props['data']['NAMA_LGKP'],
                    'ttl'   => $props['data']['TMPT_LHR'] . ', ' . $props['data']['TGL_LHR']
                ];

            case 'kk':
                return [];

            case 'bank' :
                return $props['data'];

            case 'e-wallet' :
                return $props['data'];

            case 'company' :
                return [
                    'id'      => $props['data']['id'],
                    'nama'    => $props['data']['nama']
                ];
        }
    }
}
