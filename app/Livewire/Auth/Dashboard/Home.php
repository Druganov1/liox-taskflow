<?php

namespace App\Livewire\Auth\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Tasks as LioxTask;


class Home extends Component
{


    public $tasksToday, $tasksThisWeek, $totalTasks = 0;

    public function mount()
    {
        $this->loadTasks();
    }

    public function loadTasks()
    {
        $this->tasksToday = LioxTask::whereDate('deadline', Carbon::today())
                            ->where('completed', false)
                            ->count();

        $this->tasksThisWeek = LioxTask::whereBetween('deadline', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                            ->where('completed', false)
                            ->count();

        $this->totalTasks = LioxTask::where('completed', false)->count();
    }

    public function render()
    {
        return view('livewire.auth.dashboard.home');
    }
}
