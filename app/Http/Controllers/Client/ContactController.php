<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\DestroyContactRequest;
use App\Http\Requests\Client\StoreContactRequest;
use App\Http\Requests\Client\UpdateContactRequest;
use App\Models\Company;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class ContactController extends Controller
{
    /**
     * Display a listing of the contact.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Contact::class);

        $user = $request->user();

        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            // Eager load and paginate all the contacts from the database that aren't archived
            $contacts = Contact::active()
                ->with(['user', 'company'])
                ->paginate(6);
        } else {
            // Eager load and paginate all the contacts from the database that aren't archived and belong to the current user
            $contacts = Contact::active()
                ->forCurrentUser()
                ->with(['user', 'company'])
                ->paginate(6);
        }

        // Return the index view with the contacts from the query
        return view('client.contacts.index')->with('contacts', $contacts);
    }

    /**
     * Show the form for creating a new contact.
     */
    public function create()
    {
        Gate::authorize('create', Contact::class);

        // Get all the companies to fill the company dropdown in the view
        $companies = Company::pluck('name', 'id');

        return view('client.contacts.create')->with('companies', $companies);
    }

    /**
     * Store a newly created contact in storage.
     */
    public function store(StoreContactRequest $request)
    {
        Gate::authorize('create', Contact::class);

        // Validate the request
        $validated = $request->validated();

        // Get the current authenticated user and the default archived status
        $data = [
            'user_id' => auth()->id(),
            'archived' => 0,
        ];

        // Add the user and archived data to the request
        $validated = array_merge($validated, $data);

        // Put the request into the database
        Contact::create($validated);

        // Redirect the user
        return redirect(route('contacts.index'));
    }

    /**
     * Display the specified contact.
     */
    public function show(Request $request, Contact $contact)
    {
        Gate::authorize('view', $contact);

        $user = $request->user();

        // Get all contacts for admin and staff and only assigned to contacts for clients
        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            $contact = Contact::active()->findOrFail($contact->id);
        } else {
            $contact = Contact::active()
                ->forCurrentUser()
                ->findOrFail($contact->id);
        }

        // Eager load the contact's company from the database
        $contact->load('company');

        // Return the show view with the contact from the query
        return view('client.contacts.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified contact.
     */
    public function edit(Request $request, string $id)
    {
        $user = $request->user();

        // Get all contacts for admin and staff and only assigned to contacts for clients
        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            $contact = Contact::active()->find($id);
        } else {
            $contact = Contact::active()->forCurrentUser()->find($id);
        }

        // Redirect to index route if contact isn't found
        if ( ! $contact) {
            return redirect()
                ->route('contacts.index')
                ->with('error', 'Contact not found.');
        }

        Gate::authorize('update', $contact);

        // Get all the companies to fill the company dropdown in the view
        $companies = Company::pluck('name', 'id');

        // Return the edit view with the contact and companies from the query
        return view('client.contacts.edit')->with([
            'contact' => $contact,
            'companies' => $companies,
        ]);
    }

    /**
     * Update the specified contact in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        Gate::authorize('update', $contact);

        $user = $request->user();

        // Get all contacts for admin and staff and only assigned to contacts for clients
        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            $contact = Contact::active()->findOrFail($contact->id);
        } else {
            $contact = Contact::active()
                ->forCurrentUser()
                ->findOrFail($contact->id);
        }

        // Validate the request
        $validated = $request->validated();

        // Update the request in the database
        $contact->update($validated);

        // Redirect the user
        return redirect(route('contacts.index'));
    }

    /**
     * Archive the specified contact from storage.
     */
    public function archive(Request $request, string $id)
    {
        $user = $request->user();

        // Get all contacts for admin and staff and only assigned to contacts for clients
        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            $contact = Contact::active()->find($id);
        } else {
            $contact = Contact::active()->forCurrentUser()->find($id);
        }

        // Redirect to index route if contact isn't found
        if ( ! $contact) {
            return redirect()
                ->route('contacts.index')
                ->with('error', 'Contact not found.');
        }

        Gate::authorize('delete', $contact);

        // Update archived field to true in the database
        $contact->archive();

        // Redirect the user
        return redirect(route('contacts.index'));
    }

    /**
     * Confirm contact deletion
     */
    public function delete(Request $request, Contact $contact)
    {
        Gate::authorize('delete', $contact);

        $user = $request->user();

        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            $contact = Contact::find($contact->id);
        } else {
            $contact = Contact::forCurrentUser()->find($contact->id);
        }

        return view('client.contacts.delete')->with('contact', $contact);
    }

    /**
     * Remove the specified contact from storage.
     */
    public function destroy(DestroyContactRequest $request, string $id)
    {
        $user = $request->user();

        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            $contact = Contact::find($id);
        } else {
            $contact = Contact::forCurrentUser()->find($id);
        }

        $validated = $request->validated();

        // Check if contact exists
        if ( ! $contact) {
            return redirect()
                ->route('contacts.index')
                ->with('error', 'Contact not found.');
        }

        // Require confirmation before deleting contact
        if (
            $validated['confirmation_name'] !==
            $contact->first_name . ' ' . $contact->last_name
        ) {
            return redirect()
                ->route('contacts.delete-confirm', $contact)
                ->with('error', 'Contact name confirmation does not match.');
        }

        Gate::authorize('delete', $contact);

        $contact->delete();

        return redirect(route('contacts.index'))->with('message', 'deleted');
    }

    /**
     * Display a listing of the archived contacts.
     */
    public function archived(Request $request)
    {
        Gate::authorize('viewAny', Contact::class);

        $user = $request->user();

        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            // Eager load and paginate all the contacts from the database that aren't archived
            $contacts = Contact::archived()
                ->with(['user', 'company'])
                ->paginate(6);
        } else {
            // Eager load and paginate all the contacts from the database that aren't archived and belong to the current user
            $contacts = Contact::archived()
                ->forCurrentUser()
                ->with(['user', 'company'])
                ->paginate(6);
        }

        // Return the archived view with the archived contacts from the query
        return view('client.contacts.archived')->with('contacts', $contacts);
    }

    /**
     * Restore the specified contact from storage.
     */
    public function restore(Request $request, string $id)
    {
        $user = $request->user();

        // Get all contacts for admin and staff and only assigned to contacts for clients
        if ($user->hasRole('admin') | $user->hasRole('staff')) {
            $contact = Contact::archived()->find($id);
        } else {
            $contact = Contact::archived()->forCurrentUser()->find($id);
        }

        // Redirect to index route if contact isn't found
        if ( ! $contact) {
            return redirect()
                ->route('contacts.index')
                ->with('error', 'Contact not found.');
        }

        Gate::authorize('update', $contact);

        // Update archived field to false in the database
        $contact->restore();

        // Redirect the user
        return redirect(route('contacts.index'));
    }
}
