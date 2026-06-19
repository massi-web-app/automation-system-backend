<?php
return [
    'product_category_disk' => [
        'driver' => 'local',
        'root' => storage_path('app/public/product-category'),
        'url' => url('storage/product-category'),
        'visibility' => 'public',
    ],
];
