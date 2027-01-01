<?php

namespace App\Support;

use App\Models\Reservation;
use Carbon\Carbon;
use RRule\RRule;

class Occurrences
{
    /** All bookings, optionally filtered by room, overlapping [$from, $to), with series expanded. */
    public static function between(?int $roomId, Carbon $from, Carbon $to): array
    {
        $rows = Reservation::with('room')
            ->when($roomId !== null, fn ($q) => $q->where('room_id', $roomId))
            ->where('starts_at', '<', $to)
            ->where(fn ($q) => $q->whereNotNull('rrule')->orWhere('ends_at', '>', $from))
            ->get();

        $out = [];

        foreach ($rows as $r) {
            $length = (int) abs($r->starts_at->diffInSeconds($r->ends_at));
            $starts = [$r->starts_at];

            if ($r->rrule) {
                // Dates cancelled, or replaced by a child row (which may now be in another room).
                $skip = collect($r->exdates)
                    ->concat(Reservation::where('parent_id', $r->id)->pluck('original_starts_at'))
                    ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d H:i'));

                $starts = collect((new RRule($r->rrule, $r->starts_at->toDateTime()))
                    ->getOccurrencesBetween(
                        $from->copy()->subSeconds($length)->toDateTime(),
                        $to->toDateTime()
                    ))
                    ->map(fn ($d) => Carbon::instance($d))
                    ->reject(fn ($d) => $skip->contains($d->format('Y-m-d H:i'))
                        || ($r->recurrence_ends_at && $d->gt($r->recurrence_ends_at)));
            }

            foreach ($starts as $start) {
                $end = $start->copy()->addSeconds($length);

                if ($start->lt($to) && $end->gt($from)) {
                    $out[] = [
                        'reservation' => $r,
                        'start' => $start,
                        'end' => $end,
                    ];
                }
            }
        }

        return $out;
    }
}
