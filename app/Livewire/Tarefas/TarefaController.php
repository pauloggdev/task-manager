<?php

namespace App\Livewire\Tarefas;

use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Str;

class TarefaController extends Component
{
    public $tarefas = [];
    public $usuarios = [];
    public $can = [
        'Visualizar' => false,
        'Cadastrar' => false,
        'Editar' => false,
        'Deletar' => false,
        'super_admin' => false,
    ];
    public $tarefa = [
        'userId' => null,
        'titulo' => '',
        'descricao' => '',
        'status' => 'pendente'
    ];
    public $editId;
    public $deleteId;
    public $errorMessage;


    public $permissoes = [
        'cadastrar' => false,
        'editar' => false,
        'deletar' => false,
    ];
    public function render()
    {
        $this->can = [
            'Visualizar' => Auth::user()->permissions->contains('descricao', 'Visualizar'),
            'Cadastrar' => Auth::user()->permissions->contains('descricao', 'Cadastrar'),
            'Editar' => Auth::user()->permissions->contains('descricao', 'Editar'),
            'Deletar' => Auth::user()->permissions->contains('descricao', 'Deletar'),
            'super_admin' => Auth::user()->funcao === 'super_admin',
        ];
        $this->tarefas = Task::with('user')->get();
        return view('livewire.tarefas');
    }
    public function mount()
    {
        $this->usuarios = User::get();


        /**
        $user = auth()->user();

        // Exemplo: definir permissões baseado no usuário
        $this->permissoes['cadastrar'] = $user->can('cadastrar-tarefa');
        $this->permissoes['editar'] = $user->can('editar-tarefa');
        $this->permissoes['deletar'] = $user->can('deletar-tarefa');
         */

        $this->permissoes['cadastrar'] = false;
        $this->permissoes['editar'] = true;
    }

    public function salvar()
    {
        if (!isset($this->tarefa['status'])) $this->tarefa['status'] = 'pendente';
        $mensagem = [
            'tarefa.titulo.required' => 'campo obrigatório',
            'tarefa.descricao.required' => 'campo obrigatório',
            'tarefa.status.required' => 'campo obrigatório',
            'tarefa.userId.required' => 'campo obrigatório',
        ];
        $this->validate([
            'tarefa.titulo' => ['required'],
            'tarefa.descricao' => ['required'],
            'tarefa.status' => ['required'],
            'tarefa.userId' => ['required'],
        ], $mensagem);

        $tarefa = Task::where('titulo', $this->tarefa['titulo'])
            ->where('descricao', $this->tarefa['descricao'])
            ->where('status', $this->tarefa['status'])
            ->where('user_id', $this->tarefa['userId'])
            ->first();
        if ($tarefa) {
            $this->addError('errorMessage', 'Tarefa já cadastrado no sistema');
            return;
        }
        Task::create([
            'uuid' => Str::uuid(),
            'titulo' => $this->tarefa['titulo'],
            'descricao' => $this->tarefa['descricao'],
            'status' => $this->tarefa['status'],
            'user_id' => $this->tarefa['userId'],
            'created_at' => Carbon::now(),
            'data_finalizada' => Carbon::now()->addHour(24),
        ]);
        $this->reset(['tarefa.titulo', 'tarefa.descricao', 'tarefa.status', 'tarefa.userId', 'editId', 'errorMessage']);
        $this->dispatch('close-modal');




        // $tarefa = Tarefa::create([
        //     'titulo' => 'teste',
        //     'descricao' => 'teste',
        //     'created_at' => Carbon::now(),
        //     'updated_at' => Carbon::now(),
        // ]);
        // broadcast(new TarefaCriada($tarefa))->toOthers();

        // $this->dispatch('tarefaCriada', $tarefa);
        // $this->emit('tarefaCriada', $tarefa); // Atualiza apenas este usuário


        // $this->errorMessage = "Título não é permitido!";
        // $this->validate([
        //     'titulo' => 'required|min:3',
        //     'descricao' => 'required|min:5',
        // ]);

        // if ($this->editId) {
        //     foreach ($this->tarefas as &$t) {
        //         if ($t['id'] == $this->editId) {
        //             $t['titulo'] = $this->titulo;
        //             $t['descricao'] = $this->descricao;
        //         }
        //     }
        // } else {
        //     $this->tarefas[] = [
        //         'id' => rand(100, 999),
        //         'titulo' => $this->titulo,
        //         'descricao' => $this->descricao
        //     ];
        // }

        // $this->reset(['titulo', 'descricao', 'editId', 'errorMessage']);
        // $this->dispatch('close-modal');
    }

    public function editar($id)
    {
        $tarefa = collect($this->tarefas)->firstWhere('id', $id);
        $this->tarefa['titulo'] = $tarefa['titulo'];
        $this->tarefa['descricao'] = $tarefa['descricao'];
        $this->tarefa['status'] = $tarefa['status'];
        $this->tarefa['userId'] = $tarefa['user_id'];
        $this->tarefa['user_id'] = $tarefa['user_id'];
        $this->editId = $id;

        $this->dispatch('open-modal', modal: 'form');
    }
    public function atualizar()
    {
        $mensagem = [
            'tarefa.titulo.required' => 'campo obrigatório',
            'tarefa.descricao.required' => 'campo obrigatório',
            'tarefa.status.required' => 'campo obrigatório',
            'tarefa.userId.required' => 'campo obrigatório'
        ];
        $this->validate([
            'tarefa.titulo' => ['required'],
            'tarefa.descricao' => ['required'],
            'tarefa.status' => ['required'],
            'tarefa.userId' => ['required'],
        ], $mensagem);

        $tarefa = Task::where('id', '!=', $this->editId)
            ->where('titulo', $this->tarefa['titulo'])->where('descricao', $this->tarefa['descricao'])
            ->where('status', $this->tarefa['status'])
            ->where('user_id', $this->tarefa['userId'])
            ->first();

        if ($tarefa) {
            $this->addError('errorMessage', 'Tarefa já cadastrado no sistema');
            return;
        }
        Task::where('id', $this->editId)->update([
            'titulo' => $this->tarefa['titulo'],
            'descricao' => $this->tarefa['descricao'],
            'status' => $this->tarefa['status'],
            'user_id' => $this->tarefa['userId'],
            'updated_at' => Carbon::now(),
        ]);
        $this->reset(['tarefa.titulo', 'tarefa.descricao', 'tarefa.status', 'tarefa.userId', 'editId', 'errorMessage']);
        $this->dispatch('close-modal');
    }

    public function confirmarDelete($id)
    {
        $this->deleteId = $id;
        $this->dispatch('open-modal', modal: 'delete');
    }

    public function deletar()
    {
        Task::where('id', $this->deleteId)->delete();
        $this->deleteId = null;
        $this->dispatch('close-modal');
    }
    public function novo()
    {
        $this->reset(['tarefa.titulo', 'tarefa.descricao', 'tarefa.status', 'tarefa.userId', 'editId', 'errorMessage']);
        $this->dispatch('open-modal', modal: 'form'); // abre modal
    }
}
