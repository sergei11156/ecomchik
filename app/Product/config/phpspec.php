<?php

return [
    'bootstrap' => 'tests/bootstrap.php',
    'features_path' => 'Product/features',
    'steps_path' => 'Product/tests',
    'coverage_exclude' => [
        'Product/**/specs/**',
        'Product/tests/',
        'Product/Infrastructure/Fake*.php',
    ],
    'suites' => [
        'domain' => ['paths' => ['Product/Domain/specs']],
        'application' => ['paths' => ['Product/Application/specs']],
        'infrastructure' => ['paths' => ['Product/Infrastructure/specs']],
        'ui' => ['paths' => ['Product/UI/specs']],
        'http' => ['paths' => ['Product/features']],
    ],
];
