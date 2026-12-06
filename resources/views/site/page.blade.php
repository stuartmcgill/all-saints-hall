@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    <div>
        <h1 class="app-page-heading">{{ $item->description }}</h1>
        <x-twill-image :item="$item" class="rounded-b-none rounded-t-lg"/>
{{--        <div class="app-wysiwyg">--}}
{{--                <div class="prose md:prose-lg lg:prose-xl prose-a:font-normal mt-16 first:mt-0">--}}
{{--                    @if($item->hasImage('cover'))--}}
{{--                        <img src="{{ $item->image('cover') }}" alt="{{ $item->imageAltText('cover') }}" />--}}
{{--                    @endif--}}
{{--                </div>--}}

            {!! $item->renderBlocks() !!}
{{--        </div>--}}
    </div>
@endsection
