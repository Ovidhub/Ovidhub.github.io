<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProjectController extends Controller
{
    public function index()
    {
        return view('projects.index', [
            'caseStudies' => Project::published()->caseStudies()->ordered()->get(),
            'projects' => Project::published()->notCaseStudies()->ordered()->get(),
        ]);
    }

    public function show(Project $project)
    {
        // Route-model binding resolves by slug regardless of publish state, so
        // unpublished projects are rejected here.
        if (! $project->published) {
            throw new NotFoundHttpException;
        }

        return view('projects.show', [
            'project' => $project,
            'related' => Project::published()
                ->where('id', '!=', $project->id)
                ->ordered()
                ->take(3)
                ->get(),
        ]);
    }
}
