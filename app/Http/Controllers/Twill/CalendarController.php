<?php

namespace App\Http\Controllers\Twill;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Repositories\RoomRepository;
use App\Support\Occurrences;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CalendarController extends Controller
{
    public function index()
    {
        return $this->page('calendar');
    }

    public function create()
    {
        return redirect()->to(
            moduleRoute('reservations', '', 'create')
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
        $data = $request->validate(['room' => 'required|exists:rooms,id', 'start' => 'required|date', 'end' => 'required|date']);
        // Drop the browser's UTC offset: bookings are stored as wall-clock time
        $local = fn ($v) => Carbon::parse(substr($v, 0, 19));

        return collect(Occurrences::between($data['room'], $local($data['start']), $local($data['end'])))
            ->map(fn ($o) => [
                'title' => $o['reservation']->title,
                'start' => $o['start']->format('Y-m-d\TH:i:s'),
                'end' => $o['end']->format('Y-m-d\TH:i:s'),
                'url' => moduleRoute('reservations', '', 'edit', [$o['reservation']->id]),
            ]);
    }

    public function kitchen(Request $request)
    {
        $data = $request->validate($this->timeRules());

        return ['available' => $this->isFree($this->kitchenId(), $this->slots($data))];
    }

    private function kitchenId(): int
    {
        $roomRepository = app(RoomRepository::class);
        $kitchen = $roomRepository->forSlug('kitchen');

        return $kitchen->id;
    }
}
