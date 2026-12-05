<?php

return ['driver' => 'file', 'files' => storage_path('framework/sessions'), 'lottery' => [2, 100],
    'lifetime' => 120, 'encrypt' => true, 'cookie' => 'bollwerk_preview',
    'path' => '/', 'domain' => null, 'secure' => true, 'http_only' => true, 'same_site' => 'lax'];
