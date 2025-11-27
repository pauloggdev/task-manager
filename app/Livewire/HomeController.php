<?php

namespace App\Livewire;

use App\Models\Task;
use App\Models\User;
use Livewire\Component;

class HomeController extends Component
{
    public function render()
    {
        $data['qtyTarefa'] = Task::count();
        $data['qtyUsuarios'] = User::count();
        $data['qtyPendente'] = Task::where('status', 'pendente')->count();
        $data['qtyAndamento'] = Task::where('status', 'andamento')->count();
        $data['qtyFinalizado'] = Task::where('status', 'finalizado')->count();
        return view('livewire.dashboard', $data);
    }
}
