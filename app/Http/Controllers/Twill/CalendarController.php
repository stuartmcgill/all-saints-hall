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
        return $this->page('create');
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
                'store' => route('twill.calendar.store'),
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

    public function store(Request $request)
    {
        $data = $request->validate($this->timeRules() + [
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'room_id' => 'required|exists:rooms,id',
            'book_kitchen' => 'boolean',
        ]);

        $reservation = DB::transaction(function () use ($data) {
            Room::query()->lockForUpdate()->get(); // one booking at a time

            $slots = $this->slots($data);
            $rooms = [(int) $data['room_id']];
            if (($data['book_kitchen'] ?? false) && $rooms[0] !== $this->kitchenId()) {
                $rooms[] = $this->kitchenId();
            }

            foreach ($rooms as $room) {
                if (! $this->isFree($room, $slots)) {
                    throw ValidationException::withMessages(['start' => 'A selected room is already booked then.']);
                }
            }

            [$start, $end] = $slots[0];
            $created = array_map(function ($room) use ($data, $start, $end) {
                $reservation = Reservation::create([
                    'published' => true,
                    'room_id' => $room,
                    'starts_at' => $start,
                    'ends_at' => $end,
                    'rrule' => $data['repeat'] === 'no'
                        ? null
                        : 'FREQ='.strtoupper($data['repeat']),
                    'recurrence_ends_at' => $data['repeat'] === 'no'
                        ? null
                        : Carbon::parse($data['until'])->endOfDay(),
                ]);

                $reservation->translations()->updateOrCreate(
                    ['locale' => app()->getLocale()],
                    [
                        'title' => $data['title'],
                        'description' => $data['description'] ?? null,
                    ]
                );

                return $reservation;
            }, $rooms);

            return $created[0];
        });

        return ['redirect' => moduleRoute('reservations', '', 'edit', [$reservation->id])];
    }

    private function timeRules(): array
    {
        return [
            'date' => 'required|date_format:Y-m-d',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i|after:start',
            'repeat' => 'required|in:no,daily,weekly,monthly',
            'until' => 'exclude_if:repeat,no|required|date|after_or_equal:date|before_or_equal:+2 years',
        ];
    }

    private function slots(array $d): array
    {
        $start = Carbon::parse("{$d['date']} {$d['start']}");
        $length = (int) abs($start->diffInSeconds(Carbon::parse("{$d['date']} {$d['end']}")));
        $starts = [$start];

        if ($d['repeat'] !== 'no') {
            $rule = new \RRule\RRule('FREQ='.strtoupper($d['repeat']), $start->toDateTime());
            $starts = array_map(fn ($x) => Carbon::instance($x),
                $rule->getOccurrencesBetween($start->toDateTime(), Carbon::parse($d['until'])->endOfDay()->toDateTime()));
        }

        return array_map(fn ($s) => [$s, $s->copy()->addSeconds($length)], $starts);
    }

    private function isFree(int $roomId, array $slots): bool
    {
        foreach ($slots as [$from, $to]) {
            if (Occurrences::between($roomId, $from, $to)) {
                return false;
            }
        }

        return true;
    }

    private function kitchenId(): int
    {
        $roomRepository = app(RoomRepository::class);
        $kitchen = $roomRepository->forSlug('kitchen');

        return $kitchen->id;
    }
}
