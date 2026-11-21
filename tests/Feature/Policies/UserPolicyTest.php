<?php

use App\Enums\Role;
use App\Models\User;

test('who can manage users of each role', function (Role $actorRole, Role $targetRole, bool $canManage) {
    $actor = User::factory()->create(['role' => $actorRole]);
    $target = User::factory()->create(['role' => $targetRole]);

    expect($actor->can('update', $target))->toBe($canManage)
        ->and($actor->can('delete', $target))->toBe($canManage);
})->with([
    'super-admin on super-admin' => [Role::SuperAdmin, Role::SuperAdmin, false],
    'super-admin on admin' => [Role::SuperAdmin, Role::Admin, true],
    'super-admin on staff' => [Role::SuperAdmin, Role::Staff, true],
    'admin on super-admin' => [Role::Admin, Role::SuperAdmin, false],
    'admin on admin' => [Role::Admin, Role::Admin, false],
    'admin on staff' => [Role::Admin, Role::Staff, true],
    'staff on staff' => [Role::Staff, Role::Staff, false],
]);

test('users can edit but not delete themselves', function (Role $role) {
    $user = User::factory()->create(['role' => $role]);

    expect($user->can('update', $user))->toBeTrue()
        ->and($user->can('delete', $user))->toBeFalse();
})->with([Role::SuperAdmin, Role::Admin]);

test('who can create users', function (Role $role, bool $canCreate) {
    expect(User::factory()->create(['role' => $role])->can('create', User::class))->toBe($canCreate);
})->with([
    'super-admin' => [Role::SuperAdmin, true],
    'admin' => [Role::Admin, true],
    'staff' => [Role::Staff, false],
]);
