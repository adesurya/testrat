<?php

namespace App\Http\Controllers;

use App\Models\CaseManagement;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CaseController extends Controller
{
    public function index(Request $request)
    {
        $result = CaseManagement::with('user');

        return response()->json(
            $result
                ->filter($request->only('search', 'status'))
                ->paginate(25)
                ->withQueryString()
                ->through(function ($data) {
                    return [
                        'id'            => $data->id,
                        'title'         => $data->title,
                        'description'   => Str::words($data->description, 20, '...'),
                        'created_by'    => $data->user->name,
                        'created_at'    => $data->created_at->format('d/m/Y H:i:s'),
                        'count'         => $data->count,
                        'status'        => $data->isOpen(),
                        'can_update'    => $data->user_id == auth()->user()->id,
                    ];
                })
        );
    }

    public function getComment(Request $request, CaseManagement $caseManagement)
    {
        $comments = $caseManagement->comments()
            ->get()
            ->transform(fn($data) => [
                'id'            => $data->id,
                'body'          => $data->body,
                'created_by'    => $data->user->name,
                'time'          => $data->created_at->format('Y-m-d H:i:s'),
                'can_update'    => $data->user_id == auth()->user()->id
            ]);
        return response()->json([
            'status'    => true,
            'data'      => $comments,
            'count'     => $comments->count()
        ]);
    }

    public function storeComment(Request $request, CaseManagement $caseManagement)
    {
        $request->validate([
            //'parent_id'   => 'nullable|exists:comments,id',
            'body'      => 'required|string'
        ]);

        $caseManagement->comments()->create([
            'body'          => $request->body,
            //'parent_id'     => $request?->parent_id,
            'user_id'       => auth()->user()->id
        ]);

        return response()
            ->json([
                'status'  => true,
                'message' => 'Comment has been created.'
            ]);
    }

    public function updateComment(Request $request, CaseManagement $caseManagement)
    {
        $request->validate([
            'body'          => 'required|string'
        ]);

        $comment = $caseManagement->comments()
            ->where([
                'id'            => $request->comment_id,
                'user_id'       => auth()->user()->id
            ])->first();

        if (!$comment)
            return response()
                ->json([
                    'status'  => false,
                    'message' => 'Data not found.'
                ], 404);

        $comment->update([
                'body'  => $request->body
        ]);

        return response()
            ->json([
                'status'  => true,
                'message' => 'Comment has been updated.'
            ]);
    }

    public function destroyComment(Request $request, CaseManagement $caseManagement)
    {
        $comment = $caseManagement->comments()
            ->where([
                'id'            => $request->comment_id,
                'user_id'       => auth()->user()->id
            ])->first();

        if (!$comment)
            return response()
                ->json([
                    'status'  => false,
                    'message' => 'Data not found.'
                ], 404);

        $comment->delete();

        return response()
            ->json([
                'status'  => true,
                'message' => 'Comment has been deleted.'
            ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|min:10|max:255',
            'description'   => 'required|string'
        ]);

        $user = auth()->user();

        $user->cases()
            ->create($request->only(['title', 'description']));

        return response()
            ->json([
                'status'  => true,
                'message' => 'Case has been created.'
            ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $case = $user->cases()->find($request->id);

        $request->validate([
            'title'         => 'required|string|min:10|max:255',
            'description'   => 'required|string'
        ]);

        if (!$case)
            return response()->json([
                'status'     => false,
                'message'    => 'Data not found'
            ], 404);

        $case->update($request->only(['title', 'description']));

        return response()
            ->json([
                'status'  => true,
                'message' => 'Case has been updated.'
            ]);
    }

    public function show(Request $request)
    {
       //$user = auth()->user();
       //$result = $user->cases()->find($request->id);

       $result = CaseManagement::find($request->id);

       if ($result)
       {
           return response()
               ->json([
                   'status'    => true,
                   'data'      =>  [
                       'id'            => $result->id,
                       'title'         => $result->title,
                       'description'   => $result->description,
                       'created_by'    => $result->user->name,
                       'created_at'    => $result->created_at->format('d/m/Y H:i:s'),
                       'count'         => $result->count,
                       'status'        => $result->isOpen(),
                       'can_update'    => $result->user_id == auth()->user()->id,
                   ]
               ]);
       }

       return response()->json([
           'status'     => false,
           'message'    => 'Data not found'
       ], 404);
    }

    public function destroy(Request $request)
    {
        $user = auth()->user();
        $result = $user->cases()->find($request->id);

        if ($result)
        {
            try {
                $result->delete();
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

        return response()->json([
            'status'     => false,
            'message'    => 'Data not found'
        ], 404);
    }

    public function updateStatus(Request $request, CaseManagement $caseManagement)
    {
        if (auth()->user()->id !== $caseManagement->user_id)
        {
            return response()->json([
                'status'     => false,
                'message'    => 'Data not found'
            ], 404);
        }

        $request->validate([
            'status'    => 'required|bool'
        ]);

        if ( (!is_null($caseManagement->closed_at) && $request->status === 1) || (is_null($caseManagement->closed_at) && $request->status === 0))
            return response()->json([
                'status'     => false,
                'message'    => 'Status already set to the same status'
            ], 422);

        if ($request->status === 0)
            $caseManagement->update([
                'closed_at'    => null
            ]);

        if ($request->status === 1)
            $caseManagement->update([
                'closed_at'    => now()
            ]);

        return response()->json([
            'status'     => true,
            'message'    => 'Case status updated.'
        ]);
    }
}
