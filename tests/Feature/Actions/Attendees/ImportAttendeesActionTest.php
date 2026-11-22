<?php

use App\Actions\Attendees\ImportAttendeesAction;
use App\Exceptions\InvalidAttendeesFileException;
use App\Models\Attendee;
use App\Models\User;

/**
 * Writes CSV lines to a temporary file, ending them with CRLF as Eventbrite does.
 *
 * @param  list<string>  $lines
 */
function csvFile(array $lines, string $prefix = ''): string
{
    $path = tempnam(sys_get_temp_dir(), 'attendees');
    file_put_contents($path, $prefix.implode("\r\n", $lines)."\r\n");

    return $path;
}

const HEADERS = 'order_number,first_name,last_name,email,eventbrite_attendee_id,job_role,allows_photos,company,is_sponsor,allows_data_sharing';

it('imports the sample Eventbrite export', function () {
    $result = app(ImportAttendeesAction::class)->handle(base_path('tests/Fixtures/eventbrite-attendees.csv'));

    expect($result)->toBe(['created' => 100, 'updated' => 0, 'unchanged' => 0, 'errors' => []]);
    expect(Attendee::where('is_sponsor', true)->count())->toBe(4);
    expect(Attendee::where('eventbrite_attendee_id', '17259329214')->first()->only(['first_name', 'last_name', 'company', 'job_role', 'allows_photos', 'allows_data_sharing']))->toBe([
        'first_name' => 'Vittorio',
        'last_name' => 'Marini',
        'company' => 'Battaglia-Mariani s.r.l.',
        'job_role' => 'Commerciale',
        'allows_photos' => true,
        'allows_data_sharing' => true,
    ]);
});

it('updates on a second import without duplicating anyone or touching check-ins', function () {
    $import = app(ImportAttendeesAction::class);
    $path = csvFile([HEADERS, '1,Mario,Rossi,mario@example.com,101,Tecnico,true,Acme,false,true']);
    $import->handle($path);
    $staff = User::factory()->create();
    Attendee::query()->update(['checked_in_at' => now(), 'checked_in_by' => $staff->id]);

    $result = $import->handle(csvFile([HEADERS, '1,Mario,Rossi,mario.rossi@example.com,101,Tecnico,true,Acme,false,true']));

    expect($result)->toMatchArray(['created' => 0, 'updated' => 1, 'unchanged' => 0]);
    expect(Attendee::count())->toBe(1);
    $attendee = Attendee::first();
    expect($attendee->email)->toBe('mario.rossi@example.com');
    expect($attendee->checked_in_by)->toBe($staff->id);
});

it('reports a row already up to date as unchanged', function () {
    $path = csvFile([HEADERS, '1,Mario,Rossi,mario@example.com,101,Tecnico,true,Acme,false,true']);
    app(ImportAttendeesAction::class)->handle($path);

    expect(app(ImportAttendeesAction::class)->handle($path))->toMatchArray(['created' => 0, 'updated' => 0, 'unchanged' => 1]);
});

it('reads a file saved with a byte order mark', function () {
    $result = app(ImportAttendeesAction::class)->handle(csvFile([HEADERS, '1,Mario,Rossi,mario@example.com,101,,true,,false,false'], "\u{FEFF}"));

    expect($result['created'])->toBe(1);
});

it('imports the valid rows and reports the others by their row', function () {
    $result = app(ImportAttendeesAction::class)->handle(csvFile([
        HEADERS,
        '1,Mario,Rossi,mario@example.com,101,,true,,false,false',
        '2,Luca,Bianchi,not-an-email,102,,true,,false,false',
        '3,Anna,,anna@example.com,103,,true,,false,false',
        '4,Sara,Verdi,sara@example.com,104,,yes,,false,false',
    ]));

    expect($result['created'])->toBe(1);
    expect($result['errors'])->toBe([
        ['row' => 3, 'message' => 'The email address is not valid'],
        ['row' => 4, 'message' => 'The last_name column is empty'],
        ['row' => 5, 'message' => 'The allows_photos column must be true or false'],
    ]);
});

it('refuses a file without the columns it needs', function () {
    app(ImportAttendeesAction::class)->handle(csvFile(['first_name,last_name', 'Mario,Rossi']));
})->throws(InvalidAttendeesFileException::class, 'Columns missing from the file: order_number, email, eventbrite_attendee_id');

it('reports a row with missing values instead of failing', function () {
    $result = app(ImportAttendeesAction::class)->handle(csvFile([HEADERS, '1,Mario,Rossi']));

    expect($result['errors'])->toBe([['row' => 2, 'message' => 'The eventbrite_attendee_id column is empty']]);
});

it('refuses a file with two columns of the same name', function () {
    app(ImportAttendeesAction::class)->handle(csvFile([HEADERS.',email', '1,Mario,Rossi,mario@example.com,101,,true,,false,false,mario@example.com']));
})->throws(InvalidAttendeesFileException::class, 'The file has two columns with the same name');
