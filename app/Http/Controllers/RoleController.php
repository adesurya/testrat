<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::orderByDesc('id')
            ->get()
            ->transform(function ($role) {
                return [
                    'name'          => $role->name,
                    'permissions'   => $role->permissions->pluck('name')
                ];
            });

        return response()
            ->json([
                'status'    => true,
                'data'      => $roles
            ]);
    }

    public function store(RoleRequest $request)
    {
        $validated = $request->validated();

        $created = Role::create([
            'name'          => strtolower(Str::slug($validated['name'])),
        ]);

        if (isset($validated['permissions']) && count($validated['permissions']))
        {
            $created->syncPermissions($validated['permissions']);
        }

        return response()
            ->json([
                'status'  => true,
                'message' => 'Role has been created.'
            ]);
    }

    public function show(Role $role)
    {
        return response()->json(
            [
                'status'        => true,
                'data'          => [
                    'name'          => $role->name,
                    'permissions'   => $role->permissions->pluck('name')
                ]
            ]
        );
    }

    public function update(RoleRequest $request, Role $role)
    {
        $validate = $request->validated();

        $role->update([
            'name'          => strtolower(Str::slug($validate['name'])),
        ]);

        $role->syncPermissions($validate['permissions']);

        return response()
            ->json([
                'status'  => true,
                'message' => 'Role has been updated.'
            ]);
    }

    public function destroy(Role $role)
    {
        try {
            $role->delete();
            return response()
                ->json([
                    'status'  => true,
                    'message' => 'Role deleted.'
                ]);
        }
        catch (\Exception $e) {
            return response()
                ->json([
                    'status'  => false,
                    'message' => 'An error occurred when deleting role'
                ], 500);
        }
    }
}
