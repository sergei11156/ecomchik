<?php

return [
    'features_path' => 'Product/features',
    'steps_path' => 'Product/tests',
    'suites' => [
        'product_specs' => [
            'paths' => ['Product/Application/specs', 'Product/Domain/specs', 'Product/Infrastructure/specs'],
        ],
        'product_features' => [
            'paths' => ['Product/features'],
        ],
    ],
];
