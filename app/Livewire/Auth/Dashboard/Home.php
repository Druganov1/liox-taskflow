<?php

namespace App\Livewire\Auth\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Tasks as LioxTask;
use App\ShowToast;
use Livewire\Attributes\Validate;
use App\Models\User;
use App\Models\Wordlist as LioxWordlist;


class Home extends Component
{
    use ShowToast;


    public $employees;
    public $words = null;

    #[Validate('required', message: 'Selecteer een afdeling')]
    public $dept;

    public $location = 'NIJ';
    public $taskClass = 'HT';

    #[Validate('required', message: 'Kies een deadline')]
    #[Validate('date', message: 'Geen geldige datum')]
    public $taskDeadline = null;

    public $selectedEmployee = null;

    #[Validate('required', message: 'Vul type taak in')]
    #[Validate('string', message: 'Geen geldinge invoer')]
    public $taskType = null;

    #[Validate('required', message: 'Vul een beschrijving in')]
    #[Validate('string', message: 'Geen geldinge invoer')]
    public $taskDescription = null;







    public function createTask(){
    //validate the input
    $this->validate();

    //transform the date to the correct format
    $formattedDeadline = \Carbon\Carbon::parse($this->taskDeadline)->toDateTimeString();

    LioxTask::create([
        'deadline' => $formattedDeadline,
        'assignee' => $this->selectedEmployee,
        'type' => $this->taskType,
        'description' => $this->taskDescription,
        'created_by' => auth()->user()->id,
        'department' => $this->dept,
        'office_location' => $this->location,
        'class' => $this->taskClass,
    ]);


    $this->taskDeadline = null;
    $this->taskType = null;
    $this->taskDescription = null;


    $this->notify("Success", "success", "Taak is aangemaakt");



    }


    public $tasksToday, $tasksThisWeek, $totalTasks = 0;

    public function mount()
    {

        $this->employees = User::pluck('name', 'id')->toArray();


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

    // public function updatedSelectedEmployee()
    // {
    //     $this->dept = User::find($this->selectedEmployee)->department ?? null;
    //     $this->words = LioxWordlist::where('department', $this->dept)->pluck('word', 'id')->toArray();

    //  }

    public function render()
    {
        $this->words = LioxWordlist::where('department', $this->dept)->pluck('word', 'id')->toArray();
        $this->employees = User::where('department', $this->dept)
            ->where('office_location', $this->location)
            ->pluck('name', 'id')
            ->toArray();
        return view('livewire.auth.dashboard.home');
    }
}
