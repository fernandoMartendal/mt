<?php

return [

    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => (int) (getenv('DB_PORT') ?: 3307),
    'database' => getenv('DB_NAME') ?: 'mt',
    'user' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: ''

];
