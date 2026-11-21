<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DestroyTopicRequest;
use App\Http\Requests\Admin\StoreTopicRequest;
use App\Http\Requests\Admin\UpdateTopicRequest;
use App\Models\Topic;
use Illuminate\Support\Facades\Gate;

final class TopicController extends Controller
{
    /**
     * Display a listing of the topic.
     */
    public function index()
    {
        Gate::authorize('viewAny', Topic::class);

        $topics = Topic::orderBy('name')->with('messages')->paginate(6);

        return view('admin.topics.index')->with('topics', $topics);
    }

    /**
     * Show the form for creating a new topic.
     */
    public function create()
    {
        Gate::authorize('create', Topic::class);

        return view('admin.topics.create');
    }

    /**
     * Store a newly created topic in storage.
     */
    public function store(StoreTopicRequest $request)
    {
        Gate::authorize('create', Topic::class);

        $validated = $request->validated();

        // Get the current authenticated user to add to the request
        $data = [
            'user_id' => auth()->id(),
        ];

        // Add the user and archived data to the request
        $validated = array_merge($validated, $data);

        Topic::create($validated);

        return redirect(route('admin.topics.index'))->with(
            'status',
            'Topic Created',
        );
    }

    /**
     * Display the specified topic.
     */
    public function show(Topic $topic)
    {
        Gate::authorize('view', $topic);

        $topic->load('messages');

        return view('admin.topics.show')->with('topic', $topic);
    }

    /**
     * Show the form for editing the specified topic.
     */
    public function edit(string $id)
    {
        $topic = Topic::find($id);

        if ( ! $topic) {
            return redirect()
                ->route('admin.topics.index')
                ->with('error', 'Topic not found.');
        }

        Gate::authorize('update', $topic);

        return view('admin.topics.edit')
            ->with('topic', $topic)
            ->with('messages');
    }

    /**
     * Update the specified topic in storage.
     */
    public function update(UpdateTopicRequest $request, Topic $topic)
    {
        Gate::authorize('update', $topic);

        $validated = $request->validated();
        $topic->update($validated);

        return redirect(route('admin.topics.index'))->with(
            'message',
            'updated',
        );
    }

    /**
     * Remove the specified topic from storage.
     */
    public function destroy(DestroyTopicRequest $request, string $id)
    {
        $topic = Topic::find($id);

        $validated = $request->validated();

        // Check if topic exists
        if ( ! $topic) {
            return redirect()
                ->route('admin.topics.index')
                ->with('error', 'Topic not found.');
        }

        Gate::authorize('delete', $topic);

        // Require confirmation before deleting topic
        if ($validated['confirmation_name'] !== $topic->name) {
            return redirect()
                ->route('admin.topics.delete-confirm', $topic)
                ->with('error', 'Topic name confirmation does not match.');
        }

        $topic->delete();

        return redirect(route('admin.topics.index'))->with(
            'message',
            'deleted',
        );
    }

    /**
     * Confirm topic deletion
     */
    public function delete(Topic $topic)
    {
        Gate::authorize('delete', $topic);

        return view('admin.topics.delete')
            ->with('topic', $topic)
            ->with('messages');
    }
}
