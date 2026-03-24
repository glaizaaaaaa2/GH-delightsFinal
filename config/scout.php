<?php

return [
    'driver'  => env('SCOUT_DRIVER', 'database'),
    'prefix'  => env('SCOUT_PREFIX', ''),
    'queue'   => env('SCOUT_QUEUE', false),
    'after_commit' => false,
    'chunk'   => ['searchable' => 500, 'unsearchable' => 500],
    'soft_delete' => false,

    // Laravel Scout built-in database driver (no extra package needed)
    'database' => [
        'connection' => env('DB_CONNECTION', 'mysql'),
    ],
];
