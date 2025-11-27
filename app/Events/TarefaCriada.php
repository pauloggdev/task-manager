<?php

namespace App\Events;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\Tarefa;

class TarefaCriada implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $tarefa;

    public function __construct(Tarefa $tarefa)
    {
        $this->tarefa = $tarefa;
    }

    public function broadcastOn()
    {
        return new Channel('tarefas');
    }

    public function broadcastAs()
    {
        return 'tarefa.criada';
    }
}
