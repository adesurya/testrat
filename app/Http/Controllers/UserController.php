<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'limit' => 'nullable|numeric'
        ]);

        $limit = 20;

        if ($request->filled('limit')) {
            $limit = $request->limit;
        }

        $users = User::orderBy('created_at', 'DESC')
            ->paginate($limit)
            ->withQueryString();

        return response()->json(
            $users->through(fn($user) => [
                'id'        => $user->id,
                'username'  => $user->username,
                'name'      => $user->name,
                'role'      => $user->roles()->pluck('name')->first(),
                'created'   => Carbon::parse($user->created_at)->format('Y-m-d H:i:s'),
                'updated'   => Carbon::parse($user->updated_at)->format('Y-m-d H:i:s')
            ])
        );
    }

    public function show(User $user)
    {
        return response()->json([
            'status'    => true,
            'data'      => [
                'id'            => $user->id,
                'username'      => $user->username,
                'name'          => $user->name,
                'role'          => $user->roles()->pluck('name')->first(),
                'permissions'   => $user->hasRole('admin')
                    ? $user->getAllPermissions()->pluck('name')
                    : optional($user->permissions)->pluck('name'),
                'created'       => $user->created_at->format('Y-m-d H:i:s'),
                'updated'       => $user->updated_at->format('Y-m-d H:i:s')
            ]
        ]);
    }

    public function store(UserRequest $request)
    {
        $validated = $request->validated();

        $user  = User::create([
            'username'  => $validated['username'],
            'name'      => $validated['name'],
            'password'  => Hash::make($request->password),
        ]);

        $user->assignRole($validated['role']);
        $user->givePermissionTo($validated['permissions']);

        activity('user')
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->event('created')
            ->withProperties([
                'username'  => $validated['username'],
                'name'      => $validated['name'],
                'role'      => $validated['role']
            ])
            ->log(':causer.name add new user '. $validated['username'] . ' with role '. $validated['role']);

        return response()->json([
            'status'    => true,
            'message'   => 'User created.'
        ]);
    }

    public function update(UserRequest $request, User $user)
    {
        $validated = $request->validated();

        $userOld = $user;

        if (
            !(Str::lower($userOld->name) == Str::lower($request->name)) ||
            !($userOld->role == $request->role)
        ) {
            activity('user')
                ->causedBy(auth()->user())
                ->performedOn($user)
                ->event('updated')
                ->withProperties([
                    'old'      => [
                        'name'      => $userOld->name,
                        'role'      => $userOld->role
                    ],
                    'new'      => [
                        'name'      => $validated['name'],
                        'role'      => $request->role
                    ]
                ])
                ->log(':causer.name update user '. $user->username);
        }

        $user->update($request->safe()->only('name'));

        if (isset($validated['role']))
            $user->syncRoles([$validated['role']]);

        if (isset($validated['permissions']))
            $user->syncPermissions($validated['permissions']);

        if ($request->get('password'))
        {
            $user->update(['password' => $validated['password']]);
        }

        return response()->json([
            'status' => true,
            'message'=> 'User updated.'
        ]);
    }

    public function destroy(User $user)
    {
        if ($user->id == auth()->id())
        {
            return response()->json([
                'status' => false,
                'message'=> 'You can`t delete yourself'
            ], 403);
        }

        try {
            activity('user')
                ->causedBy(auth()->user())
                ->performedOn($user)
                ->event('deleted')
                ->withProperties($user)
                ->log(':causer.name delete user '. $user->username);

            $user->delete();
        }
        catch (\Exception $e) {
            return response()->json([
                'status'    => false,
                'message'   => $e->getMessage()
            ]);
        }

        return response()->json([
            'status' => true,
            'message'=> 'User deleted.'
        ]);
    }
}
