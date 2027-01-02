@php
    use App\Repositories\RoomRepository;

    $available = true;
    if ($roomId) {
        $roomRepository = app(RoomRepository::class);
        $room = $roomRepository->forSlug($roomId);
        $available = $room?->available ?? false;
    }
@endphp

@if($available)
    <div data-island="RoomCalendar" data-props='@json(['roomId' => $roomId])'>
    </div>
@endif
