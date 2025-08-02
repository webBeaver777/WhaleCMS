<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Plugins
    |--------------------------------------------------------------------------
    */

    'plugins' => [
        '\Cross\Docker\Plugin\Plugin' => [
            'env_paths' => 'docker/.env',
            'env' => ['COMPOSE_FILE' => 'docker/docker-compose.custom.yml'],
        ],
        '\Cross\Git\Plugin\Plugin',
    ],

    /*
    |--------------------------------------------------------------------------
    | Commands
    |--------------------------------------------------------------------------
    */

    'commands' => [
        '\Cross\Docker\Commands\SSH' => [
            'container' => 'meta-force-admin_workspace',
        ],
    ],

];
