<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $site = config('seotools.site');

        if (!SEO::metatags()->getTitle()) {
            $bladeTitle = trim($__env->yieldContent('title'));
            SEO::setTitle($bladeTitle
                ? $bladeTitle . $site['title_separator'] . $site['name']
                : $site['name']);

            $bladeDesc = trim($__env->yieldContent('description'));
            if ($bladeDesc) {
                SEO::setDescription($bladeDesc);
            }
        }
    @endphp

    {!! SEO::generate() !!}
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    {{-- Default structured data: always present --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $site['name'],
            'description' => $site['description'],
            'url' => $site['url'],
            'logo' => $site['logo'],
            'email' => $site['email'],
            'foundingDate' => $site['founding_date'],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>

    {{-- Additional page-specific schema pushed from child views --}}
    @stack('structured_data')
</head>
<body class="min-h-screen flex flex-col overflow-x-hidden overflow-y-scroll scroll-smooth">
<x-navbar/>
<div class="mx-auto prose app-content">
    @yield('content')
</div>
<x-footer/>
@stack('scripts')
</body>
</html>
