<?php

return [
    'portal' => [
        'enabled' => (bool) env('ACCESS_PORTAL_ENABLED', false),
        'origin' => env('ACCESS_PORTAL_ORIGIN'),
        'issuer' => env('ACCESS_PORTAL_ISSUER'),
        'token_hash' => env('ACCESS_PORTAL_TOKEN_HASH'),
    ],
    // Solo connessioni esplicitamente abilitate dal superamministratore.
    // Nessun valore predefinito autorizza una struttura; conservare soltanto hash SHA-256.
    'connections' => json_decode(env('ACCESS_CONNECTIONS', '[]'), true) ?: [],
];
