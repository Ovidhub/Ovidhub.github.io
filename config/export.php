<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Output directory
    |--------------------------------------------------------------------------
    | Where `php artisan site:export` writes the generated site. Relative paths
    | are resolved from the project root.
    */
    'output' => env('EXPORT_OUTPUT', 'dist'),

    /*
    |--------------------------------------------------------------------------
    | Static mode
    |--------------------------------------------------------------------------
    | Flipped to true at runtime by `php artisan site:export`. Views check this
    | to drop anything that needs a live backend. Never set it by hand.
    */
    'static' => false,

    /*
    |--------------------------------------------------------------------------
    | Contact form endpoint
    |--------------------------------------------------------------------------
    | A static host cannot run the Laravel contact controller, so the form posts
    | to a third-party endpoint instead (Formspree, Basin, a Cloudflare Pages
    | Function — anything that accepts a normal form POST).
    |
    | Leave this null and the exported site drops the form entirely, showing the
    | email and WhatsApp contact routes instead. That is the honest fallback: a
    | form that silently goes nowhere is worse than no form.
    */
    'form_endpoint' => env('CONTACT_FORM_ENDPOINT'),

    /*
    |--------------------------------------------------------------------------
    | Public files copied verbatim
    |--------------------------------------------------------------------------
    | Everything the browser loads that isn't a rendered route. Missing entries
    | are skipped without failing the build.
    */
    'assets' => [
        'build',
        'images',
        'favicon.ico',
        'favicon.svg',
        'apple-touch-icon.png',
        'site.webmanifest',
    ],
];
