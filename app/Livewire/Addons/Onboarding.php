<?php

namespace App\Livewire\Addons;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\ErrorSuppress;
use App\Livewire\Addons\ShowsToast;
use App\ShowToast;

class Onboarding extends Component
{

    use ShowToast;


    public $modalOpen;
    public $departments = [
        'CRF' => 'Customer Relationship Management & Finance (CRF)',
        'KAM' => 'Kwaliteit & Managementsystemen (KAM)',
        'HRM' => 'Human Resource Management (HRM)',
        'ICT' => 'Informatie & Communicatietechnologie (ICT)',
        'MCD' => 'Marketing Communicatie & Design (MCD)',
        'TEN' => 'Liox tenders (TEN)',
    ];

    public $locations = [
        'NIJ' => 'Nijmegen (Hoofdkantoor)',
        'HAR' => 'Harderwijk',
        'MAA' => 'Maastricht',
        'ROE' => 'Roermond',

    ];

    public $department = 'init';
    public $location = 'init';

    public function mount(){
        $this->modalOpen = true;
    }

    public function finishOnboarding(){

        $user = Auth::user();


        /** @disregard Silence the update error, since it does work fine but its not recognized by intelliphense*/
        $user->update([
            'department' => $this->department,
            'office_location' => $this->location,
            'setup_completed' => true,

        ]);
        $this->modalOpen = false;



        $this->showToast('Opgeslagen', 'success', 'Je instellingen zijn opgeslagen!');


    }


    public function render()
    {
        return view('livewire.addons.onboarding');
    }
}
