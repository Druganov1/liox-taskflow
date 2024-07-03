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
use App\ShowToast;
use App\Models\User;
use App\Models\Wordlist as LioxWordlist;

class Tasks extends Component
{
    use WithPagination;
    use ShowToast;


    public $dept;

    public $employees;
    public $words;


    public $departments = [
        'CRF',
        'KAM',
        'HRM',
        'ICT',
        'MCD',
        'TEN',
        'PRJ',
    ];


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

    #[Validate('required', message: 'Kies een prioriteit')]
    public $taskPriority = 0;


    public $existingRecords = false;
    public $perPage = 10;
    public $searchQuery = '';

    #[Validate('required', message: 'Kies een vestiging')]
    public $location = 'NIJ';

    public $filter = '';
    public $deleteModal;

    public $taskIdToDelete;
    public $edit = false;



    public function setDelete($taskId)
    {
        $this->taskIdToDelete = $taskId;
    }

    public function confirmDelete()
    {
        LioxTask::find($this->taskIdToDelete)->delete();
        $this->notify("Success", "success", "Taak is verwijderd");
        $this->deleteModal = false;

    }

    public function createTask(){

    //validate the input
$this->validate();

    $formattedDeadline = \Carbon\Carbon::parse($this->taskDeadline)->toDateTimeString();

    LioxTask::create([
        'deadline' => $formattedDeadline,
        'assignee' => $this->selectedEmployee,
        'description' => $this->taskDescription,
        'priority' => $this->taskPriority,
        'created_by' => auth()->user()->id,
        'type' => $this->taskType,
        'department' => $this->dept
    ]);


    $this->taskDeadline = null;
    $this->taskType = null;
    $this->taskDescription = null;
    if(!$this->existingRecords){
        $this->existingRecords = true;}

    $this->notify("Success", "success", "Taak is aangemaakt");



    }



    public function mount()
    {


        $this->dept = request()->route('department');


        if (!in_array($this->dept, $this->departments)) {
            abort(404);
            return;
        }

        $this->words = LioxWordlist::where('department', $this->dept)->pluck('word', 'id')->toArray();


        $this->existingRecords = LioxTask::where('department', $this->dept)->exists();
    }


    public function render()
    {
        $this->employees = User::where('department', $this->dept)->where('office_location', $this->location)->pluck('name', 'id')->toArray();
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
