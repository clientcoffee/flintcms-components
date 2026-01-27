<?php

/**
 * Google Analytics Component Configuration.
 *
 * Google Analytics 4 tracking integration.
 */

return [
    'component' => [
        'name' => 'GoogleAnalytics',
        'slug' => 'google-analytics',
        'version' => '1.0.0',
        'author' => 'Flint',
        'description' => 'Google Analytics 4 tracking integration',
        'type' => 'lifecycle',
        'enabled' => false,
        'priority' => 10,
    ],
    'settings' => [
        'measurement_id' => '',
    ],
];
