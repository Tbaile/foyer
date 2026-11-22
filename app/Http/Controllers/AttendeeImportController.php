<?php

namespace App\Http\Controllers;

use App\Actions\Attendees\ImportAttendeesAction;
use App\Exceptions\InvalidAttendeesFileException;
use App\Http\Requests\ImportAttendeesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class AttendeeImportController extends Controller
{
    /**
     * Import the revised Eventbrite export and show what changed, with the rows that couldn't be imported.
     */
    public function store(ImportAttendeesRequest $request, ImportAttendeesAction $importAttendees): RedirectResponse
    {
        try {
            $result = $importAttendees->handle($request->file('file')->getRealPath());
        } catch (InvalidAttendeesFileException $exception) {
            throw ValidationException::withMessages(['file' => $exception->getMessage()]);
        }

        Inertia::flash('importResult', $result);

        return back();
    }
}
