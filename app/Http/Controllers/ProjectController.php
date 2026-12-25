<?php
namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Project::class);
        return Inertia::render('ManageProjects', [
            'projects' => Project::latest('updated_at')->latest('id')->get(),
        ]);
    }
}
