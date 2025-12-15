<?php

return [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',

    'minio_book_cover' => [
        'endpoint' => 'http://localhost:9000',
        'accessKey' => 'minioadmin',
        'secretKey' => 'minioadmin',
        'bucket' => 'bookshelf-bucket',
        'region' => 'us-east-1',
        'usePathStyleEndpoint' => true
    ]
];
