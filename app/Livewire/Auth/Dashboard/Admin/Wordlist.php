<?php

namespace App\Livewire\Auth\Dashboard\Admin;

use App\Livewire\Addons\Toast;
use Livewire\Component;
use App\Models\wordlist as LioxWordlist;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\WithPagination;

class Wordlist extends Component
{

    use WithPagination;


    public $departments = [
        1 => 'CRF',
        2 => 'KAM',
        3 => 'HRM',
        4 => 'ICT',
        5 => 'DMS',
        6 => 'MCD',
        7 => 'TEN',
    ];

    public $selectedDepartment = 1;

    public $wordlist;
    public $existingRecords;
    public $searchQuery = '';
    public $perPage = 10;
    public $filter = '';
    public $priority = 1;


    #[Validate('required', message: 'Vul een woord in')]
    #[Validate('min:3', message: 'Het woord moet minimaal 3 karakters bevatten')]
    #[Validate('max:255', message: 'Het woord mag maximaal 255 karakters bevatten')]
    #[Validate('regex:/^[a-zA-Z\s]*$/', message: 'Het woord mag alleen letters bevatten')]
    #[Validate('unique:wordlist,word', message: 'Dit woord bestaat al')]
    public $word;






    public function addWord(){
        $this->validate();

        LioxWordlist::create([
            'word' => $this->word,
            'priority' => $this->priority,
            'department' => $this->departments[$this->selectedDepartment],
        ]);

        $this->word = '';
        $this->priority = 1;
        $this->dispatch('notify', title: "Success", type:"success", message:"Woord toegevoegd")->to(Toast::class);

    }




    public function render()
    {

        $query = LioxWordList::query();
        $query->where('department', $this->departments[$this->selectedDepartment]);

        if (!empty($this->searchQuery)) {
            $query->search($this->searchQuery);
        }

        $words = $query->paginate($this->perPage);

        $this->existingRecords = $query->count() > 0;

        return view('livewire.auth.dashboard.admin.wordlist', compact('words'));
    }

}
