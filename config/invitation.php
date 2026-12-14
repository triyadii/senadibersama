<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Static Admin Credentials & Access Token
    |--------------------------------------------------------------------------
    |
    | Configure static credentials and/or a static access token in your .env
    | file to protect the /admin invitation management dashboard. Changing any
    | of these values automatically invalidates all active admin sessions.
    |
    */

    'admin_username' => env('ADMIN_USERNAME', 'admin'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'admin_access_token' => env('ADMIN_ACCESS_TOKEN'),
];

