<?php

use App\Actions\Attendees\UndoCheckInAction;
use App\Models\Attendee;

it('takes back the check-in', function () {
    $attendee = Attendee::factory()->checkedIn()->create();

    app(UndoCheckInAction::class)->handle($attendee);

    $attendee->refresh();
    expect($attendee->checked_in_at)->toBeNull();
    expect($attendee->checked_in_by)->toBeNull();
});
