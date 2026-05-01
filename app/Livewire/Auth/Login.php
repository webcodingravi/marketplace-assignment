<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email;

    public $password;

    public $remember_me = false;

    protected $rules = [
        'email' => 'required',
        'password' => 'required',
    ];

    public function mount()
    {
        if (Auth::check()) {

            return $this->redirectRoute('admin.dashboard');

        }
    }

    public function login()
    {
        $validated = $this->validate();
        try {
            if (Auth::attempt($validated, $this->remember_me)) {
                session()->regenerate();

                return $this->redirectRoute('admin.dashboard');
            } else {
                session()->flash('error', 'Email or Password Not matched');
            }
            $this->reset(['password', 'remember_me']);

        } catch (\Exception $e) {
            session()->flash('error', 'server error'.$e->getMessage());

        }
    }

    public function render()
    {
        return view('auth.login')->layout('layouts.guest')->layoutData(['metaTitle' => 'Login']);
    }
}
