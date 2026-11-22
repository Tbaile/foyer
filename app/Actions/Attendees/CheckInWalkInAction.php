<?php

namespace App\Actions\Attendees;

use App\Models\Attendee;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckInWalkInAction
{
    public function __construct(
        private CreateAttendeeAction $createAttendee,
        private CheckInAttendeeAction $checkInAttendee,
    ) {}

    /**
     * Add someone who isn't in the Eventbrite export and check them in, both or neither.
     */
    public function handle(User $by, string $firstName, string $lastName, string $email, ?string $company, ?string $jobRole, bool $isSponsor, bool $allowsPhotos, bool $allowsDataSharing): Attendee
    {
        return DB::transaction(function () use ($by, $firstName, $lastName, $email, $company, $jobRole, $isSponsor, $allowsPhotos, $allowsDataSharing): Attendee {
            $attendee = $this->createAttendee->handle($firstName, $lastName, $email, $company, $jobRole, $isSponsor, $allowsPhotos, $allowsDataSharing);
            $this->checkInAttendee->handle($attendee, $by);

            return $attendee;
        });
    }
}
