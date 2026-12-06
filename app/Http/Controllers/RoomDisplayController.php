<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Room;
use App\Repositories\RoomRepository;
use Illuminate\Contracts\View\View;

class RoomDisplayController extends Controller
{
    public function show(string $slug, RoomRepository $roomRepository): View
    {
        /** @var Room $room */
        $room = $roomRepository->forSlug($slug);
        abort_if($room === null, 404);

        return view('site.room', ['item' => $room]);
    }
}
