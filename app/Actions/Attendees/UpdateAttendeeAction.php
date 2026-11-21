<?php

namespace App\Actions\Attendees;

use App\Models\Attendee;

class UpdateAttendeeAction
{
    /**
     * Update an attendee's details; the Eventbrite ids and the check-in stay as they are.
     */
    public function handle(Attendee $attendee, string $firstName, string $lastName, string $email, ?string $company, ?string $jobRole, bool $isSponsor, bool $allowsPhotos, bool $allowsDataSharing): void
    {
        $attendee->update([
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
