<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public $name;

    public $email;

    public $password;

    public $password_confirmation;

    protected $rules = [
        'name' => 'required|string',
        'email' => 'required|email:dns|unique:users,email',
        'password' => 'required|min:6|max:40|confirmed',

    ];

    public function updatedPasswordConfirmation()
    {
        if ($this->password) {
            $this->validateOnly('password');
        }
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function register()
    {
        $validated = $this->validate();
        try {
            $validated['password'] = Hash::make($validated['password']);
            User::create($validated);

            session()->flash('success', 'Registration successful. You can login now');

            $this->reset(['name', 'email', 'password', 'password_confirmation']);

            return $this->redirectRoute('login', navigate: true);

        } catch (\Exception $e) {
            session()->flash('error', 'server error'.$e->getMessage());

        }
    }

    public function render()
    {
        return view('auth.register')->layout('layouts.guest')->layoutData(['metaTitle' => 'Register']);
    }
}
