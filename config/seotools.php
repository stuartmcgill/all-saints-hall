<?php
/**
 * @see https://github.com/artesaos/seotools
 */

$site = [
    'name' => "All Saints' Youth & Community Hall",
    'description' => 'A modern facility to provide rooms and event bookings for All Saints’ Church and its local community',
    'url' => 'https://www.didcotallsaintshall.org.uk',
    'logo' => 'https://www.didcotallsaintshall.org.uk/assets/images/structured-data-logo.png',
    'og_image' => 'https://www.didcotallsaintshall.org.uk/assets/images/og-default.png',
    'email' => 'administrator@didcotallsaintshall.org.uk',
    'founding_date' => '2012',
    'title_separator' => ' | ',
];

return [
    /*
     * Custom block (not used by the package itself): site-wide details
     * read by the layout and reused for the defaults below.
     */
    'site' => $site,

    'meta' => [
        'defaults' => [
            'title' => false, // keep false: the layout supplies the fallback + suffix
            'titleBefore' => false,
            'description' => $site['description'],
            'separator' => $site['title_separator'],
            'keywords' => [],
            'canonical' => null, // uses the current URL
            'robots' => env('APP_ENV') === 'production' ? 'index, follow' : 'noindex, nofollow',
        ],
        'webmaster_tags' => [
            'google' => null,
            'bing' => null,
            'alexa' => null,
            'pinterest' => null,
            'yandex' => null,
            'norton' => null,
        ],
        'add_notranslate_class' => false,
    ],

    'opengraph' => [
        'defaults' => [
            'title' => false,
            'description' => false,
            'url' => null,
            'type' => 'website',
            'site_name' => $site['name'],
            'images' => [$site['og_image']],
        ],
    ],

    'twitter' => [
        'defaults' => [
            'card' => 'summary_large_image',
            // 'site' => '@yourhandle',
        ],
    ],

    'json-ld' => [
        'defaults' => [
            'title' => false,
            'description' => false,
            'url' => null,
            'type' => 'WebPage',
            'images' => [],
        ],
    ],
];
