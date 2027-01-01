<?php

declare(strict_types=1);

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RoomCalendar extends Component
{
    public function __construct(public readonly string $roomId) {}

    public function render(): View|Closure|string
    {
        return view('components.room-calendar', ['roomId' => $this->roomId]);
    }
}
