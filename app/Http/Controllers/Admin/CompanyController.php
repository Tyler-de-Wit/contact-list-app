<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DestroyCompanyRequest;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Support\Facades\Gate;

final class CompanyController extends Controller
{
    /**
     * Display a listing of the company.
     */
    public function index()
    {
        Gate::authorize('viewAny', Company::class);

        $companies = Company::orderBy('name')->paginate(6);

        return view('admin.companies.index')->with('companies', $companies);
    }

    /**
     * Show the form for creating a new company.
     */
    public function create()
    {
        Gate::authorize('create', Company::class);

        return view('admin.companies.create');
    }

    /**
     * Store a newly created company in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        Gate::authorize('create', Company::class);

        $validated = $request->validated();

        // Get the current authenticated user to add to the request
        $data = [
            'user_id' => auth()->id(),
        ];

        // Add the user and archived data to the request
        $validated = array_merge($validated, $data);

        Company::create($validated);

        return redirect(route('admin.companies.index'))->with(
            'status',
            'Company Created',
        );
    }

    /**
     * Display the specified company.
     */
    public function show(Company $company)
    {
        Gate::authorize('view', $company);

        $company->load([
            'contacts' => function ($query): void {
                $query->active()->forCurrentUser();
            },
        ]);

        return view('admin.companies.show')->with('company', $company);
    }

    /**
     * Show the form for editing the specified company.
     */
    public function edit(string $id)
    {
        $company = Company::find($id);

        if ( ! $company) {
            return redirect()
                ->route('admin.companies.index')
                ->with('error', 'Company not found.');
        }

        Gate::authorize('update', $company);

        return view('admin.companies.edit')->with([
            'company' => $company,
        ]);
    }

    /**
     * Update the specified company in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        Gate::authorize('update', $company);

        $validated = $request->validated();
        $company->update($validated);

        return redirect(route('admin.companies.index'));
    }

    /**
     * Confirm company deletion.
     */
    public function delete(Company $company)
    {
        Gate::authorize('delete', $company);

        return view('admin.companies.delete')->with('company', $company);
    }

    /**
     * Remove the specified company from storage.
     */
    public function destroy(DestroyCompanyRequest $request, string $id)
    {
        $company = Company::find($id);

        $validated = $request->validated();

        // Check if company exists
        if ( ! $company) {
            return redirect()
                ->route('admin.companies.index')
                ->with('error', 'Company not found.');
        }

        Gate::authorize('delete', $company);

        // Require confirmation before deleting company
        if ($validated['confirmation_name'] !== $company->name) {
            return redirect()
                ->route('admin.companies.delete-confirm', $company)
                ->with('error', 'Company name confirmation does not match.');
        }

        $company->delete();

        return redirect(route('admin.companies.index'))->with(
            'message',
            'deleted',
        );
    }
}
