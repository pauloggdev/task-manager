<?php

namespace App\Livewire\Usuarios;

use App\Models\Permission;
use App\Models\Task;
use App\Models\User;
use App\Models\UserPermissions;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Illuminate\Support\Str;

class UsuarioController extends Component
{
    public $usuarios = [];
    
    public $can = [
        'Visualizar' => false,
        'Cadastrar' => false,
        'Editar' => false,
        'Deletar' => false,
    ];
    public $permissoes = [];
    // public $permissoes = [
    //     'Visualizar' => true,
    //     'Cadastrar' => false,
    //     'Editar' => false,
    //     'Deletar' => false,
    // ];
    public $usuario = [
        'name' => '',
        'email' => '',
        'telefone' => '',
        'funcao' => 'super_admin',
        'permission_ids' => [],
    ];
    public $editId;
    public $deleteId;
    public $errorMessage;


    public function render()
    {
        $this->can = [
            'Visualizar' => Auth::user()->permissions->contains('descricao', 'Visualizar'),
            'Cadastrar' => Auth::user()->permissions->contains('descricao', 'Cadastrar'),
            'Editar' => Auth::user()->permissions->contains('descricao', 'Editar'),
            'Deletar' => Auth::user()->permissions->contains('descricao', 'Deletar'),
        ];

        $this->usuarios = User::with(['permissions'])->get();
        return view('livewire.usuarios');
    }
    public function mount()
    {
        $this->permissoes = Permission::pluck('descricao', 'id')->toArray();



        // $user = auth()->user();
        // $this->permissoes['cadastrar'] = $user->can('cadastrar-tarefa');
        // $this->permissoes['Visualizar'] = $user->can('cadastrar-tarefa');
        // $this->permissoes['editar'] = $user->can('editar-tarefa');
        // $this->permissoes['deletar'] = $user->can('deletar-tarefa');


    }

    public function salvar()
    {
        if (!isset($this->usuario['funcao'])) $this->usuario['funcao'] = 'super_admin';

        $mensagem = [
            'usuario.name.required' => 'campo obrigatório',
            'usuario.email.required' => 'campo obrigatório',
            'usuario.telefone.required' => 'campo obrigatório',
            'usuario.password.required' => 'campo obrigatório',
            'usuario.password_confirm.required' => 'campo obrigatório',
        ];
        $this->validate([
            'usuario.name' => ['required'],
            'usuario.email' => ['required'],
            'usuario.telefone' => ['required'],
            'usuario.password' => ['required'],
            'usuario.password_confirm' => ['required'],
        ], $mensagem);

        if (!isset($this->usuario['permission_ids']) || count($this->usuario['permission_ids']) <= 0) {
            $this->addError('errorMessage', 'Seleciona pelo menos uma permissão');
            return;
        }
        $usuario = User::where('email', $this->usuario['email'])
            ->first();
        if ($usuario) {
            $this->addError('errorMessage', 'Usuário já cadastrado no sistema');
            return;
        }
        if ($this->usuario['password'] != $this->usuario['password_confirm']) {
            $this->addError('usuario.password', 'senha não coincide');
            $this->addError('usuario.password_confirm', 'senha não coincide');
            return;
        }
        $user = User::create([
            'uuid' => Str::uuid(),
            'name' => $this->usuario['name'],
            'email' => $this->usuario['email'],
            'telefone' => $this->usuario['telefone'],
            'funcao' => $this->usuario['funcao'],
            'password' => Hash::make($this->usuario['password']),
            'created_at' => Carbon::now()
        ]);

        foreach ($this->usuario['permission_ids'] as $permission_id) {
            UserPermissions::create(['user_id' => $user->id, 'permission_id' => $permission_id]);
        }

        $this->reset(['usuario.name', 'usuario.email', 'usuario.telefone', 'usuario.funcao', 'usuario.permission_ids', 'editId', 'errorMessage']);
        $this->dispatch('close-modal');
    }

    public function editar($id)
    {
        $usuario = User::with(['permissions'])->where('id', $id)->first();
        $this->usuario['name'] = $usuario['name'];
        $this->usuario['email'] = $usuario['email'];
        $this->usuario['telefone'] = $usuario['telefone'];
        $this->usuario['password'] = null;
        $this->usuario['password_confirm'] = null;
        $this->usuario['funcao'] = $usuario['funcao'];
        $this->usuario['permission_ids'] = $usuario['permissions']->pluck('id')->toArray();
        $this->editId = $id;
        $this->dispatch('open-modal', modal: 'form');
    }
    public function atualizar()
    {
        $mensagem = [
            'usuario.name.required' => 'campo obrigatório',
            'usuario.email.required' => 'campo obrigatório',
            'usuario.telefone.required' => 'campo obrigatório',
        ];
        $this->validate([
            'usuario.name' => ['required'],
            'usuario.email' => ['required'],
            'usuario.telefone' => ['required'],
        ], $mensagem);

        $usuario = User::where('id', '!=', $this->editId)
            ->where('email', $this->usuario['email'])
            ->first();

        if ($usuario) {
            $this->addError('errorMessage', 'Usuário já cadastrado no sistema');
            return;
        }

        if (!isset($this->usuario['permission_ids']) || count($this->usuario['permission_ids']) <= 0) {
            $this->addError('errorMessage', 'Seleciona pelo menos uma permissão');
            return;
        }

        if (isset($this->usuario['password']) && !isset($this->usuario['password_confirm'])) {
            $this->addError('usuario.password_confirm', 'campo obrigatório');
            return;
        }
        if (!isset($this->usuario['password']) && isset($this->usuario['password_confirm'])) {
            $this->addError('usuario.password', 'campo obrigatório');
            return;
        }

        if (isset($this->usuario['password']) && isset($this->usuario['password_confirm'])) {
            if ($this->usuario['password'] != $this->usuario['password_confirm']) {
                $this->addError('usuario.password', 'senha não coincide');
                $this->addError('usuario.password_confirm', 'senha não coincide');
                return;
            }
            User::where('id', $this->editId)->update([
                'password' => Hash::make($this->usuario['password']),
                'updated_at' => Carbon::now(),
            ]);
        }

        User::where('id', $this->editId)->update([
            'name' => $this->usuario['name'],
            'email' => $this->usuario['email'],
            'telefone' => $this->usuario['telefone'],
            'funcao' => $this->usuario['funcao'],
            'updated_at' => Carbon::now(),
        ]);

        UserPermissions::where('user_id', $this->editId)->delete();
        foreach ($this->usuario['permission_ids'] as $permission_id) {
            UserPermissions::create(['user_id' => $this->editId, 'permission_id' => $permission_id]);
        }

        $this->reset(['usuario.name', 'usuario.email', 'usuario.telefone', 'usuario.funcao', 'usuario.permission_ids', 'editId', 'errorMessage']);
        $this->dispatch('close-modal');
    }

    public function confirmarDelete($id)
    {
        $this->deleteId = $id;
        $this->dispatch('open-modal', modal: 'delete');
    }

    public function deletar()
    {
        User::where('id', $this->deleteId)->delete();
        $this->deleteId = null;
        $this->dispatch('close-modal');
    }
    public function novo()
    {
        $this->usuario['permission_ids'] = [2];
        $this->reset(['usuario.name', 'usuario.email', 'usuario.telefone', 'usuario.funcao', 'editId', 'errorMessage']);
        $this->dispatch('open-modal', modal: 'form'); // abre modal
    }
}
