<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

final class ContactController extends Controller
{
    /**
     * Display a listing of the contact.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new contact.
     */
    public function create()
    {
        return view("admin.contacts.create");
    }

    /**
     * Store a newly created contact in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified contact.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified contact.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified contact in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified contact from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
