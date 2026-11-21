<?php

use App\Actions\Attendees\CreateAttendeeAction;
use App\Actions\Attendees\DeleteAttendeeAction;
use App\Actions\Attendees\UpdateAttendeeAction;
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
        ->get(route('attendees.index', ['type' => ['sponsor'], 'status' => ['checked_in']]))
        ->assertInertia(fn (Assert $page) => $page
            ->has('attendees.data', 1)
            ->where('attendees.data.0.last_name', 'Checked-in sponsor'));
});

it('shows everyone when a filter has both of its values', function () {
    Attendee::factory()->sponsor()->create();
    Attendee::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('attendees.index', ['type' => ['guest', 'sponsor']]))
        ->assertInertia(fn (Assert $page) => $page->has('attendees.data', 2));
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

it('lets staff add and edit attendees but not delete them', function (string $method, string $routeName, int $status) {
    $attendee = Attendee::factory()->create();
    $this->mock(CreateAttendeeAction::class)->shouldReceive('handle')->andReturn($attendee);
    $this->mock(UpdateAttendeeAction::class)->shouldReceive('handle');

    $this->actingAs(User::factory()->create())
        ->from(route('attendees.index'))
        ->call($method, route($routeName, $attendee), validAttendee())
        ->assertStatus($status);
})->with([
    'add' => ['POST', 'attendees.store', 302],
    'edit' => ['PUT', 'attendees.update', 302],
    'delete' => ['DELETE', 'attendees.destroy', 403],
]);

it('adds a walk-in and returns to the list as it was', function () {
    $this->mock(CreateAttendeeAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with('Mario', 'Rossi', 'mario@example.com', null, null, false, true, true)
        ->andReturn(Attendee::factory()->make(['first_name' => 'Mario', 'last_name' => 'Rossi']));

    $this->actingAs(User::factory()->create())
        ->from(route('attendees.index', ['search' => 'rossi']))
        ->post(route('attendees.store'), validAttendee(['company' => null, 'job_role' => null]))
        ->assertRedirect(route('attendees.index', ['search' => 'rossi']))
        ->assertInertiaFlash('toast', ['kind' => 'success', 'title' => 'Attendee added', 'description' => 'Attendee Mario Rossi has been added']);
});

it('requires an email address', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('attendees.store'), validAttendee(['email' => '']))
        ->assertSessionHasErrors(['email' => 'Enter an email address']);
});

it('updates an attendee', function () {
    $attendee = Attendee::factory()->create();
    $this->mock(UpdateAttendeeAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (Attendee $updated): bool => $updated->is($attendee)), 'Mario', 'Rossi', 'mario@example.com', 'Acme', 'Tecnico', true, false, true);

    $this->actingAs(User::factory()->create())
        ->from(route('attendees.index'))
        ->put(route('attendees.update', $attendee), validAttendee(['is_sponsor' => true, 'allows_photos' => false]))
        ->assertRedirect(route('attendees.index'))
        ->assertSessionHasNoErrors()
        ->assertInertiaFlash('toast.title', 'Attendee updated');
});

it('deletes an attendee', function () {
    $attendee = Attendee::factory()->create(['first_name' => 'Mario', 'last_name' => 'Rossi']);
    $this->mock(DeleteAttendeeAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (Attendee $deleted): bool => $deleted->is($attendee)));

    $this->actingAs(User::factory()->admin()->create())
        ->from(route('attendees.index'))
        ->delete(route('attendees.destroy', $attendee))
        ->assertRedirect(route('attendees.index'))
        ->assertInertiaFlash('toast', ['kind' => 'success', 'title' => 'Attendee deleted', 'description' => 'Attendee Mario Rossi has been deleted']);
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validAttendee(array $overrides = []): array
{
    return [
        'first_name' => 'Mario',
        'last_name' => 'Rossi',
        'email' => 'mario@example.com',
        'company' => 'Acme',
        'job_role' => 'Tecnico',
        'is_sponsor' => false,
        'allows_photos' => true,
        'allows_data_sharing' => true,
        ...$overrides,
    ];
}
