<?php

return [
    'secret' => env('JWT_SECRET'),
    'ttl' => env('JWT_TTL', 1440), // en minutes (24h par défaut)
    'refresh_ttl' => 20160,
    'algo' => 'HS256',
];
