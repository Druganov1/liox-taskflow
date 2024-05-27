<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{

    public $email;
    public $password;
    public $logintext;


    public function render()
    {
        return view('livewire.auth.login');
    }

    public function attemptLogin()
    {
        $credentials = [
            'email' => $this->email,
            'password' => $this->password,
        ];

        if (Auth::attempt($credentials)) {
            return redirect('/');
        } else {
            // if unsuccessful, show error message
            $this->logintext = 'Invalid email or password';
        }


    }
}
