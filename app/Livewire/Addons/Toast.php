<?php

namespace App\Livewire\Addons;

use Livewire\Component;
use Livewire\Attributes\On;

class Toast extends Component
{

    #[On('post-created')]
    public function handleNewPost()
    {
        dd("wowowoewoe");
    }
    public function render()
    {
        return view('livewire.addons.toast');
    }
}
