<?php

$params = [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'smspilot' => [
        'apikey' => '',
    ],
];

$local = __DIR__ . '/params-local.php';
if (is_file($local)) {
    $params = array_replace_recursive($params, require $local);
}

return $params;
