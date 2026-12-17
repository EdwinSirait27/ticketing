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
 'nextcloud' => [
    'base' => env('NEXTCLOUD_BASE'),
    // 'dav' => env('NEXTCLOUD_DAV'),
    'username' => env('NEXTCLOUD_USERNAME'),
    'password' => env('NEXTCLOUD_PASSWORD'),
],
 'google' => [
    'root_folder_id' => env('GOOGLE_DRIVE_FOLDER_ID'),
],
 'clamav' => [
    'enabled' => env('CLAMAV_ENABLED', true),
    // tcp://host:port atau unix:///path/ke/clamd.sock
    'socket' => env('CLAMAV_SOCKET', 'tcp://127.0.0.1:3310'),
    'timeout' => env('CLAMAV_TIMEOUT', 30),
],
 // HRX: tempat user mengganti password
 'hrx' => [
        'url' => env('HRX_URL'),
        // APP_KEY milik HRX, hanya untuk membaca/menulis data 2FA user (secret & recovery code
        // dienkripsi HRX dengan kunci ini). Jangan disamakan dengan APP_KEY Tix.
        'app_key' => env('HRX_APP_KEY'),
        // Karyawan human dari company ini boleh membuat tiket untuk semua store
        'all_stores_company_id' => env('HRX_ALL_STORES_COMPANY_ID', '0199eb83-7351-729f-9def-c33ae7450447'),
    ],
 'whatsapp' => [
        'enabled' => env('WHATSAPP_ENABLED', false),
        'endpoint' => env('WHATSAPP_ENDPOINT', 'http://127.0.0.1:3000/send-message'),
        'group_id' => env('WHATSAPP_GROUP_ID', '120363405189832865@g.us'),
        'token'    => env('WA_BOT_TOKEN'),
    ],

];
