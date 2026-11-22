<?php

use App\Models\Attendee;
use App\Models\User;

test('an admin imports the sample Eventbrite export from the attendees page', function () {
    $this->actingAs(User::factory()->admin()->create());

    visit('/attendees')
        ->press('Import attendees')
        ->attach('input[type=file]', base_path('tests/Fixtures/eventbrite-attendees.csv'))
        ->click('button[form=import-form]')
        ->waitForText('Import completed')
        ->assertSee('Added: 100. Updated: 0. Unchanged: 0.')
        ->assertDontSee('not imported')
        ->assertNoSmoke();

    expect(Attendee::count())->toBe(100);
});
