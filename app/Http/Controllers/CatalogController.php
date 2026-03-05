<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $projects = Project::orderByDesc('created_at')->paginate(12);
        return view('catalog.index', compact('projects'));
    }

    public function show(string $slug): View
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $project->increment('views');
        $comments = $project->comments()->where('is_approved', true)->with('user')->latest()->get();
        return view('catalog.show', compact('project', 'comments'));
    }
}
