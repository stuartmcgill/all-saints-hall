@php
  $label = $block->input('button_text');

  $page = $block->getRelated('page')->firstWhere('published', true);
  $url = isset($page) ? route('frontend.page', $page->slug) : '#';
@endphp

<div class="mx-auto max-w-2xl">
    <x-app-button :label="$label" :url="$url" class="app-indented" />
</div>
