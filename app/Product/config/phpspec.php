<?php

return [
    'features_path' => 'Product/features',
    'steps_path' => 'Product/tests',
    'coverage_exclude' => [
        'Product/**/specs/**',
        'Product/tests/',
        'Product/Infrastructure/Fake*.php',
    ],
    'suites' => [
        'product_specs' => [
            'paths' => ['Product/Application/specs', 'Product/Domain/specs', 'Product/Infrastructure/specs'],
        ],
        'product_features' => [
            'paths' => ['Product/features'],
        ],
    ],
];
