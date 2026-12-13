<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'hoomans' => [
        'phone' => env('HOOMANS_PHONE', '+94 70 42 14 986'),
        'linkedin_url' => env('HOOMANS_LINKEDIN_URL', 'https://www.linkedin.com/company/143003913/'),
        'facebook_url' => env('HOOMANS_FACEBOOK_URL', 'https://www.facebook.com/profile.php?id=61573101604913'),
        'linkedin_sociablekit_id' => env('LINKEDIN_SOCIABLEKIT_ID', '25735394'),
        'linkedin_elfsight_id' => env('LINKEDIN_ELFSIGHT_ID'),
    ],

];
