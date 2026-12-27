<?php

return [
    'enabled' => (bool) env('TANGGO_COMMERCE_ENABLED', false),
    'origin' => env('TANGGO_COMMERCE_ORIGIN', 'https://id.tanggo.software'),
    'token' => env('TANGGO_COMMERCE_TOKEN'),
    'admin_id' => env('TANGGO_COMMERCE_ADMIN_ID'),
];
