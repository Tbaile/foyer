<?php

use App\Actions\Attendees\ImportAttendeesAction;
use App\Exceptions\InvalidAttendeesFileException;
use App\Models\User;
use Illuminate\Http\UploadedFile;

function csvUpload(): UploadedFile
{
    return UploadedFile::fake()->createWithContent('attendees.csv', "first_name\r\nMario\r\n");
}

it('forbids staff from importing attendees', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('attendees.import'), ['file' => csvUpload()])
        ->assertForbidden();
});

it('imports the file and shows what changed', function () {
    $result = ['created' => 2, 'updated' => 1, 'unchanged' => 0, 'errors' => [['row' => 4, 'message' => 'The email address is not valid']]];
    $this->mock(ImportAttendeesAction::class)->shouldReceive('handle')->once()->andReturn($result);

    $this->actingAs(User::factory()->admin()->create())
        ->from(route('attendees.index'))
        ->post(route('attendees.import'), ['file' => csvUpload()])
        ->assertRedirect(route('attendees.index'))
        ->assertInertiaFlash('importResult', $result);
});

it('accepts only CSV files', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('attendees.import'), ['file' => UploadedFile::fake()->create('attendees.xlsx', 10)])
        ->assertSessionHasErrors(['file' => 'Choose a CSV file']);
});

it('shows why a file cannot be imported', function () {
    $this->mock(ImportAttendeesAction::class)
        ->shouldReceive('handle')
        ->andThrow(new InvalidAttendeesFileException('Columns missing from the file: email'));

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('attendees.import'), ['file' => csvUpload()])
        ->assertSessionHasErrors(['file' => 'Columns missing from the file: email']);
});
