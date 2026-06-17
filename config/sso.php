<?php

return [
    'issuer' => env('SSO_ISSUER', env('APP_URL', 'https://sso.smktelkom-lpg.id')),
    'code_ttl_minutes' => (int) env('SSO_CODE_TTL_MINUTES', 5),
    'token_ttl_minutes' => (int) env('SSO_TOKEN_TTL_MINUTES', 30),
    'clients' => [
        'asset' => [
            'name' => 'Manajemen Aset STELLA',
            'secret' => env('SSO_CLIENT_ASSET_SECRET'),
            'redirect_uris' => array_filter(array_map('trim', explode(',', env('SSO_CLIENT_ASSET_REDIRECTS', '')))),
        ],
        'sisfo' => [
            'name' => 'SISFO STELLA',
            'secret' => env('SSO_CLIENT_SISFO_SECRET'),
            'redirect_uris' => array_filter(array_map('trim', explode(',', env('SSO_CLIENT_SISFO_REDIRECTS', '')))),
        ],
    ],
];
