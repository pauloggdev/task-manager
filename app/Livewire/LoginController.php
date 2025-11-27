<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LoginController extends Component
{


    public array $user = [
        'email' => '',
        'password' => '',
    ];
    public function render()
    {
        return view('livewire.login')->layout('components.layouts.login');
    }
    public function login()
    {
        $mensagem = [
            'user.email.required' => 'campo obrigatório',
            'user.password.required' => 'campo obrigatório',
        ];
        $this->validate([
            'user.email' => ['required'],
            'user.password' => ['required']
        ], $mensagem);
        if (Auth::attempt($this->user)) {
            session()->regenerate();
            return redirect()->route('dashboard');
        }
        $this->addError('errorMessage', 'Credenciais inválidas.');
    }
}
