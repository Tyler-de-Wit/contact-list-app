<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreTopicRequest;
use App\Http\Requests\Client\UpdateTopicRequest;
use App\Models\Topic;
use Illuminate\Http\Request;

final class TopicController extends Controller
{
    /**
     * Display a listing of the topic.
     */
    public function index()
    {
        $topics = Topic::orderBy('name')->with('messages')->paginate(6);

        return view('client.topics.index')->with('topics', $topics);
    }

    /**
     * Show the form for creating a new topic.
     */
    public function create()
    {
        return view('client.topics.create');
    }

    /**
     * Store a newly created topic in storage.
     */
    public function store(StoreTopicRequest $request)
    {
        $validated = $request->validated();

        // Get the current authenticated user to add to the request
        $data = [
            'user_id' => auth()->id(),
        ];

        // Add the user and archived data to the request
        $validated = array_merge($validated, $data);

        Topic::create($validated);

        return redirect(route('topics.index'))->with('status', 'Topic Created');
    }

    /**
     * Display the specified topic.
     */
    public function show(Topic $topic)
    {
        $topic->load('messages');

        return view('client.topics.show')->with('topic', $topic);
    }

    /**
     * Show the form for editing the specified topic.
     */
    public function edit(string $id)
    {
        $topic = Topic::find($id);

        if ( ! $topic) {
            return redirect()
                ->route('topics.index')
                ->with('error', 'Topic not found.');
        }

        return view('client.topics.edit')
            ->with('topic', $topic)
            ->with('messages');
    }

    /**
     * Update the specified topic in storage.
     */
    public function update(UpdateTopicRequest $request, Topic $topic)
    {
        $validated = $request->validated();
        $topic->update($validated);

        return redirect(route('topics.index'))->with('message', 'updated');
    }

    /**
     * Remove the specified topic from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $topic = Topic::find($id);

        // Check if topic exists
        if ( ! $topic) {
            return redirect()
                ->route('topics.index')
                ->with('error', 'Topic not found.');
        }

        // Require confirmation before deleting topic
        if ($request->input('confirmation_name') !== $topic->name) {
            return redirect()
                ->route('topics.delete-confirm', $topic)
                ->withErrors(['confirmation_name' => 'Topic name confirmation does not match.']);
        }

        $topic->delete();

        return redirect(route('topics.index'))->with('message', 'deleted');
    }

    /**
     * Confirm topic deletion
     */
    public function delete(Topic $topic)
    {
        return view('client.topics.delete')
            ->with('topic', $topic)
            ->with('messages');
    }
}
