<div data-island="FooterNavBar" data-props='@json(['items' => $links])' class="w-full">
    <nav aria-label="Main">
        @foreach ($links as $link)
            <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
        @endforeach
    </nav>
</div>
