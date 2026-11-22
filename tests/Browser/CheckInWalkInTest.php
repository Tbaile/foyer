<?php

use App\Models\Attendee;
use App\Models\User;

test('staff add a walk-in from the desk, who is checked in at once', function () {
    $staff = User::factory()->create();
    $this->actingAs($staff);

    $page = visit('/check-in')
        ->type('input[type=search]', 'rossi mario')
        ->waitForText('No attendees found')
        ->press('Add walk-in')
        ->fill('input[type=email]', 'mario@example.com')
        ->click('button[form=walk-in-form]')
        ->waitForText('Mario Rossi checked in')
        ->wait(1)
        ->assertNoSmoke();

    // The desk is ready for the next person: typing goes straight into the search.
    expect($page->script('document.activeElement?.tagName + ":" + document.activeElement?.getAttribute("type")'))->toBe('INPUT:search');

    // The names come from the search: the surname first, as the desk asks for it.
    $attendee = Attendee::sole();
    expect($attendee->only(['first_name', 'last_name', 'eventbrite_attendee_id', 'checked_in_by']))->toBe([
        'first_name' => 'Mario',
        'last_name' => 'Rossi',
        'eventbrite_attendee_id' => null,
        'checked_in_by' => $staff->id,
    ]);
});
