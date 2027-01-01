@php
  $roomId = $block->input('room_id');
@endphp

<div class="mx-auto mb-4 px-1">
    <x-calendar room-id="{{ $roomId }}" />
</div>
