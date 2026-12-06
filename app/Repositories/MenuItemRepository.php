<?php

declare(strict_types=1);

namespace App\Repositories;

use A17\Twill\Repositories\ModuleRepository;
use App\Models\MenuItem;
use App\Models\Room;

class MenuItemRepository extends ModuleRepository
{
    protected $relatedBrowsers = ['page'];

    public function __construct(MenuItem $model)
    {
        $this->model = $model;
    }

    public static function buildMenu(): array
    {
        $links = MenuItem::published()
            ->orderBy('position')
            ->get()
            ->map(fn(MenuItem $item) => [
                'label' => $item->title,
                'url' => $item->getRelated('page')->first()->getFullUrl(),
            ]);

        $roomsIndex = $links->search(
            fn(array $link) => str_ends_with($link['url'], '/rooms')
        );

        if ($roomsIndex !== false) {
            $rooms = Room::published()
                ->orderBy('position')
                ->get()
                ->map(fn(Room $room) => [
                    'label' => $room->title,
                    'url' => $room->getFullUrl(),
                ])
                ->all();

            $links = $links->map(function (array $link, int $index) use ($roomsIndex, $rooms) {
                if ($index === $roomsIndex) {
                    $link['items'] = $rooms;
                }

                return $link;
            });
        }

        return $links->toArray();
    }
}
