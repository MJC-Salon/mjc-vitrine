<?php

namespace App\View\Components;

use App\Models\Content;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class PublicHero extends Component
{
    public $contents;

    /**
     * Create a new component instance.
     */
    public function __construct($contents)
    {
        /* $this->contents = Content::where('page_id', '=', 1)->get(); */
        $this->contents = $contents;
        /* dd($contents); */
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.public-hero', [
            "contents" => $this->contents,
        ]);
    }
}
