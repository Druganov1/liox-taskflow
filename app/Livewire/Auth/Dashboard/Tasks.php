<?php

namespace App\Livewire\Auth\Dashboard;

use App\Livewire\Addons\Toast;
use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Tasks as LioxTask;
use Carbon\Carbon;
use Livewire\WithPagination;
use App\Livewire\Auth\Dashboard\Home;
use App\Livewire\Dashboard;

class Tasks extends Component
{
    use WithPagination;

    public $dept;

    public $employees = [
        5 => 'Nawid Keshawarz',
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

    #[Validate('required', message: 'Kies een deadline')]
    #[Validate('date', message: 'Geen geldige datum')]
    public $taskDeadline = null;

    #[Validate('required', message: 'Selecteer een medewerker')]
    public $selectedEmployee = null;

    #[Validate('required', message: 'Vul type taak in')]
    #[Validate('string', message: 'Geen geldinge invoer')]
    public $taskType = null;

    #[Validate('required', message: 'Vul een beschrijving in')]
    #[Validate('string', message: 'Geen geldinge invoer')]
    public $taskDescription = null;

    #[Validate('required', message: 'Kies een prioriteit')]
    public $taskPriority = 0;


    public $existingRecords = false;
    public $perPage = 10;
    public $searchQuery = '';

    public $filter = '';



    public function createTask(){
    //validate the input
    $this->validate();

    //transform the date to the correct format
    $taskDeadline = Carbon::createFromFormat('d-m-Y', $this->taskDeadline)->format('Y-m-d');

    LioxTask::create([
        'deadline' => $taskDeadline,
        'assignee' => $this->selectedEmployee,
        'type' => $this->taskType,
        'description' => $this->taskDescription,
        'priority' => $this->taskPriority,
        'created_by' => auth()->user()->id,
        'department' => $this->dept
    ]);


    $this->taskDeadline = null;
    $this->taskType = null;
    $this->taskDescription = null;

    $this->dispatch('notify', title: "Success", type:"success", message:"Taak is aangemaakt")->to(Toast::class);



    }

    public function mount()
    {


        $this->dept = request()->route('department');

        $this->existingRecords = LioxTask::where('department', $this->dept)->exists();
    }


    public function render()
    {
        $query = LioxTask::query();

        if (!empty($this->searchQuery)) {
            $query->search($this->searchQuery);
        }

        if ($this->filter === 'expired') {
            $query->where('deadline', '<', now());
        } elseif ($this->filter === 'unfinished') {
            $query->where('completed',  0);
        } elseif ($this->filter === 'finished') {
            $query->where('completed', 1);
        }

        $tasks = $query->where('department', $this->dept)->paginate($this->perPage);
        return view('livewire.auth.dashboard.tasks', compact('tasks'));
    }
}
