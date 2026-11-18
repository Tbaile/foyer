<?php

use App\Actions\Auth\RevokeOtherSessionsAction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('deletes the other sessions of the user and keeps the current one and those of other users', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $session = fn (string $id, User $owner): array => ['id' => $id, 'user_id' => $owner->id, 'payload' => '', 'last_activity' => now()->timestamp];
    DB::table('sessions')->insert([
        $session('current', $user),
        $session('laptop', $user),
        $session('phone', $user),
        $session('someone-else', $otherUser),
    ]);

    app(RevokeOtherSessionsAction::class)->handle($user, 'current');

    expect(DB::table('sessions')->orderBy('id')->pluck('id')->all())->toBe(['current', 'someone-else']);
});
