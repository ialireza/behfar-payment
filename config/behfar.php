<?php

return [
    'base_url' => env('BEHFAR_BASE_URL', 'https://bip.behfar.kppsoft.com'),
    'cpg_url' => env('BEHFAR_CPG_URL', 'https://cpg.behfar.kppsoft.com'),
    'token' => env('BEHFAR_TOKEN'),
    'timeout' => env('BEHFAR_TIMEOUT', 30),
    'verify_ssl' => env('BEHFAR_VERIFY_SSL', true),
];
