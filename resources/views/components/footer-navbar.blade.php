<div data-island="FooterNavBar" data-props='@json(['items' => $links])'>
    <nav aria-label="Main">
        @foreach ($links as $link)
            <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
        @endforeach
    </nav>
</div>
