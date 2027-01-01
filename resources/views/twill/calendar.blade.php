@extends('twill::layouts.free')

@section('customPageContent')
    <div>
        <div id="reservation-app" data-props="{{ json_encode($props) }}"></div>
    </div>
    @vite('resources/js/calendar/main.ts')
@stop
