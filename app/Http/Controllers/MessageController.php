<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        Message::create($request->validated());

        return to_route('home');
    }

    public function index(?Message $message = null): Response
    {
        if ($message) {
            Gate::authorize('view', $message);
        }

        return Inertia::render('Inbox', [
            'messages' => Message::latest('id')->get(['id', 'name', 'is_read', 'created_at']),
            'current' => $message,
            'unread' => Message::where('is_read', false)->count(),
        ]);
    }

    public function read(Message $message): RedirectResponse
    {
        Gate::authorize('update', $message);
        Message::whereKey($message->id)->where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Marked as read.']);

        return to_route('inbox', ['message' => $message]);
    }
}
