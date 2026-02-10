<?php

namespace App\Livewire\Auth;

use App\Services\ApiService;
use Livewire\Component;

class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected array $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ];

    public function register()
    {
        $this->validate();

        $response = ApiService::post('/api/register', [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
        ]);

        if ($response['success']) {
            ApiService::storeToken($response['data']['token']);

            return $this->redirectRoute('dashboard', navigate: true);
        }

        $this->addError('email', 'Registration failed. Please try again.');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
