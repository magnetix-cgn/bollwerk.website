<?php

return ['default' => 'single', 'channels' => ['single' => ['driver' => 'single',
    'path' => storage_path('logs/laravel.log'), 'level' => 'warning'],
    'contact' => ['driver' => 'daily', 'path' => storage_path('logs/contact.log'), 'days' => 14, 'level' => 'info']]];
