<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListAttendeesRequest;
use App\Models\Attendee;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class AttendeeController extends Controller
{
    /**
     * List the attendees a page at a time, searched and filtered by type and check-in.
     */
    public function index(ListAttendeesRequest $request): Response
    {
        return Inertia::render('attendees/Index', [
            'attendees' => Attendee::search($request->validated('search'))
                ->when($request->validated('type'), fn (Builder $query, string $type) => $query->where('is_sponsor', $type === 'sponsor'))
                ->when($request->validated('status'), fn (Builder $query, string $status) => $status === 'checked_in'
                    ? $query->whereNotNull('checked_in_at')
                    : $query->whereNull('checked_in_at'))
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->paginate($request->integer('per_page', 25), ['id', 'first_name', 'last_name', 'email', 'company', 'is_sponsor', 'checked_in_at'])
                ->withQueryString(),
            'filters' => $request->safe()->only(['search', 'type', 'status']),
        ]);
    }
}
