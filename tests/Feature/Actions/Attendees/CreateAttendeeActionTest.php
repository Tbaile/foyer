<?php

use App\Actions\Attendees\CreateAttendeeAction;

it('adds an attendee who is not in the Eventbrite export and not checked in', function () {
    $attendee = app(CreateAttendeeAction::class)->handle('Mario', 'Rossi', 'mario@example.com', 'Acme', 'Tecnico', isSponsor: true, allowsPhotos: false, allowsDataSharing: true);

    $attendee->refresh();
    expect($attendee->only(['first_name', 'last_name', 'email', 'company', 'job_role', 'is_sponsor', 'allows_photos', 'allows_data_sharing']))->toBe([
        'first_name' => 'Mario',
        'last_name' => 'Rossi',
        'email' => 'mario@example.com',
        'company' => 'Acme',
        'job_role' => 'Tecnico',
        'is_sponsor' => true,
        'allows_photos' => false,
        'allows_data_sharing' => true,
    ]);
    expect($attendee->eventbrite_attendee_id)->toBeNull();
    expect($attendee->checked_in_at)->toBeNull();
});
