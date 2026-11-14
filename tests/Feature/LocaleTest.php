<?php

use Inertia\Testing\AssertableInertia as Assert;

test('the locale comes from the browser and is shared with the frontend', function (string $header, string $locale) {
    $this->withHeader('Accept-Language', $header)
        ->get(route('login'))
        ->assertInertia(fn (Assert $page) => $page->where('locale', $locale));
})->with([
    'italian' => ['it-IT,it;q=0.9,en;q=0.8', 'it'],
    'english' => ['en-US,en;q=0.9', 'en'],
    'unsupported falls back to english' => ['fr-FR,fr;q=0.9', 'en'],
]);

test('validation messages are translated on the server', function () {
    $this->withHeader('Accept-Language', 'it')
        ->post(route('login.store'))
        ->assertSessionHasErrors([
            'email' => 'Inserisci l\'indirizzo email',
            'password' => 'Inserisci la password',
        ]);
});

test('framework validation messages are translated too', function () {
    app()->setLocale('it');

    expect(validator(['email' => ''], ['email' => 'required'])->errors()->first('email'))
        ->toBe('Il campo e-mail è richiesto.');
});
