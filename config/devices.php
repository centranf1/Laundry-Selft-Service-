<?php

return [
    'command_max_attempts' => (int) env('DEVICE_COMMAND_MAX_ATTEMPTS', 5),
    'command_backoff_seconds' => array_map(
        'intval',
        explode(',', (string) env('DEVICE_COMMAND_BACKOFF_SECONDS', '30,60,120,300'))
    ),
];
