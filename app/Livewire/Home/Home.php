<?php

namespace App\Livewire\Home;

use App\Models\Content;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Home extends Component
{
    #[Layout('components.layouts.public')]
    public function render()
    {
        return view('livewire.home.home', [
            "contents" => Content::where('page_id', '=', 1)->get(),
        ]);
    }
}
