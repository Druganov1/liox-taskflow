<?php

namespace App\Livewire\Auth\Dashboard;

use Livewire\Component;
use Livewire\Attributes\On;


class Home extends Component
{


    #[On('post-created')]
    public function handleNewPost()
    {
        dd("wowowoewoe");
    }

    public function render()
    {
        return view('livewire.auth.dashboard.home');
    }
}
