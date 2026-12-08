<?php

return [
    'extensions' => 2,
    'extension_minutes' => 2,
    'media_limits_bytes' => [
        'image' => 5 * 1024 * 1024,
        'audio' => 15 * 1024 * 1024,
        'video' => 500 * 1024 * 1024,
    ],
    'media_mimes' => [
        'image' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'audio' => ['audio/mpeg', 'audio/mp4', 'audio/x-m4a', 'audio/wav', 'audio/x-wav', 'audio/ogg', 'audio/aac', 'audio/webm'],
        'video' => ['video/mp4', 'video/webm', 'video/quicktime', 'video/x-msvideo', 'video/x-matroska'],
    ],
];
