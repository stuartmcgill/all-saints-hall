<?php

namespace App\Http\Controllers\Twill;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Repositories\RoomRepository;
use App\Support\Occurrences;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        return $this->page('calendar');
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);

        $reservation = new Reservation();

        $reservation->room_id = $data['room_id'];
        $reservation->starts_at = Carbon::parse($data['starts_at']);
        $reservation->ends_at = Carbon::parse($data['ends_at']);
        $reservation->timezone = 'Europe/London';
        $reservation->published = false;

        // Twill translatable attribute.
        //$reservation->title = 'New reservation';

        $reservation->save();

        return redirect()->to(
            moduleRoute('reservations', '', 'edit', [$reservation->id])
        );
    }

    private function page(string $page)
    {
        $rooms = Room::orderBy('position')->get();

        return view('twill.calendar', ['props' => [
            'page' => $page,
            'rooms' => $rooms,
            'urls' => [
                'index' => route('twill.calendar.index'),
                'create' => route('twill.calendar.create'),
                'events' => route('twill.calendar.events'),
                'kitchen' => route('twill.calendar.kitchen'),
            ],
            'csrf' => csrf_token(),
        ]]);
    }

    public function events(Request $request)
    {
        $data = $request->validate([
            'room' => ['nullable', 'exists:rooms,id'],
            'start' => ['required', 'date'],
            'end' => ['required', 'date'],
        ]);

        // Drop the browser's UTC offset: bookings are stored as wall-clock time
        $local = fn ($v) => Carbon::parse(substr($v, 0, 19));

        return collect(Occurrences::between($data['room'], $local($data['start']), $local($data['end'])))
            ->map(function ($o) {
                $reservation = $o['reservation'];
                $room = $reservation->room;

                return [
                    'title' => $reservation->title,
                    'start' => $o['start']->format('Y-m-d\TH:i:s'),
                    'end' => $o['end']->format('Y-m-d\TH:i:s'),
                    'url' => moduleRoute('reservations', '', 'edit', [$reservation->id]),
                    'color' => $room->calendar_colour,
                    'contrastColor' => 'white',
                ];
            });
    }

    private function kitchenId(): int
    {
        $roomRepository = app(RoomRepository::class);
        $kitchen = $roomRepository->forSlug('kitchen');

        return $kitchen->id;
    }
}
