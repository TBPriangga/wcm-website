<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Driver
    |--------------------------------------------------------------------------
    |
    | Intervention Image supports "GD Library" and "Imagick" to process images
    | internally. Depending on your PHP setup, you can choose one of them.
    |
    | Supported: "gd", "imagick"
    |
    */

    'driver' => env('IMAGE_DRIVER', 'gd'),

    /*
    |--------------------------------------------------------------------------
    | Image Quality
    |--------------------------------------------------------------------------
    |
    | Define the default quality of images when being encoded.
    |
    */

    'quality' => env('IMAGE_QUALITY', 90),

    /*
    |--------------------------------------------------------------------------
    | Image Sizes
    |--------------------------------------------------------------------------
    |
    | Define the default sizes for image resizing.
    |
    */

    'sizes' => [
        'thumbnail' => [
            'width' => 300,
            'height' => 300,
        ],
        'medium' => [
            'width' => 800,
            'height' => 600,
        ],
        'large' => [
            'width' => 1200,
            'height' => 900,
        ],
    ],
];