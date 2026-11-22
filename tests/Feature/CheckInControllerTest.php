<?php

use App\Actions\Attendees\CheckInAttendeeAction;
use App\Actions\Attendees\CheckInWalkInAction;
use App\Actions\Attendees\UndoCheckInAction;
use App\Exceptions\AlreadyCheckedInException;
use App\Models\Attendee;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('lists the attendees matching the name with who checked them in', function () {
    $marco = User::factory()->create(['name' => 'Marco']);
    Attendee::factory()->checkedIn($marco)->create(['first_name' => 'Mario', 'last_name' => 'Rossi', 'company' => 'Acme']);
    Attendee::factory()->create(['last_name' => 'Bianchi']);

    $this->actingAs(User::factory()->create())
        ->get(route('check-in.index', ['search' => 'ross']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('kiosk/CheckIn')
            ->has('results', 1)
            ->where('results.0.company', 'Acme')
            ->where('results.0.checked_in_by', 'Marco')
            ->missing('results.0.email')
            ->where('checkedInCount', 1)
            ->where('attendeeCount', 2));
});

it('does not match the email, which the desk does not show', function () {
    Attendee::factory()->create(['last_name' => 'Jerde', 'email' => 'cbailey@example.com']);

    $this->actingAs(User::factory()->create())
        ->get(route('check-in.index', ['search' => 'bailey']))
        ->assertInertia(fn (Assert $page) => $page->has('results', 0));
});

it('searches only from two letters', function () {
    Attendee::factory()->create(['last_name' => 'Rossi']);

    $this->actingAs(User::factory()->create())
        ->get(route('check-in.index', ['search' => 'r']))
        ->assertInertia(fn (Assert $page) => $page->has('results', 0));
});

it('checks the attendee in as the signed in staff member and empties the search', function () {
    $staff = User::factory()->create();
    $attendee = Attendee::factory()->create();
    $this->mock(CheckInAttendeeAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(
            Mockery::on(fn (Attendee $checkedIn): bool => $checkedIn->is($attendee)),
            Mockery::on(fn (User $by): bool => $by->is($staff)),
        );

    $this->actingAs($staff)
        ->from(route('check-in.index', ['search' => 'ross']))
        ->post(route('check-in.store', $attendee))
        ->assertRedirect(route('check-in.index'))
        ->assertSessionHasNoErrors();
});

it('tells the desk when someone else checked the attendee in first', function () {
    $this->mock(CheckInAttendeeAction::class)
        ->shouldReceive('handle')
        ->andThrow(new AlreadyCheckedInException('Mario Rossi was already checked in at 09:42 by Marco'));

    $this->actingAs(User::factory()->create())
        ->post(route('check-in.store', Attendee::factory()->create()))
        ->assertSessionHasErrors(['check_in' => 'Mario Rossi was already checked in at 09:42 by Marco']);
});

it('takes back a check-in', function () {
    $attendee = Attendee::factory()->checkedIn()->create();
    $this->mock(UndoCheckInAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (Attendee $undone): bool => $undone->is($attendee)));

    $this->actingAs(User::factory()->create())
        ->from(route('check-in.index'))
        ->delete(route('check-in.destroy', $attendee))
        ->assertRedirect(route('check-in.index'));
});

it('adds a walk-in from the desk and offers to undo the check-in', function () {
    $staff = User::factory()->create();
    $this->mock(CheckInWalkInAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (User $by): bool => $by->is($staff)), 'Mario', 'Rossi', 'mario@example.com', null, null, false, true, false)
        ->andReturn(Attendee::factory()->make(['id' => 7, 'first_name' => 'Mario', 'last_name' => 'Rossi']));

    $this->actingAs($staff)
        ->post(route('check-in.walk-ins.store'), [
            'first_name' => 'Mario',
            'last_name' => 'Rossi',
            'email' => 'mario@example.com',
            'is_sponsor' => false,
            'allows_photos' => true,
            'allows_data_sharing' => false,
        ])
        ->assertRedirect(route('check-in.index'))
        ->assertInertiaFlash('checkedIn', ['id' => 7, 'first_name' => 'Mario', 'last_name' => 'Rossi']);
});

it('requires the walk-in details', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('check-in.walk-ins.store'), ['first_name' => 'Mario'])
        ->assertSessionHasErrors(['last_name', 'email']);
});
