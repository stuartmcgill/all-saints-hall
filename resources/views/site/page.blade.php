@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    <x-section>
        <h1 class="uppercase">{{ $item->description }}</h1>
        <div class="app-wysiwyg">
{{--            <div class="prose md:prose-lg lg:prose-xl prose-a:font-normal mt-16 first:mt-0">--}}
{{--                @if($item->hasImage('cover'))--}}
{{--                    <img src="{{ $item->image('cover') }}" alt="{{ $item->imageAltText('cover') }}" />--}}
{{--                @endif--}}

{{--                <h1>{{ $item->title }}</h1>--}}
{{--            </div>--}}

            {!! $item->renderBlocks() !!}
        </div>
    </x-section>
@endsection
