<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'total' => Project::count(),
            'published' => Project::where('is_published', true)->count(),
            'messages' => Message::count(),
            'unread' => Message::where('is_read', false)->count(),
            'recent' => Project::latest('updated_at')->latest('id')->limit(4)->get(),
        ]);
    }
}
