<?php

use App\Actions\Attendees\UpdateAttendeeAction;
use App\Models\Attendee;

it('updates the details and keeps the Eventbrite ids and the check-in', function () {
    $attendee = Attendee::factory()->checkedIn()->create();
    $kept = $attendee->only(['eventbrite_attendee_id', 'order_number', 'checked_in_at', 'checked_in_by']);

    app(UpdateAttendeeAction::class)->handle($attendee, 'Mario', 'Rossi', 'mario@example.com', null, null, isSponsor: true, allowsPhotos: false, allowsDataSharing: false);

    $attendee->refresh();
    expect($attendee->first_name)->toBe('Mario');
    expect($attendee->company)->toBeNull();
    expect($attendee->is_sponsor)->toBeTrue();
    expect($attendee->allows_photos)->toBeFalse();
    expect($attendee->allows_data_sharing)->toBeFalse();
    expect($attendee->only(array_keys($kept)))->toEqual($kept);
});
