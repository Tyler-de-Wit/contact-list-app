<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMessageRequest;
use App\Http\Requests\Admin\UpdateMessageRequest;
use App\Models\Contact;
use App\Models\Message;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class MessageController extends Controller
{
    /**
     * Display a listing of the message.
     */
    public function index()
    {
        Gate::authorize("viewAny", Message::class);

        $messages = Message::orderBy("name")->paginate(3);

        return view("admin.messages.index")->with("messages", $messages);
    }

    /**
     * Show the form for creating a new message.
     */
    public function create()
    {
        Gate::authorize("create", Message::class);

        // Get all the topics to fill the topic dropdown in the view
        $topics = Topic::pluck("name", "id");

        // Get all the contacts to fill the contact dropdown in the view
        $contacts = Contact::active()
            ->forCurrentUser()
            ->get(["id", "first_name", "last_name"])
            ->mapWithKeys(function ($user) {
                return [$user->id => "{$user->first_name} {$user->last_name}"];
            });

        return view("admin.messages.create")->with([
            "topics" => $topics,
            "contacts" => $contacts,
        ]);
    }

    /**
     * Store a newly created message in storage.
     */
    public function store(StoreMessageRequest $request)
    {
        Gate::authorize("create", Message::class);

        $validated = $request->validated();

        // Get the current authenticated user to add to the request
        $data = [
            "user_id" => $request->user()->id(),
        ];

        // Add the user and archived data to the request
        $validated = array_merge($validated, $data);

        Message::create($validated);

        return redirect(route("admin.messages.index"))->with(
            "status",
            "Message Created",
        );
    }

    /**
     * Display the specified message.
     */
    public function show(Message $message)
    {
        Gate::authorize("view", $message);

        $message->load([
            "contact" => function ($query) {
                $query->active()->forCurrentUser();
            },
        ]);

        $message->load("topic");

        return view("admin.messages.show")->with("message", $message);
    }

    /**
     * Show the form for editing the specified message.
     */
    public function edit(string $id)
    {
        $message = Message::find($id);
        Gate::authorize("update", $message);

        if (!$message) {
            return redirect()
                ->route("admin.messages.index")
                ->with("error", "Message not found.");
        }

        // Get all the topics to fill the topic dropdown in the view
        $topics = Topic::pluck("name", "id");

        // Get all the contacts to fill the contact dropdown in the view
        $contacts = Contact::active()
            ->forCurrentUser()
            ->get(["id", "first_name", "last_name"])
            ->mapWithKeys(function ($user) {
                return [$user->id => "{$user->first_name} {$user->last_name}"];
            });

        return view("admin.messages.edit")->with([
            "message" => $message,
            "topics" => $topics,
            "contacts" => $contacts,
        ]);
    }

    /**
     * Update the specified message in storage.
     */
    public function update(UpdateMessageRequest $request, Message $message)
    {
        Gate::authorize("update", $message);

        $validated = $request->validated();
        $message->update($validated);

        return redirect(route("admin.messages.index"));
    }

    /**
     * Confirm message deletion
     */
    public function delete(Message $message)
    {
        Gate::authorize("delete", $message);

        return view("admin.messages.delete")->with("message", $message);
    }

    /**
     * Remove the specified topic from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $message = Message::find($id);
        Gate::authorize("delete", $message);

        // Check if message exists
        if (!$message) {
            return redirect()
                ->route("admin.messages.index")
                ->with("error", "Message not found.");
        }

        // Require confirmation before deleting topic
        if ($request->input("confirmation_name") !== $message->name) {
            return redirect()
                ->route("admin.messages.delete-confirm", $message)
                ->with("error", "Message name confirmation does not match.");
        }

        $message->delete();

        return redirect(route("admin.messages.index"))->with(
            "message",
            "deleted",
        );
    }
}
