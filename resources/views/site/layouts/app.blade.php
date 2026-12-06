<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @php
    $seoTitle = SEO::metatags()->getTitle();
    if (!$seoTitle) {
        $bladeTitle = trim($__env->yieldContent('title'));
        if ($bladeTitle) {
            SEO::setTitle("$bladeTitle | All Saints' Youth & Community Hall");
        } else {
            SEO::setTitle("All Saints' Youth & Community Hall");
        }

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
    @php
      echo json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => "All Saints' Youth & Community Hall",
      'description' => "A modern facility to provide rooms and event bookings for All Saints’ Church and its local community",
      'url' => 'https://www.didcotallsaintshall.org.uk',
      'logo' => 'https://www.didcotallsaintshall.org.uk/assets/images/structured-data-logo.gif',
      'email' => 'administrator@didcotallsaintshall.org.uk',
      'foundingDate' => '2012',
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    @endphp
  </script>

  {{-- Additional page-specific schema pushed from child views --}}
  @stack('structured_data')
</head>
<body class="min-h-screen flex flex-col overflow-x-hidden overflow-y-scroll scroll-smooth">

@php
    $menuItems = [
        [
            'url' => 'url1',
            'label' => 'label1',
        ],
        [
            'url' => 'url2',
            'label' => 'label2',
        ],
    ];
@endphp
<div data-island="NavBar" data-props='@json(['items' => $menuItems])'>
{{--    Fallback code--}}
    <nav aria-label="Main">
        @foreach ($menuItems as $item)
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @endforeach
    </nav>
</div>
<x-navbar/>
<div class="prose app-content">
  @yield('content')
</div>
<x-footer/>
@stack('scripts')
</body>
</html>
