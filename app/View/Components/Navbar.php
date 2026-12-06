<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Repositories\MenuItemRepository;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navbar extends Component
{
    public function render(): View|Closure|string
    {
        return view('components.navbar', ['links' => MenuItemRepository::buildMenu()]);
    }
}
