<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreContactRequest;
use App\Http\Requests\Admin\UpdateContactRequest;
use App\Models\Company;
use App\Models\Contact;

final class ContactController extends Controller
{
    /**
     * Display a listing of the contact.
     */
    public function index()
    {
        // Eager load and paginate all the contacts from the database
        // that aren't archived and that also belong to the current user
        $contacts = Contact::active()
            ->forCurrentUser()
            ->with(["user", "company"])
            ->paginate(3);

        // Return the index view with the contacts from the query
        return view("admin.contacts.index")->with("contacts", $contacts);
    }

    /**
     * Show the form for creating a new contact.
     */
    public function create()
    {
        // Get all the companies to fill the company dropdown in the view
        $companies = Company::pluck("name", "id");

        return view("admin.contacts.create")->with("companies", $companies);
    }

    /**
     * Store a newly created contact in storage.
     */
    public function store(StoreContactRequest $request)
    {
        // Validate the request
        $validated = $request->validated();

        // Get the current authenticated user and the default archived status
        $data = [
            "user_id" => auth()->id(),
            "archived" => 0,
        ];

        // Add the user and archived data to the request
        $validated = array_merge($validated, $data);

        // Put the request into the database
        Contact::create($validated);

        // Redirect the user
        return redirect(route("admin.contacts.index"));
    }

    /**
     * Display the specified contact.
     */
    public function show(Contact $contact)
    {
        // Query database for current contact and return 404
        // if it is archived or doesn't belong to the current user
        $contact = Contact::active()
            ->forCurrentUser()
            ->findOrFail($contact->id);

        // Eager load the contact and their company from the database
        $contact->load("company");

        // Return the show view with the contact from the query
        return view("admin.contacts.show", compact("contact"));
    }

    /**
     * Show the form for editing the specified contact.
     */
    public function edit(string $id)
    {
        // Query database for current contact and return 404
        // if it is archived or doesn't belong to the current user
        $contact = Contact::active()->forCurrentUser()->find($id);

        // Redirect to index route if contact isn't found
        if (!$contact) {
            return redirect()
                ->route("admin.contacts.index")
                ->with("error", "Contact not found.");
        }

        // Get all the companies to fill the company dropdown in the view
        $companies = Company::pluck("name", "id");

        // Return the edit view with the contact and companies from the query
        return view("admin.contacts.edit")->with([
            "contact" => $contact,
            "companies" => $companies,
        ]);
    }

    /**
     * Update the specified contact in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        // Query database for current contact and return 404
        // if it is archived or doesn't belong to the current user
        $contact = Contact::active()
            ->forCurrentUser()
            ->findOrFail($contact->id);

        // Validate the request
        $validated = $request->validated();

        // Update the request in the database
        $contact->update($validated);

        // Redirect the user
        return redirect(route("admin.contacts.index"));
    }

    /**
     * Remove the specified contact from storage.
     */
    public function destroy(string $id)
    {
        // Query database for current contact and return 404
        // if it is archived or doesn't belong to the current user
        $contact = Contact::active()->forCurrentUser()->find($id);

        // Redirect to index route if contact isn't found
        if (!$contact) {
            return redirect()
                ->route("admin.contacts.index")
                ->with("error", "Contact not found.");
        }

        // Update archived field to true in the database
        $contact->archive();

        // Redirect the user
        return redirect(route("admin.contacts.index"));
    }

    /**
     * Display a listing of the archived contacts.
     */
    public function archived()
    {
        // Eager load and paginate all the contacts from the database that are archived
        $contacts = Contact::archived()
            ->forCurrentUser()
            ->with(["user", "company"])
            ->paginate(6);

        // Return the archived view with the archived contacts from the query
        return view("admin.contacts.archived")->with("contacts", $contacts);
    }

    /**
     * Restore the specified contact from storage.
     */
    public function restore(string $id)
    {
        // Query database for current contact and return 404 if it is archived
        $contact = Contact::archived()->forCurrentUser()->find($id);

        // Redirect to index route if contact isn't found
        if (!$contact) {
            return redirect()
                ->route("admin.contacts.index")
                ->with("error", "Contact not found.");
        }

        // Update archived field to false in the database
        $contact->restore();

        // Redirect the user
        return redirect(route("admin.contacts.index"));
    }
}
