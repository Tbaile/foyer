<?php

use App\Actions\Attendees\CheckInWalkInAction;
use App\Models\User;

it('adds the walk-in and checks them in as the staff member', function () {
    $staff = User::factory()->create();

    $attendee = app(CheckInWalkInAction::class)->handle($staff, 'Mario', 'Rossi', 'mario@example.com', null, null, false, true, false);

    $attendee->refresh();
    expect($attendee->only(['first_name', 'last_name', 'eventbrite_attendee_id', 'allows_photos']))->toBe([
        'first_name' => 'Mario',
        'last_name' => 'Rossi',
        'eventbrite_attendee_id' => null,
        'allows_photos' => true,
    ]);
    expect($attendee->checked_in_at)->not->toBeNull();
    expect($attendee->checked_in_by)->toBe($staff->id);
});
