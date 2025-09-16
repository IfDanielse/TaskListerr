<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LoginForm extends Component
{
    public $email, $password;
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->flash('success', 'Welcome back! 🎉');
            return redirect()->intended('/dashboard'); // adjust your dashboard route
        } else {
            session()->flash('error', 'Invalid email or password 😅');
        }
    }

    public function render()
    {
        return view('livewire.login-form')->layout('layouts.blank');
    }
}
