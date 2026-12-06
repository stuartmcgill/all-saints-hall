@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    <div class="mx-auto w-full">
        <x-section>
            <h1>{{ $item->description }}</h1>
        </x-section>
        <div class="app-wysiwyg">
    {{--            <div class="prose md:prose-lg lg:prose-xl prose-a:font-normal mt-16 first:mt-0">--}}
    {{--                @if($item->hasImage('cover'))--}}
    {{--                    <img src="{{ $item->image('cover') }}" alt="{{ $item->imageAltText('cover') }}" />--}}
    {{--                @endif--}}

    {{--                <h1>{{ $item->title }}</h1>--}}
    {{--            </div>--}}

            {!! $item->renderBlocks() !!}
        </div>
    </div>
@endsection
