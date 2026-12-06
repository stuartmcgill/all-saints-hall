@extends('site.layouts.app')

@section('title', $item->title)

@section('content')
    <div>
        <h1 class="app-page-heading">{{ $item->description }}</h1>
        <x-twill-image :item="$item" class="rounded-b-none rounded-t-lg"/>
        {!! $item->renderBlocks() !!}
    </div>
@endsection
