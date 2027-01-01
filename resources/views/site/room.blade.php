@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    <div>
        <h1 class="app-indented">{{ $item->description }}</h1>
        <x-twill-image :item="$item" />
        <h1>Features</h1>
        <div>{!! $item->features !!}</div>
        {!! $item->renderBlocks() !!}
    </div>
@endsection
