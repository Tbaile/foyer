<?php

use App\Enums\Permission;
use App\Models\User;

test('staff can view, add and edit attendees and check them in', function () {
    $staff = User::factory()->create();

    $granted = collect(Permission::cases())
        ->filter(fn (Permission $permission) => $staff->can($permission->value))
        ->values()
        ->all();

    expect($granted)->toBe([Permission::ViewAttendees, Permission::EditAttendees, Permission::CheckIn]);
});
