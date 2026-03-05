<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::orderByDesc('created_at')->paginate(12);
        return response()->json($projects);
    }

    public function show(int $id): JsonResponse
    {
        $project = Project::findOrFail($id);
        return response()->json($project);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'status' => ['sometimes', 'string', 'in:Aktif,Segera Hadir,Arsip'],
            'content' => ['sometimes', 'nullable', 'string'],
            'target_url' => ['sometimes', 'nullable', 'url'],
        ]);

        $project = Project::findOrFail($id);
        $project->update($validated);

        return response()->json($project);
    }
}
