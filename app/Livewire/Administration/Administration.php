<?php

namespace App\Livewire\Administration;

use Livewire\Component;
use Livewire\Attributes\Layout;

class Administration extends Component
{
    #[Layout('components.layouts.public')]
    public function render()
    {
        return view('livewire.administration.administration');
    }
}
