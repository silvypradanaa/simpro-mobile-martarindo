<?php

namespace App\Http\Controllers\Direktur;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['creator', 'expenses'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('direktur.projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load('creator', 'assignedUsers', 'fieldReports.reporter', 'expenses.category');
        return view('direktur.projects.show', compact('project'));
    }
}