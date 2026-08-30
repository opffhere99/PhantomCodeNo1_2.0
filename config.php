<?php
declare(strict_types=1);

return [
    'db' => [
        'driver'   => 'mysql',
        'host'     => getenv('PHANTOM_DB_HOST') ?: 'localhost',
        'database' => getenv('PHANTOM_DB_NAME') ?: 'phantom_c2',
        'username' => getenv('PHANTOM_DB_USER') ?: 'root',
        'password' => getenv('PHANTOM_DB_PASS') ?: '',
        'charset'  => 'utf8mb4',
    ],
    'secret_key'      => getenv('PHANTOM_SECRET_KEY') ?: 'CHANGE_ME_STRONG_KEY',
    'data_dir'        => getenv('PHANTOM_DATA_DIR') ?: __DIR__ . '/data/',
    'log_dir'         => getenv('PHANTOM_LOG_DIR') ?: __DIR__ . '/logs/',
    'upload_dir'      => getenv('PHANTOM_UPLOAD_DIR') ?: __DIR__ . '/uploads/',
    'tls_enabled'     => filter_var(getenv('PHANTOM_TLS_ENABLED') ?: 'true', FILTER_VALIDATE_BOOLEAN),
    'agent_token_ttl' => (int)(getenv('PHANTOM_TOKEN_TTL') ?: 86400),
    'max_upload_size' => (int)(getenv('PHANTOM_MAX_UPLOAD') ?: 10 * 1024 * 1024),
    'chunk_size'      => 10240,
];