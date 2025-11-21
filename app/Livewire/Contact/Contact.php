<?php

namespace App\Livewire\Contact;

use App\Models\Information;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

class Contact extends Component
{
    public $informations;
    public $notification = "";

    #[Validate('required|string|min:3')]
    public string $name = "";
    
    #[Validate('required|email|min:3')]
    public string $email = "";
    
    #[Validate('required|string|min:12')]
    public string $message = "";

    public function mount()
    {
        $this->informations = Information::all();
    }

    public function store()
    {
        $this->validate();

        /* Send email */

        if (1 == 1) {
            $this->reset(['name', 'email', 'message']);
            $this->notification = "Votre message a été envoyé avec succès.";
        }
    }

    #[Layout('components.layouts.public')]
    public function render()
    {
        return view('livewire.contact.contact');
    }
}
