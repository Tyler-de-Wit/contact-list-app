<?php

declare(strict_types=1);

use App\Models\Company;
use App\Models\User;
use Database\Seeders\CompanyAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(CompanyAccessSeeder::class);

    $this->user = User::factory()->create(['email_verified_at' => now()]);
    $this->user->assignRole('admin');

    $this->company = Company::factory()->create(['name' => 'unique name']);
});

describe('Unauthenticated Delete Action', function (): void {
    it(
        'denies unauthenticated users from delete company confirmation',
        function (): void {
            $response = $this->get(route('admin.companies.delete-confirm', 1));

            $response->assertRedirect(route('login'));
        },
    );

    it(
        'denies unauthenticated users from destroying a company',
        function (): void {
            $response = $this->delete(route('admin.companies.destroy', 1));

            $response->assertRedirect(route('login'));
        },
    );
});

describe('Authenticated Delete Action', function (): void {
    it('shows delete confirmation for existing company', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.companies.delete-confirm', $this->company),
        );

        $response->assertStatus(200);
        $response->assertSee('Confirm Delete');
    });

    it('redirects when deleting missing company', function (): void {
        $response = $this->actingAs($this->user)->get(
            route('admin.companies.delete-confirm', 0),
        );

        $response->assertRedirect(route('admin.companies.index'));
        $response->assertSessionHas('error');
    });

    it('fails destroy when company missing', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.companies.destroy', 0),
            ['confirmation_name' => 'name'],
        );

        $response->assertRedirect(route('admin.companies.index'));
        $response->assertSessionHas('error');
    });

    it('requires confirmation before deleting', function (): void {
        $response = $this->actingAs($this->user)
            ->from(route('admin.companies.delete-confirm', $this->company))
            ->delete(
                route('admin.companies.destroy', $this->company),
                [
                    'confirmation_name' => null,
                ],
            );

        $response->assertRedirect(
            route('admin.companies.delete-confirm', $this->company),
        );
        $response->assertSessionHasErrors('confirmation_name');
    });

    it('deletes company with valid confirmation', function (): void {
        $response = $this->actingAs($this->user)->delete(
            route('admin.companies.destroy', $this->company),
            [
                'confirmation_name' => $this->company->name,
            ],
        );

        $response->assertRedirect(route('admin.companies.index'));
        $this->assertDatabaseMissing('companies', [
            'id' => $this->company->id,
        ]);
    });
});
