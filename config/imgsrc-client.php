<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Serve URL
    |--------------------------------------------------------------------------
    |
    | The base URL your images are served from — your source's subdomain
    | (https://my-app.imgsrc.test) or your custom CNAME'd domain
    | (https://cdn.my-app.com).
    |
    */

    'url' => env('IMGSRC_URL'),

    /*
    |--------------------------------------------------------------------------
    | Secure URL Token
    |--------------------------------------------------------------------------
    |
    | When your source has "secure URLs" enabled, set the token here and every
    | generated URL is signed automatically. Keep this secret.
    |
    */

    'secure_url_token' => env('IMGSRC_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Management API
    |--------------------------------------------------------------------------
    |
    | Used for uploads, deletes, listing, syncing, and cache purges. The API
    | URL is the root of your ImgSrc install; the key comes from the
    | dashboard's API Keys page; the source is your source's slug.
    |
    */

    'api_url' => env('IMGSRC_API_URL'),

    'api_key' => env('IMGSRC_API_KEY'),

    'source' => env('IMGSRC_SOURCE'),

    /*
    |--------------------------------------------------------------------------
    | Default Rendering Parameters
    |--------------------------------------------------------------------------
    |
    | Merged under every generated URL's parameters. A common choice:
    | ['auto' => 'format,compress'].
    |
    */

    'default_params' => [
        'auto' => 'format',
    ],

    /*
    |--------------------------------------------------------------------------
    | Srcset Widths
    |--------------------------------------------------------------------------
    */

    'srcset_widths' => [320, 640, 960, 1280, 1920, 2560],

];
