@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    @php
        $floor = $item->floor === 0 ? 'Ground' : 'First';
    @endphp

    <div >
        <h1 class="app-indented">{{ $item->description }}</h1>
        <x-twill-image :item="$item" />
        <div class="inline-flex px-4 py-2 bg-primary-200 rounded"> {{ $floor }} floor</div>
        <h1>Features</h1>
        <div>{!! $item->features !!}</div>
        {!! $item->renderBlocks() !!}
    </div>
@endsection
