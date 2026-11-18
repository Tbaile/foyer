<?php

use App\Actions\Users\DeleteUserAction;
use App\Models\User;

it('deletes the user', function () {
    $user = User::factory()->create();

    app(DeleteUserAction::class)->handle($user);

    $this->assertModelMissing($user);
});
