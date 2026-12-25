<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class ProjectController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Project::class);

        return Inertia::render('ManageProjects', [
            'projects' => Project::latest('updated_at')->latest('id')->get(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->saveProject(new Project, $request);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project added.']);

        return to_route('projects.index');
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->saveProject($project, $request);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project updated.']);

        return to_route('projects.index');
    }

    private function saveProject(Project $project, StoreProjectRequest $request): void
    {
        $old = $project->image_path;
        $project->fill($request->safe()->except(['image', 'remove_image']));
        $file = $request->file('image');

        if ($file instanceof UploadedFile) {
            $path = config('filesystems.database_images')
                ? ProjectImage::store($file)
                : $file->store('projects', 'local');
            if (! $path) {
                throw ValidationException::withMessages(['image' => 'Could not store this image. Please try again.']);
            }
            $project->image_path = $path;
        } elseif ($request->boolean('remove_image')) {
            $project->image_path = null;
        }

        try {
            $project->saveOrFail();
        } catch (Throwable $error) {
            if (isset($path)) {
                $this->removeFile($path);
            }
            throw $error;
        }

        if ($old !== $project->image_path) {
            $this->removeFile($old);
        }
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);
        $project->deleteOrFail();
        $this->removeFile($project->image_path);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project deleted.']);

        return to_route('projects.index');
    }

    private function removeFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'database/')) {
            ProjectImage::remove($path);
        } elseif ($path && str_starts_with($path, 'projects/')) {
            Storage::disk('local')->delete($path);
        }
    }
}
