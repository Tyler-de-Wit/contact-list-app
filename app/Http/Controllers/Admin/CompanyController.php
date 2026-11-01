<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCompanyRequest;
use App\Http\Requests\Admin\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;

final class CompanyController extends Controller
{
    /**
     * Display a listing of the company.
     */
    public function index()
    {
        $companies = Company::orderBy("name")->paginate(3);

        return view("admin.companies.index")->with("companies", $companies);
    }

    /**
     * Show the form for creating a new company.
     */
    // public function create()
    // {
    //     return view("admin.companies.create");
    // }

    /**
     * Store a newly created company in storage.
     */
    // public function store(StoreCompanyRequest $request)
    // {
    //     $validated = $request->validated();

    //     Company::create($validated);

    //     return redirect(route("admin.companies.index"))->with(
    //         "status",
    //         "Company Created",
    //     );
    // }

    /**
     * Display the specified company.
     */
    // public function show(Company $company)
    // {
    //     return view("admin.companies.show")->with("company", $company);
    // }

    /**
     * Show the form for editing the specified company.
     */
    // public function edit(string $id)
    // {
    //     $company = Company::find($id);

    //     if (!$company) {
    //         return redirect()
    //             ->route("admin.companies.index")
    //             ->with("error", "Company not found.");
    //     }

    //     return view("admin.companies.edit")->with([
    //         "company" => $company,
    //     ]);
    // }

    /**
     * Update the specified company in storage.
     */
    // public function update(UpdateCompanyRequest $request, Company $company)
    // {
    //     $validated = $request->validated();
    //     $company->update($validated);

    //     return redirect(route("admin.companies.index"));
    // }

    /**
     * Confirm company deletion.
     */
    // public function delete(Company $company)
    // {
    //     return view("admin.companies.delete")->with("company", $company);
    // }

    /**
     * Remove the specified company from storage.
     */
    // public function destroy(Request $request, string $id)
    // {
    //     $company = Company::find($id);

    //     // Check if company exists
    //     if (!$company) {
    //         return redirect()
    //             ->route("admin.companies.index")
    //             ->with("error", "Company not found.");
    //     }

    //     // Require confirmation before deleting company
    //     if ($request->input("confirmation_name") !== $company->name) {
    //         return redirect()
    //             ->route("admin.companies.delete-confirm", $company)
    //             ->with("error", "Company name confirmation does not match.");
    //     }

    //     $company->delete();

    //     return redirect(route("admin.companies.index"))->with(
    //         "message",
    //         "deleted",
    //     );
    // }
}
