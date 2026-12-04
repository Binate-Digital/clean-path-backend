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

    /*
    | Client-provided PayPal Donate hosted button.
    | Amount/frequency must use Donate SDK params allowed with this hosted_button_id.
    */
    'paypal' => [
        'hosted_button_id' => env('PAYPAL_HOSTED_BUTTON_ID', '7W3J7GVEGRGTW'),
        'item_name' => env('PAYPAL_ITEM_NAME', 'Clean Pathways Donation'),
        'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
    ],

    'cleanpathways' => [
        'emails' => [
            'default' => env('EMAIL_FROM_DEFAULT', 'admin@cleanpathways.com'),
            'admissions' => env('EMAIL_ADMISSIONS', 'admissions@cleanpathways.com'),
            'admin' => env('EMAIL_ADMIN', 'admin@cleanpathways.com'),
            'president' => env('EMAIL_PRESIDENT', 'president@cleanpathways.com'),
            'treasurer' => env('EMAIL_TREASURER', 'treasurer@cleanpathways.com'),
            'secretary' => env('EMAIL_SECRETARY', 'secretary@cleanpathways.com'),
        ],
    ],

    /*
    | Agora board video (Phase A = channel stub; live SDK when APP_ID + token ready).
    */
    'agora' => [
        'app_id' => env('AGORA_APP_ID'),
        'app_certificate' => env('AGORA_APP_CERTIFICATE'),
        'default_channel_prefix' => env('AGORA_CHANNEL_PREFIX', 'cp-board'),
        'token_ttl_seconds' => (int) env('AGORA_TOKEN_TTL', 3600),
    ],

    /*
    | Twilio SMS — curfew/safety alerts + MFA OTP (log driver when keys absent).
    */
    'twilio' => [
        'account_sid' => env('TWILIO_ACCOUNT_SID'),
        'auth_token' => env('TWILIO_AUTH_TOKEN'),
        'from' => env('TWILIO_FROM'),
        'alert_fallback_phone' => env('TWILIO_ALERT_FALLBACK_PHONE'),
    ],

    'crypto' => [
        'journal_key' => env('JOURNAL_ENCRYPTION_KEY'),
    ],

    'plaid' => [
        'client_id' => env('PLAID_CLIENT_ID'),
        'secret' => env('PLAID_SECRET'),
        'env' => env('PLAID_ENV', 'sandbox'),
        'base_url' => env('PLAID_BASE_URL', 'https://sandbox.plaid.com'),
    ],

    'dwolla' => [
        'key' => env('DWOLLA_KEY'),
        'secret' => env('DWOLLA_SECRET'),
        'base_url' => env('DWOLLA_BASE_URL', 'https://api-sandbox.dwolla.com'),
    ],

];
