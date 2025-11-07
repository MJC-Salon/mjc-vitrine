<?php

namespace App\Livewire\History;

use Livewire\Component;
use Livewire\Attributes\Layout;

class History extends Component
{
    #[Layout('components.layouts.public')]
    public function render()
    {
        return view('livewire.history.history');
    }
}
