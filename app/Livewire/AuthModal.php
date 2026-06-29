<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class AuthModal extends Component
{
    public string $mode = 'login'; // 'login' or 'register'
    public bool $show = false;

    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $remember = false;

    protected $listeners = ['open-auth-modal' => 'openModal'];

    public function openModal($mode = 'login')
    {
        $this->mode = $mode;
        $this->show = true;
        $this->resetValidation();
    }

    public function closeModal()
    {
        $this->show = false;
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'remember']);
        $this->resetValidation();
    }

    public function switchMode($mode)
    {
        $this->mode = $mode;
        $this->resetValidation();
    }

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();
            $this->transferGuestSessions();
            $this->closeModal();
            $this->dispatch('auth-success');
            return redirect(request()->header('Referer') ?? route('code')); // Reload to update UI
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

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
        $this->closeModal();
        $this->dispatch('auth-success');
        return redirect(request()->header('Referer') ?? route('code')); // Reload to update UI
    }

    private function transferGuestSessions()
    {
        \App\Models\ChatSession::where('session_token', session()->getId())
            ->whereNull('user_id')
            ->update(['user_id' => Auth::id()]);
    }

    public function render()
    {
        return view('livewire.auth-modal');
    }
}
