<?php

namespace App\Livewire;

use Livewire\Component; // Importa o componente do Livewire
use App\Models\User; // Importa a model de usuários 
use Illuminate\Support\Facades\Hash; // Importa a funcionalidade que criptografa as senhas

class CadastroUsuario extends Component
{
    // Propriedades ligadas aos campos do formulário
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    protected $messages = [
        'name.required' => 'O campo é obrigatório.',
        'name.min' => 'No mínimo 3 caracteres',
        'email.required' => 'O campo é obrigatório.',
        'email.email' => 'É necessário atender ao formato email.',
        'email.regex' => 'O valor informado não atende ao formato esperado. Verifique e tente novamente.',
        'email.unique' => 'O email informado já está sendo utilizado.',
        'password.required' => 'O campo é obrigatório.',
        'password.min' => 'No mínimo 8 caracteres',
        'password.confirmed' => 'O campo não é idêntico.',
        'password_confirmation.required' => 'O campo é obrigatório.',
    ];

    public $success = ''; // Armazena a mensagem de confirmação

    // Executado quando uma propriedade é atualizada
    public function updated($property)
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => [
                'required',
                'email:rfc',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'unique:users,email',
            ],
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ];

        

        $this->validateOnly($property, $rules);
    }

    // Executado quando o formulário é enviado
    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|min:3',
            'email' => [
                'required',
                'email:rfc',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'unique:users,email',
            ],
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $this->success = 'Usuário cadastrado com sucesso!';

        $this->reset([
            'name',
            'email',
            'password',
            'password_confirmation'
        ]);
    }

    public function render()
    {
        return view('livewire.cadastro-usuario');
    }
}
