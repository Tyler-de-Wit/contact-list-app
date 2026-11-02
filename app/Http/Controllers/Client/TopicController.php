<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\DestroyTopicRequest;
use App\Http\Requests\Client\StoreTopicRequest;
use App\Http\Requests\Client\UpdateTopicRequest;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

final class TopicController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize("viewAny", Topic::class);

        $user = $request->user();
        $query = $user->can("topics.view-any")
            ? Topic::query()
            : $user->topics();

        $topics = $query->with("messages")->orderBy("name")->paginate(10);

        return view("client.topics.index", ["topics" => $topics]);
    }

    public function show(Request $request, Topic $topic): View
    {
        Gate::authorize("view", $topic);
        $topic->load("messages");
        return view("client.topics.show", ["topic" => $topic]);
    }

    public function create(): View
    {
        Gate::authorize("create", Topic::class);
        return view("client.topics.create");
    }

    public function store(StoreTopicRequest $request): RedirectResponse
    {
        Gate::authorize("create", Topic::class);
        $topic = $request->user()->topics()->create($request->validated());
        return redirect()
            ->route("topics.index")
            ->with("status", "Topic {$topic->id} Created");
    }

    public function edit(Request $request, Topic $topic): View
    {
        Gate::authorize("update", $topic);
        return view("client.topics.edit", ["topic" => $topic]);
    }

    public function update(
        UpdateTopicRequest $request,
        Topic $topic,
    ): RedirectResponse {
        $topic->update($request->validated());
        return redirect()
            ->route("topics.index")
            ->with("status", "Topic {$topic->id} Updated");
    }

    public function delete(Request $request, Topic $topic): View
    {
        Gate::authorize("delete", $topic);

        return view("client.topics.delete")
            ->with("topic", $topic)
            ->with("messages");
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $topic = Topic::find($id);
        Gate::authorize("delete", $topic);

        // Check if topic exists
        if (!$topic) {
            return redirect()
                ->route("topics.index")
                ->with("error", "Topic not found.");
        }

        // Require confirmation before deleting topic
        if ($request->input("confirmation_name") !== $topic->name) {
            return redirect()
                ->route("topics.delete-confirm", $topic)
                ->with("error", "Topic name confirmation does not match.");
        }

        $topic->delete();

        return redirect(route("topics.index"))->with("message", "deleted");
    }
}
