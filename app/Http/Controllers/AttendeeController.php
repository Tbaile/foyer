<?php

namespace App\Http\Controllers;

use App\Actions\Attendees\CreateAttendeeAction;
use App\Actions\Attendees\DeleteAttendeeAction;
use App\Actions\Attendees\UpdateAttendeeAction;
use App\Http\Requests\AttendeeRequest;
use App\Http\Requests\ListAttendeesRequest;
use App\Models\Attendee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AttendeeController extends Controller
{
    /**
     * List the attendees a page at a time, searched and filtered by type and check-in.
     * Each filter holds the values to show: none or both of them show everyone.
     */
    public function index(ListAttendeesRequest $request): Response
    {
        /** @var list<string> $types */
        $types = array_unique($request->validated('type', []));
        /** @var list<string> $statuses */
        $statuses = array_unique($request->validated('status', []));

        return Inertia::render('attendees/Index', [
            'attendees' => Attendee::search($request->validated('search'))
                ->when(count($types) === 1, fn (Builder $query) => $query->where('is_sponsor', $types[0] === 'sponsor'))
                ->when(count($statuses) === 1, fn (Builder $query) => $statuses[0] === 'checked_in'
                    ? $query->whereNotNull('checked_in_at')
                    : $query->whereNull('checked_in_at'))
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->paginate($request->integer('per_page', 25), ['id', 'first_name', 'last_name', 'email', 'company', 'job_role', 'is_sponsor', 'allows_photos', 'allows_data_sharing', 'checked_in_at'])
                ->withQueryString(),
            'filters' => $request->safe()->only(['search', 'type', 'status']),
        ]);
    }

    /**
     * Add an attendee who isn't in the Eventbrite export, such as a walk-in.
     */
    public function store(AttendeeRequest $request, CreateAttendeeAction $createAttendee): RedirectResponse
    {
        $attendee = $createAttendee->handle(...$this->details($request));

        Inertia::flash('toast', [
            'kind' => 'success',
            'title' => __('Attendee added'),
            'description' => __('Attendee :name has been added', ['name' => "{$attendee->first_name} {$attendee->last_name}"]),
        ]);

        return back();
    }

    /**
     * Update an attendee's details.
     */
    public function update(AttendeeRequest $request, Attendee $attendee, UpdateAttendeeAction $updateAttendee): RedirectResponse
    {
        $updateAttendee->handle($attendee, ...$this->details($request));

        Inertia::flash('toast', [
            'kind' => 'success',
            'title' => __('Attendee updated'),
            'description' => __('Attendee :name has been updated', ['name' => "{$attendee->first_name} {$attendee->last_name}"]),
        ]);

        return back();
    }

    /**
     * Delete an attendee.
     */
    public function destroy(Attendee $attendee, DeleteAttendeeAction $deleteAttendee): RedirectResponse
    {
        $deleteAttendee->handle($attendee);

        Inertia::flash('toast', [
            'kind' => 'success',
            'title' => __('Attendee deleted'),
            'description' => __('Attendee :name has been deleted', ['name' => "{$attendee->first_name} {$attendee->last_name}"]),
        ]);

        return back();
    }

    /**
     * The validated form, as the named arguments shared by the create and update actions.
     *
     * @return array{firstName: string, lastName: string, email: string, company: ?string, jobRole: ?string, isSponsor: bool, allowsPhotos: bool, allowsDataSharing: bool}
     */
    private function details(AttendeeRequest $request): array
    {
        return [
            'firstName' => $request->validated('first_name'),
            'lastName' => $request->validated('last_name'),
            'email' => $request->validated('email'),
            'company' => $request->validated('company'),
            'jobRole' => $request->validated('job_role'),
            'isSponsor' => $request->boolean('is_sponsor'),
            'allowsPhotos' => $request->boolean('allows_photos'),
            'allowsDataSharing' => $request->boolean('allows_data_sharing'),
        ];
    }
}
