<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public function register()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $this->transferGuestSessions();

        return redirect()->route('code');
    }

    private function transferGuestSessions()
    {
        \App\Models\ChatSession::where('session_token', session()->getId())
            ->whereNull('user_id')
            ->update(['user_id' => Auth::id()]);
    }

    public function render()
    {
        return view('livewire.auth.register')->layout('layouts.app', ['title' => 'Register - Konark']);
    }
}
