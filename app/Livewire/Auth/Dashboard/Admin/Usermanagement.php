<?php

namespace App\Livewire\Auth\Dashboard\Admin;


use App\ShowToast;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class Usermanagement extends Component
{

    use WithPagination;
    use ShowToast;


    public $perPage = 10;
    public $searchQuery = '';
    public $filter = '';
    public $userIdToEdit;
    public $openModal;
    public $selectedRoles = ['user'];
    public $department;
    public $deleteModal;
    public $office_location;

    public $roleLabels = [
        'admin' => 'Beheerder',
        'user' => 'Gebruiker',
        'editor' => 'Management',
    ];


    public function updateEmployee(){
        $attributes = [
            'department' => $this->department,
            'office_location' => $this->office_location,
        ];
        $user = User::find($this->userIdToEdit);
        $user->update($attributes);
        $user->syncRoles($this->selectedRoles);
        $this->openModal = false;

        $this->notify('Success', 'success', 'Gebruiker is bijgewerkt');

    }


    public function confirmDelete(){

        $user = User::find($this->userIdToEdit);
        $user->delete();
        $this->deleteModal = false;
        $this->notify('Success', 'success', 'Gebruiker is verwijderd');
    }

    public function render()
    {



        $query = User::query();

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

        $users = $query->paginate($this->perPage);
        return view('livewire.auth.dashboard.admin.usermanagement', compact('users'));
    }
}
