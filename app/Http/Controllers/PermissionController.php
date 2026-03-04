<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermissionRequest;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'status'    => true,
            'data'      => Permission::all()->pluck('name')
        ]);
    }

    public function store(PermissionRequest $request)
    {
        $validated = $request->validated();

        Permission::create([
            'name'          => strtolower(Str::slug($validated['name'])),
        ]);

        return response()
            ->json([
                'status'  => true,
                'message' => 'Permission has been created.'
            ]);
    }

    public function destroy(Permission $permission)
    {
        try {
            $permission->delete();
            return response()
                ->json([
                    'status'  => true,
                    'message' => 'Permission deleted.'
                ]);
        }
        catch (\Exception $e) {
            return response()
                ->json([
                    'status'  => false,
                    'message' => 'An error occurred when deleting permission.'
                ], 500);
        }
    }
}
