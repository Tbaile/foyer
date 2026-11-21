<?php

namespace App\Models;

use Database\Factories\AttendeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Someone registered for the event, imported from the Eventbrite export or added at the door.
 *
 * @property int $id
 * @property string|null $eventbrite_attendee_id
 * @property string|null $order_number
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string|null $company
 * @property string|null $job_role
 * @property bool $is_sponsor
 * @property bool $allows_photos
 * @property bool $allows_data_sharing
 * @property Carbon|null $checked_in_at
 * @property int|null $checked_in_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['eventbrite_attendee_id', 'order_number', 'first_name', 'last_name', 'email', 'company', 'job_role', 'is_sponsor', 'allows_photos', 'allows_data_sharing'])]
class Attendee extends Model
{
    /** @use HasFactory<AttendeeFactory> */
    use HasFactory;

    /**
     * Freshly created models don't reload DB defaults, so the flags would be null until refreshed.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_sponsor' => false,
        'allows_photos' => false,
        'allows_data_sharing' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_sponsor' => 'boolean',
            'allows_photos' => 'boolean',
            'allows_data_sharing' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    /**
     * Attendees whose name, email or company contain every word of the term, so "mario rossi" finds Mario Rossi.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        foreach (array_filter(explode(' ', Str::squish($term ?? ''))) as $word) {
            $query->whereAny(['first_name', 'last_name', 'email', 'company'], 'ilike', "%{$word}%");
        }
    }
}
