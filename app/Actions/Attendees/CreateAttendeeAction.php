<?php

namespace App\Actions\Attendees;

use App\Models\Attendee;

class CreateAttendeeAction
{
    /**
     * Add an attendee who isn't in the Eventbrite export, such as a walk-in at the door.
     */
    public function handle(string $firstName, string $lastName, string $email, ?string $company, ?string $jobRole, bool $isSponsor, bool $allowsPhotos, bool $allowsDataSharing): Attendee
    {
        return Attendee::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'company' => $company,
            'job_role' => $jobRole,
            'is_sponsor' => $isSponsor,
            'allows_photos' => $allowsPhotos,
            'allows_data_sharing' => $allowsDataSharing,
        ]);
    }
}
