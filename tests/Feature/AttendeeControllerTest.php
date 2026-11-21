<?php

use App\Models\Attendee;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('finds attendees by every word of the search, across name, email and company', function () {
    Attendee::factory()->create(['first_name' => 'Mario', 'last_name' => 'Rossi', 'company' => 'Acme']);
    Attendee::factory()->create(['first_name' => 'Mario', 'last_name' => 'Bianchi', 'company' => 'Acme']);
    Attendee::factory()->create(['first_name' => 'Luca', 'last_name' => 'Rossi', 'company' => 'Globex']);

    $this->actingAs(User::factory()->create())
        ->get(route('attendees.index', ['search' => 'mario ACME rossi']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('attendees/Index')
            ->has('attendees.data', 1)
            ->where('attendees.data.0.last_name', 'Rossi')
            ->where('filters.search', 'mario ACME rossi'));
});

it('filters attendees by type and check-in', function () {
    Attendee::factory()->sponsor()->checkedIn()->create(['last_name' => 'Checked-in sponsor']);
    Attendee::factory()->sponsor()->create();
    Attendee::factory()->checkedIn()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('attendees.index', ['type' => 'sponsor', 'status' => 'checked_in']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('attendees.data', 1)
            ->where('attendees.data.0.last_name', 'Checked-in sponsor'));
});

it('pages the attendees', function () {
    Attendee::factory(11)->create();

    $this->actingAs(User::factory()->create())
        ->get(route('attendees.index', ['per_page' => 10, 'page' => 2]))
        ->assertInertia(fn (Assert $page) => $page
            ->has('attendees.data', 1)
            ->where('attendees.total', 11));
});

it('rejects a page size outside the offered ones', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('attendees.index', ['per_page' => 100000]))
        ->assertSessionHasErrors('per_page');
});
