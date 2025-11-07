<?php

namespace App\Livewire\Contact;

use Livewire\Component;
use Livewire\Attributes\Layout;

class Contact extends Component
{
    #[Layout('components.layouts.public')]
    public function render()
    {
        return view('livewire.contact.contact');
    }
}
