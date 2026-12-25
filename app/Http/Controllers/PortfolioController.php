<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Welcome', [
            'projects' => Project::where('is_published', true)->latest('updated_at')->latest('id')->get(),
        ]);
    }

    public function show(Project $project): Response
    {
        abort_unless($project->is_published, 404);

        return Inertia::render('ProjectDetail', ['project' => $project]);
    }

    public function image(Project $project): StreamedResponse
    {
        abort_unless(Gate::allows('view', $project) && $project->image_path, 404);
        if (str_starts_with($project->image_path, 'database/')) {
            return ProjectImage::serve($project->image_path);
        }

        $bundled = in_array($project->image_path, ['screenshots/stream.png', 'screenshots/disaster-connect.png'], true);
        abort_unless($bundled || str_starts_with($project->image_path, 'projects/'), 404);
        $disk = $bundled
            ? Storage::build(['driver' => 'local', 'root' => resource_path()])
            : Storage::disk('local');
        abort_unless($disk->exists($project->image_path), 404);

        return $disk->response($project->image_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
