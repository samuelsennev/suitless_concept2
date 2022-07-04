<?php

return [
    'name' => 'LaravelPWA',
    'manifest' => [
        'name' => env('APP_NAME', 'Suitless'),
        'short_name' => 'Suitless',
        'start_url' => '/',
        'background_color' => '#FF7247',
        'theme_color' => '#ffffff',
        'display' => 'standalone',
        'orientation'=> 'any',
        'status_bar'=> 'black',
        'icons' => [
            '96x96' => [
                'path' => '/images/suitless_logo_orange_96x96.png',
                'purpose' => 'any'
            ],
            '490x490' => [
                'path' => '/images/suitless_logo_orange_490x490.png',
                'purpose' => 'any'
            ],
        ],
        // 'splash' => [
        //     '640x1136' => '/public/images/icons/splash-640x1136.png',
        //     '750x1334' => '/public/images/icons/splash-750x1334.png',
        //     '828x1792' => '/public/images/icons/splash-828x1792.png',
        //     '1125x2436' => '/public/images/icons/splash-1125x2436.png',
        //     '1242x2208' => '/public/images/icons/splash-1242x2208.png',
        //     '1242x2688' => '/public/images/icons/splash-1242x2688.png',
        //     '1536x2048' => '/public/images/icons/splash-1536x2048.png',
        //     '1668x2224' => '/public/images/icons/splash-1668x2224.png',
        //     '1668x2388' => '/public/images/icons/splash-1668x2388.png',
        //     '2048x2732' => '/public/images/icons/splash-2048x2732.png',
        // ],
        'shortcuts' => [
            [
                'name' => 'Shortcut Link 1',
                'description' => 'Shortcut Link 1 Description',
                'url' => '/shortcutlink1',
                'icons' => [
                    "src" => "/public/images/suitless_logo_orange_96x96.png",
                    "purpose" => "any"
                ]
            ],
            [
                'name' => 'Shortcut Link 2',
                'description' => 'Shortcut Link 2 Description',
                'url' => '/shortcutlink2'
            ]
        ],
        'custom' => []
    ]
];
