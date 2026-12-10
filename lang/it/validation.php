<?php

declare(strict_types=1);

return [
    'array' => ':Attribute deve essere un array.',
    'boolean' => 'Il campo :attribute deve essere vero o falso.',
    'file' => ':Attribute deve essere un file.',
    'in' => ':Attribute selezionato non è valido.',
    'integer' => ':Attribute deve essere un numero intero.',
    'max' => [
        'string' => ':Attribute non può contenere più di :max caratteri.',
    ],
    'min' => [
        'string' => ':Attribute deve contenere almeno :min caratteri.',
    ],
    'password' => [
        'letters' => ':Attribute deve contenere almeno un carattere.',
        'mixed' => ':Attribute deve contenere almeno un carattere maiuscolo ed un carattere minuscolo.',
        'numbers' => ':Attribute deve contenere almeno un numero.',
        'symbols' => ':Attribute deve contenere almeno un simbolo.',
        'uncompromised' => ':Attribute è presente negli archivi dei dati trafugati. Per piacere scegli un valore differente per :attribute.',
    ],
    'required' => 'Il campo :attribute è richiesto.',
    'string' => ':Attribute deve essere una stringa.',
    'attributes' => [
        'allows_data_sharing' => 'autorizza la condivisione dei dati con gli sponsor',
        'allows_photos' => 'autorizza foto e video',
        'company' => 'azienda',
        'current_password' => 'password attuale',
        'email' => 'e-mail',
        'file' => 'file',
        'first_name' => 'nome',
        'is_sponsor' => 'sponsor',
        'job_role' => 'ruolo aziendale',
        'last_name' => 'cognome',
        'name' => 'nome',
        'password' => 'password',
        'role' => 'ruolo',
    ],
];
