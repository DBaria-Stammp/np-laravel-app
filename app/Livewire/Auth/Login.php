<?php

namespace App\Livewire\Auth;

use App\Services\ApiService;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected array $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        $response = ApiService::post('/api/login', [
            'email' => $this->email,
            'password' => $this->password,
        ]);
        // dd($response);
        if ($response['success']) {
            ApiService::storeToken($response['data']['token']);
            // dd($response);
            return $this->redirectRoute('dashboard', navigate: true);
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
