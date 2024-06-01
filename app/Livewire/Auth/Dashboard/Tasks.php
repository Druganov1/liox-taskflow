<?php

namespace App\Livewire\Auth\Dashboard;

use Livewire\Component;

class Tasks extends Component
{


    public $employees = [
        1 => 'Nawid Keshawarz',
        25 => 'Alice',
        33 => 'Bobsss',
        44 => 'Emily',
        52 => 'Michael',
        6 => 'Sophia',
        7 => 'David',
        8 => 'Olivia',
        9 => 'James',
        10 => 'Emma'
    ];

    public $deadline = null;


    public $selectedEmployee = null;

    public function render()
    {
        return view('livewire.auth.dashboard.tasks');
    }
}
