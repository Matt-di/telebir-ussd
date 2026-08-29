<?php

return [
    'endpoint' => env('TELEBIRR_USSD_ENDPOINT'),
    'result_url' => env('TELEBIRR_USSD_RESULT_URL'),

    'version' => env('TELEBIRR_USSD_VERSION', '1.0'),
    'command_id' => env('TELEBIRR_USSD_COMMAND_ID', 'InitTrans_BuyGoodsForCustomer'),
    'soap_action' => env('TELEBIRR_USSD_SOAP_ACTION', 'InitTrans_BuyGoodsForCustomer'),

    'caller' => [
        'third_party_id' => env('TELEBIRR_USSD_THIRD_PARTY_ID'),
        'password' => env('TELEBIRR_USSD_PASSWORD'),
        'key_owner' => env('TELEBIRR_USSD_KEY_OWNER', '1'),
        'caller_type' => env('TELEBIRR_USSD_CALLER_TYPE', '2'),
    ],

    'initiator' => [
        'identifier' => env('TELEBIRR_USSD_INITIATOR_IDENTIFIER'),
        'identifier_type' => env('TELEBIRR_USSD_INITIATOR_IDENTIFIER_TYPE', '12'),
        'security_credential' => env('TELEBIRR_USSD_SECURITY_CREDENTIAL'),
        'short_code' => env('TELEBIRR_USSD_INITIATOR_SHORT_CODE'),
    ],

    'soap' => [
        'connect_timeout' => (float) env('TELEBIRR_USSD_CONNECT_TIMEOUT', 10),
        'timeout' => (float) env('TELEBIRR_USSD_TIMEOUT', 30),
        'verify' => filter_var(env('TELEBIRR_USSD_VERIFY_TLS', true), FILTER_VALIDATE_BOOL),
        'certificate' => env('TELEBIRR_USSD_CERTIFICATE'),
        'certificate_type' => env('TELEBIRR_USSD_CERTIFICATE_TYPE', 'PEM'),
        'private_key' => env('TELEBIRR_USSD_PRIVATE_KEY'),
        'private_key_type' => env('TELEBIRR_USSD_PRIVATE_KEY_TYPE', 'PEM'),
        'private_key_passphrase' => env('TELEBIRR_USSD_PRIVATE_KEY_PASSPHRASE'),
        'ca' => env('TELEBIRR_USSD_CA'),
        'user_agent' => env('TELEBIRR_USSD_USER_AGENT', 'telebirr-ussd/0.3.1'),
    ],

    'webhook' => [
        'path' => env('TELEBIRR_USSD_WEBHOOK_PATH', 'telebirr/callback'),
        'middleware' => ['api'],
        'enabled' => filter_var(env('TELEBIRR_USSD_WEBHOOK_ENABLED', true), FILTER_VALIDATE_BOOL),
    ],
];
