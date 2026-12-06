<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\MenuItem;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FooterNavbar extends Component
{
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $menuItems = MenuItem::published()
            ->orderBy('position')
            ->get();

        $links = $menuItems->map(function (MenuItem $item) {
            $page = $item->getRelated('page')->first();
            $url = $page->getFullUrl();

            return [
                'label' => $item->title,
                'url' => $url,
            ];
        });

        return view('components.footer-navbar', ['links' => $links]);
    }
}
