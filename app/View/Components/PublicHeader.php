<?php

namespace App\View\Components;

use App\Models\Page;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;

class PublicHeader extends Component
{
    public Collection $pages;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->pages = Page::whereNot('title', '=', 'rgpd')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.public-header');
    }
}
