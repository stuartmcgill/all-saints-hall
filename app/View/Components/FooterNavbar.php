<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Repositories\MenuItemRepository;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FooterNavbar extends Component
{
    public function render(): View|Closure|string
    {
        return view('components.footer-navbar', ['links' => MenuItemRepository::buildMenu()]);
    }
}
