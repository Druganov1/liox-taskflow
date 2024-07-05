<?php

namespace App\Livewire\Auth\Dashboard\Admin;

use App\Livewire\Addons\Toast;
use Livewire\Component;
use App\Models\wordlist as LioxWordlist;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\WithPagination;
use App\ShowToast;

class Wordlist extends Component
{

    use WithPagination;
    use ShowToast;


    public $departments = [
        1 => 'CRF',
        2 => 'KAM',
        3 => 'HRM',
        4 => 'ICT',
        5 => 'DMS',
        6 => 'MCD',
        7 => 'TEN',
        8 => 'PRJ',

    ];

    public $selectedDepartment = 1;

    public $wordlist;
    public $existingRecords;
    public $searchQuery = '';
    public $perPage = 10;
    public $filter = '';
    public $priority = 1;
    public $linkedTasks = null;
    public $wordIdToDelete = null;
    public $ShowDeleteModal = false;
    public $type = 'new';
    public $edit_id = null;


    #[Validate('required', message: 'Vul een woord in')]
    #[Validate('min:3', message: 'Het woord moet minimaal 3 karakters bevatten')]
    #[Validate('max:255', message: 'Het woord mag maximaal 255 karakters bevatten')]
    #[Validate('regex:/^[a-zA-Z\s]*$/', message: 'Het woord mag alleen letters bevatten')]
    public $word;



    public function setDelete($wordId)
    {

        $this->wordIdToDelete = $wordId;


        $word = LioxWordlist::find($wordId);
        $this->linkedTasks = $word->tasks()->count();
        $this->ShowDeleteModal = true;
    }

    public function confirmDelete()
    {
        $word = LioxWordlist::find($this->wordIdToDelete)->delete();

        $this->notify("Success", "success", "Woord is verwijderd");
        $this->ShowDeleteModal = false;

    }




    public function addWord(){
        $this->validate();

        $rules = [
            'word' => 'unique:wordlist,word',
        ];

        if ($this->type == 'edit') {
            $rules['word'] .= ',' . $this->edit_id;
        }

        $messages = [
            'word.unique' => 'Dit woord bestaat al',
        ];

        $this->validateOnly('word', $rules, $messages);

        if ($this->type == 'edit') {
            $word = LioxWordlist::find($this->edit_id);
            $word->update([
                'word' => $this->word,
                'priority' => $this->priority,
            ]);

            $this->notify('Success', 'success', 'Woord is aangepast');
            $this->word = '';
            $this->priority = 1;
            return;
        }

        LioxWordlist::create([
            'word' => $this->word,
            'priority' => $this->priority,
            'department' => $this->departments[$this->selectedDepartment],
        ]);

        $this->word = '';
        $this->priority = 1;
        $this->notify('Success', 'success', 'Woord is toegevoegd');

    }




    public function render()
    {

        $query = LioxWordList::query();
        $query->where('department', $this->departments[$this->selectedDepartment]);

        $list = LioxWordList::where('department', $this->departments[$this->selectedDepartment]);

        if (!empty($this->searchQuery)) {
            $query->search($this->searchQuery);
        }

        $words = $query->paginate($this->perPage);

        $this->existingRecords = $list->count() > 0;
        return view('livewire.auth.dashboard.admin.wordlist', compact('words'));
    }

}
