<?php

return [

    // Weather API values used by the dashboard.
    'weather' => [
        'key' => env('WEATHER_API_KEY'),
        'city' => env('WEATHER_CITY', 'Jaipur'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Web3Forms (contact form fallback)
    |--------------------------------------------------------------------------
    |
    | Free at https://web3forms.com — register with your inbox email to get an
    | access key. Used when Gmail SMTP credentials are not configured.
    |
    */

    'web3forms' => [
        'access_key' => env('WEB3FORMS_ACCESS_KEY'),
    ],

];
