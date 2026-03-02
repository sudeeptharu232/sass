<?php

use App\Models\User;
use App\Models\Company;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('prevents users from seeing other company projects', function () {

    $companyA = Company::create(['name' => 'A']);
    $companyB = Company::create(['name' => 'B']);

    $userA = User::factory()->create([
        'company_id' => $companyA->id
    ]);

    Project::withoutGlobalScopes()->create([
        'name' => 'A Project',
        'company_id' => $companyA->id
    ]);

    Project::withoutGlobalScopes()->create([
        'name' => 'B Project',
        'company_id' => $companyB->id
    ]);

    $this->actingAs($userA);

    $response = $this->get('/projects');

    $response->assertSee('A Project');
    $response->assertDontSee('B Project');
});
test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
