<?php

use App\Enums\Permission;
use App\Models\User;

test('staff can only view attendees, add walk-ins and check them in', function () {
    $staff = User::factory()->create();

    $granted = collect(Permission::cases())
        ->filter(fn (Permission $permission) => $staff->can($permission->value))
        ->values()
        ->all();

    expect($granted)->toBe([Permission::ViewAttendees, Permission::CreateAttendees, Permission::CheckIn]);
});
