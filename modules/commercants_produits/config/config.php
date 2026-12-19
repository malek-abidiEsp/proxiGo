<?php
return [
    'db' => [
        'host'    => '127.0.0.1',
        'name'    => 'proxigo',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'upload_dir' => __DIR__ . '/../assets/uploads/produits/',
    'upload_url' => 'assets/uploads/produits/',
    'max_image_size' => 2 * 1024 * 1024, // 2 Mo
];
