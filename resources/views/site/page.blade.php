@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    <div>
        <h1 class="app-indented">{{ $item->description }}</h1>
        <x-twill-image :item="$item" />
        {!! $item->renderBlocks() !!}
    </div>
@endsection
