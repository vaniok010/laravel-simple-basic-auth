<?php

declare(strict_types=1);

return [
    // example: '{"login1": "pass1", "login2": "pass2"}'
    'credentials' => json_decode(env('SIMPLE_BASIC_AUTH_CREDENTIALS', '[]'), true),
];
