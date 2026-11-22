<?php

namespace App\Http\Controllers;

use App\Actions\Attendees\CheckInAttendeeAction;
use App\Actions\Attendees\CheckInWalkInAction;
use App\Actions\Attendees\UndoCheckInAction;
use App\Exceptions\AlreadyCheckedInException;
use App\Http\Requests\AttendeeRequest;
use App\Http\Requests\SearchAttendeesRequest;
use App\Models\Attendee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The check-in desk: a full-screen page where staff find an arriving attendee and check them in.
 */
class CheckInController extends Controller
{
    /**
     * The attendees matching the typed name or company, searched on the server so every desk sees the latest check-ins.
     * Not the email: the desk shows only name and company, so a match must be visible.
     */
    public function index(SearchAttendeesRequest $request): Response
    {
        $search = trim((string) $request->validated('search'));

        return Inertia::render('kiosk/CheckIn', [
            'search' => $search,
            // Two letters at least, or the first keystroke would list half the event.
            'results' => mb_strlen($search) < 2 ? [] : Attendee::search($search, ['first_name', 'last_name', 'company'])
                ->with('checkedInBy:id,name')
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->limit(8)
                ->get(['id', 'first_name', 'last_name', 'company', 'checked_in_at', 'checked_in_by'])
                ->map(fn (Attendee $attendee): array => [
                    ...$attendee->only(['id', 'first_name', 'last_name', 'company', 'checked_in_at']),
                    'checked_in_by' => $attendee->checkedInBy?->name,
                ]),
            'checkedInCount' => Attendee::whereNotNull('checked_in_at')->count(),
            'attendeeCount' => Attendee::count(),
        ]);
    }

    /**
     * Check an attendee in, as the signed in staff member.
     */
    public function store(Request $request, Attendee $attendee, CheckInAttendeeAction $checkIn): RedirectResponse
    {
        try {
            $checkIn->handle($attendee, $request->user());
        } catch (AlreadyCheckedInException $exception) {
            throw ValidationException::withMessages(['check_in' => $exception->getMessage()]);
        }

        // The desk is ready for the next person: the search starts empty.
        return to_route('check-in.index');
    }

    /**
     * Add a walk-in and check them in, then offer the undo as after any check-in.
     */
    public function storeWalkIn(AttendeeRequest $request, CheckInWalkInAction $checkInWalkIn): RedirectResponse
    {
        $attendee = $checkInWalkIn->handle(
            $request->user(),
            $request->validated('first_name'),
            $request->validated('last_name'),
            $request->validated('email'),
            $request->validated('company'),
            $request->validated('job_role'),
            $request->boolean('is_sponsor'),
            $request->boolean('allows_photos'),
            $request->boolean('allows_data_sharing'),
        );

        Inertia::flash('checkedIn', $attendee->only(['id', 'first_name', 'last_name']));

        return to_route('check-in.index');
    }

    /**
     * Take back a check-in made by mistake.
     */
    public function destroy(Attendee $attendee, UndoCheckInAction $undoCheckIn): RedirectResponse
    {
        $undoCheckIn->handle($attendee);

        return back();
    }
}
