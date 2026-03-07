<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function updateThumbnail(Request $request, int $id): JsonResponse
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $request->validate([
            'thumbnail' => ['required', 'image', 'max:2048'], // 2MB max
        ]);

        $project = Project::findOrFail($id);

        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }

            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $project->update(['thumbnail' => $path]);
        }

        return response()->json([
            'message' => 'Thumbnail updated successfully.',
            'thumbnail_url' => '/storage/' . $project->thumbnail,
            'project' => $project,
        ]);
    }
}
