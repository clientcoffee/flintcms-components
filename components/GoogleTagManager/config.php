<?php

/**
 * Google Tag Manager Component Configuration.
 *
 * Google Tag Manager container integration.
 */

return [
    'component' => [
        'name' => 'GoogleTagManager',
        'slug' => 'google-tag-manager',
        'version' => '1.0.0',
        'author' => 'Flint',
        'description' => 'Google Tag Manager container integration',
        'type' => 'lifecycle',
        'enabled' => false,
        'priority' => 10,
    ],
    'settings' => [
        'container_id' => '',
    ],
];
