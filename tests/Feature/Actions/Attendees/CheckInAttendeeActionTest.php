<?php

use App\Actions\Attendees\CheckInAttendeeAction;
use App\Exceptions\AlreadyCheckedInException;
use App\Models\Attendee;
use App\Models\User;
use Illuminate\Support\Carbon;

it('checks the attendee in as the staff member', function () {
    Carbon::setTestNow('2026-10-09 09:42:00');
    $attendee = Attendee::factory()->create();
    $staff = User::factory()->create();

    app(CheckInAttendeeAction::class)->handle($attendee, $staff);

    expect($attendee->checked_in_at?->toDateTimeString())->toBe('2026-10-09 09:42:00');
    expect($attendee->checked_in_by)->toBe($staff->id);
});

it('refuses a second check-in and keeps the first one', function () {
    $first = User::factory()->create(['name' => 'Marco']);
    $attendee = Attendee::factory()->checkedIn($first)->create([
        'first_name' => 'Mario',
        'last_name' => 'Rossi',
        'checked_in_at' => '2026-10-09 09:42:00',
    ]);

    expect(fn () => app(CheckInAttendeeAction::class)->handle($attendee, User::factory()->create()))
        ->toThrow(AlreadyCheckedInException::class, 'Mario Rossi was already checked in at 09:42 by Marco');

    expect($attendee->fresh()->checked_in_by)->toBe($first->id);
});
