<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SignupForm extends Component
{
    public $step = 1;

    // Form fields
    public $email, $password, $password_confirmation;
    public $name;

    protected $rules = [
        1 => [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ],
        2 => [
            'name' => 'required|string|max:255',
            // 'phone' => 'nullable|string|max:20',
        ],
    ];

    public function nextStep()
    {
        $this->validate($this->rules[$this->step]);
        $this->step++;
    }

    public function previousStep()
    {
        $this->step--;
    }

public function register()
{
    $this->validate(array_merge($this->rules[1], $this->rules[2]));

    try {
        DB::beginTransaction();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            // 'phone' => $this->phone,
        ]);

        // You can add other related database operations here
        // e.g., creating user profile, settings, etc.

        DB::commit();

        session()->flash('success', 'Account created successfully! 🎉');
        return redirect()->route('login');

    } catch (\Exception $e) {
        DB::rollBack();

        // Optional: log error or show friendly message
        session()->flash('error', 'Something went wrong! Please try again.');
        // Optionally, you can dump the error for debugging
        // dd($e->getMessage());
    }
}

    public function render()
    {
        return view('livewire.signup-form')->layout('layouts.app');
    }
}
