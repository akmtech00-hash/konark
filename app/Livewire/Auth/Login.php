<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();
            $this->transferGuestSessions();
            return redirect()->intended(route('code'));
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

    private function transferGuestSessions()
    {
        \App\Models\ChatSession::where('session_token', session()->getId())
            ->whereNull('user_id')
            ->update(['user_id' => Auth::id()]);
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.app', ['title' => 'Login - Konark']);
    }
}
