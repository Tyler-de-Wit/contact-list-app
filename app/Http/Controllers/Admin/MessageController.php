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

final class MessageController extends Controller
{
    /**
     * Display a listing of the message.
     */
    public function index()
    {
        $messages = Message::orderBy("name")->paginate(3);

        return view("admin.messages.index")->with("messages", $messages);
    }

    // /**
    //  * Show the form for creating a new message.
    //  *
    //  */
    public function create()
    {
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

    // /**
    //  * Store a newly created message in storage.
    //  */
    public function store(StoreMessageRequest $request)
    {
        $validated = $request->validated();

        Message::create($validated);

        return redirect(route("admin.messages.index"))->with(
            "status",
            "Message Created",
        );
    }

    // /**
    //  * Display the specified message.
    //  */
    public function show(Message $message)
    {
        return view("admin.messages.show")->with("message", $message);
    }

    // /**
    //  * Show the form for editing the specified message.
    //  */
    public function edit(string $id)
    {
        $message = Message::find($id);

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

    // /**
    //  * Update the specified topic in storage.
    //  */
    // public function update(UpdateTopicRequest $request, Topic $topic)
    // {
    //     $validated = $request->validated();
    //     $topic->update($validated);

    //     return redirect(route("admin.topics.index"))->with(
    //         "message",
    //         "updated",
    //     );
    // }

    // /**
    //  * Remove the specified topic from storage.
    //  */
    // public function destroy(Request $request, string $id)
    // {
    //     $topic = Topic::find($id);

    //     // Check if topic exists
    //     if (!$topic) {
    //         return redirect()
    //             ->route("admin.topics.index")
    //             ->with("error", "Topic not found.");
    //     }

    //     // Require confirmation before deleting topic
    //     if ($request->input("name_confirmation") !== $topic->name) {
    //         return redirect()
    //             ->route("admin.topics.delete-confirm", $topic)
    //             ->with("error", "Topic name confirmation does not match.");
    //     }

    //     $topic->delete();

    //     return redirect(route("admin.topics.index"))->with(
    //         "message",
    //         "deleted",
    //     );
    // }

    // /**
    //  * Confirm topic deletion
    //  */
    // public function delete(Topic $topic)
    // {
    //     return view("admin.topics.delete")
    //         ->with("topic", $topic)
    //         ->with("messages");
    // }
}
