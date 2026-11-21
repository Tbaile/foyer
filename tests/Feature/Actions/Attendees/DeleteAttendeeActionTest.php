<?php

use App\Actions\Attendees\DeleteAttendeeAction;
use App\Models\Attendee;

it('deletes the attendee', function () {
    $attendee = Attendee::factory()->create();

    app(DeleteAttendeeAction::class)->handle($attendee);

    $this->assertModelMissing($attendee);
});
