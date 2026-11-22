<?php

namespace App\Actions\Attendees;

use App\Exceptions\InvalidAttendeesFileException;
use App\Models\Attendee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;
use League\Csv\SyntaxError;

class ImportAttendeesAction
{
    /**
     * The columns of the revised Eventbrite export, in any order; other columns are ignored.
     */
    public const array COLUMNS = ['order_number', 'first_name', 'last_name', 'email', 'eventbrite_attendee_id', 'job_role', 'allows_photos', 'company', 'is_sponsor', 'allows_data_sharing'];

    /**
     * Add the attendees of the export and update the ones already imported, matched by their Eventbrite id.
     * Check-ins are never touched, and attendees missing from the file stay as they are.
     * Valid rows are imported even when others aren't; those are reported by their row number in the file.
     *
     * @return array{created: int, updated: int, unchanged: int, errors: list<array{row: int, message: string}>}
     *
     * @throws InvalidAttendeesFileException
     */
    public function handle(string $path): array
    {
        // league/csv skips the byte order mark spreadsheets often add, and empty lines.
        $csv = Reader::from($path);
        $csv->setEscape('');
        $csv->setHeaderOffset(0);
        $headers = $this->headers($csv);
        $result = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'errors' => []];

        DB::transaction(function () use ($csv, $headers, &$result) {
            foreach ($csv->getRecords($headers) as $offset => $record) {
                // Lines count from 1 and the headers take the first, as in a spreadsheet.
                $row = $offset + 1;
                $fields = array_map(
                    fn (?string $value): string => trim((string) $value),
                    array_intersect_key($record, array_flip(self::COLUMNS)),
                );
                $validator = Validator::make($fields, [
                    'eventbrite_attendee_id' => ['required', 'string', 'max:255'],
                    'first_name' => ['required', 'string', 'max:255'],
                    'last_name' => ['required', 'string', 'max:255'],
                    'email' => ['required', 'email', 'max:255'],
                    'is_sponsor' => ['required', 'in:true,false'],
                    'allows_photos' => ['required', 'in:true,false'],
                    'allows_data_sharing' => ['required', 'in:true,false'],
                ], [
                    'required' => __('The :attribute column is empty'),
                    'email' => __('The email address is not valid'),
                    'in' => __('The :attribute column must be true or false'),
                    'max' => __('The :attribute column is too long'),
                ], array_combine(self::COLUMNS, self::COLUMNS)); // Errors name the columns as written in the file.

                if ($validator->fails()) {
                    $result['errors'][] = ['row' => $row, 'message' => $validator->errors()->first()];

                    continue;
                }

                $attendee = Attendee::updateOrCreate(['eventbrite_attendee_id' => $fields['eventbrite_attendee_id']], [
                    'order_number' => $fields['order_number'] ?: null,
                    'first_name' => $fields['first_name'],
                    'last_name' => $fields['last_name'],
                    'email' => $fields['email'],
                    'company' => $fields['company'] ?: null,
                    'job_role' => $fields['job_role'] ?: null,
                    'is_sponsor' => $fields['is_sponsor'] === 'true',
                    'allows_photos' => $fields['allows_photos'] === 'true',
                    'allows_data_sharing' => $fields['allows_data_sharing'] === 'true',
                ]);

                $outcome = match (true) {
                    $attendee->wasRecentlyCreated => 'created',
                    $attendee->wasChanged() => 'updated',
                    default => 'unchanged',
                };
                $result[$outcome]++;
            }
        });

        return $result;
    }

    /**
     * The column names of the first line, checked against the ones the import needs.
     *
     * @param  Reader<array<string, string|null>>  $csv
     * @return list<string>
     *
     * @throws InvalidAttendeesFileException
     */
    private function headers(Reader $csv): array
    {
        try {
            $headers = array_values(array_map(trim(...), $csv->getHeader()));
        } catch (SyntaxError) {
            throw new InvalidAttendeesFileException(__('The file is empty'));
        }

        $missing = array_diff(self::COLUMNS, $headers);

        if ($missing !== []) {
            throw new InvalidAttendeesFileException(__('Columns missing from the file: :columns', ['columns' => implode(', ', $missing)]));
        }

        if (count($headers) !== count(array_unique($headers))) {
            throw new InvalidAttendeesFileException(__('The file has two columns with the same name'));
        }

        return $headers;
    }
}
