<?php

declare(strict_types=1);

return [
    'db_host' => getenv('DB_HOST') ?: 'mysql',
    'db_port' => (int) (getenv('DB_PORT') ?: 3306),
    'db_name' => getenv('DB_NAME') ?: 'eva',
    'db_user' => getenv('DB_USER') ?: 'eva',
    'db_pass' => getenv('DB_PASS') ?: 'eva',
    'jwt_secret' => getenv('JWT_SECRET') ?: 'eva-secret-para-firma-hs256-larga-2026',
    'jwt_ttl' => (int) (getenv('JWT_TTL') ?: 3600),
];