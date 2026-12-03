<?php

return [
    'author' => env('SITE_AUTHOR', 'Укажите ФИО'),
    'group' => env('SITE_GROUP', 'Укажите группу'),
    'moderator' => [
        'email' => env('MODERATOR_EMAIL', 'moderator@example.com'),
        'password' => env('MODERATOR_PASSWORD'),
    ],
];
