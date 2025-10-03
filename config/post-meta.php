<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Post Meta
    |--------------------------------------------------------------------------
    |
    | Post meta to be registered with WordPress
    |
    */

    'post_meta' => [
        'seed' => [
            'post_type' => 'post',
            'single'        => true,
            'type'          => 'integer',
            'description'   => 'ID of the seed',
            'auth_callback' => function () {
                return current_user_can('edit_posts');
            },
            'show_in_rest'  => true,
        ]
    ],

];
