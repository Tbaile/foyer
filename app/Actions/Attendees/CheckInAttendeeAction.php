<?php

namespace App\Actions\Attendees;

use App\Exceptions\AlreadyCheckedInException;
use App\Models\Attendee;
use App\Models\User;

class CheckInAttendeeAction
{
    /**
     * Check the attendee in, unless someone already did: two desks can't count the same person twice.
     *
     * @throws AlreadyCheckedInException
     */
    public function handle(Attendee $attendee, User $by): void
    {
        // A single conditional update, so the check and the write can't be split by another desk.
        $updated = Attendee::whereKey($attendee->id)
            ->whereNull('checked_in_at')
            ->update(['checked_in_at' => now(), 'checked_in_by' => $by->id]);

        $attendee->refresh();

        if ($updated === 0) {
            throw new AlreadyCheckedInException(__(':name was already checked in at :time by :user', [
                'name' => "{$attendee->first_name} {$attendee->last_name}",
                'time' => $attendee->checked_in_at?->format('H:i'),
                'user' => $attendee->checkedInBy->name ?? __('a deleted user'),
            ]));
        }
    }
}
