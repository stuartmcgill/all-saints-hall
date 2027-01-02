@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    @php
        $floor = $item->floor === 0 ? 'Ground' : 'First';
    @endphp

    <div class="app-indented">
        <h1>{{ $item->description }}</h1>
        <x-twill-image :item="$item" />
        <div class="flex gap-3">
            <div class="inline-flex px-4 py-2 bg-primary-200 rounded"> {{ $floor }} floor</div>
            @if(!$item->available)
                <div class="inline-flex px-4 py-2 text-white bg-secondary-600 rounded"> Unavailable for hire</div>
            @endif
        </div>
        <h1>Features</h1>
        <div>{!! $item->features !!}</div>
        {!! $item->renderBlocks() !!}
    </div>
@endsection
