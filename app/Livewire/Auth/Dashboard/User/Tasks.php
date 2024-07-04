<?php

namespace App\Livewire\Auth\Dashboard\User;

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

    public $existingRecords = false;
    public $perPage = 10;
    public $searchQuery = '';
    public $filter = '';
    public $taskIdToEdit;
    public $openModal;
    public $status;



    public function setDelete($taskId)
    {
        $this->taskIdToDelete = $taskId;
    }

    public function confirmDelete()
    {
        LioxTask::find($this->taskIdToDelete)->delete();
        $this->notify('Success', 'success', 'Taak is verwijderd');
        $this->deleteModal = false;
    }

    public function updateTask()
    {
        //validate the input
        $this->validate();

        $attributes = [
            'status' => $this->status,
        ];

        LioxTask::updateOrCreate(
            ['id' => $this->taskIdToEdit], // Attributes to search for
            $attributes, // Attributes to update or create
        );

        $this->notify('Success', 'success', 'Taak is bijgewerkt');
    }


    public function render()
    {
        $this->existingRecords = LioxTask::where('assignee', auth()->user()->id)->exists();


    $query = LioxTask::query();

    if (!empty($this->searchQuery)) {
        $query->search($this->searchQuery);
    }

    if ($this->filter === 'expired') {
        $query->where('deadline', '<', now());
    } elseif ($this->filter === 'unfinished') {
        $query->where('completed', 0);
    } elseif ($this->filter === 'finished') {
        $query->where('completed', 1);
    }

    $tasks = $query->where('assignee', auth()->user()->id)->paginate($this->perPage);



    return view('livewire.auth.dashboard.user.tasks', compact('tasks'));
    }
}
