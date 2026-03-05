<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(int $id): JsonResponse
    {
        $project = Project::findOrFail($id);
        $comments = $project->comments()
            ->where('is_approved', true)
            ->with('user:id,name')
            ->latest()
            ->get();
        return response()->json($comments);
    }

    public function store(Request $request, int $id): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $project = Project::findOrFail($id);

        $comment = $project->comments()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
            'is_approved' => false,
        ]);

        return response()->json($comment, 201);
    }
}
