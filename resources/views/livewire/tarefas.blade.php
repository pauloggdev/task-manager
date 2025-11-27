<?php

use Illuminate\Support\Str; ?>

<div>

    {{-- Cabeçalho --}}

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Tarefas</h3>
        <div>

            <!-- <input type="text" class="form-control" placeholder="Pesquisar..." wire:model="search"> -->
            @if($can['Cadastrar'])
            <button class="btn btn-primary shadow-sm" wire:click="novo">
                <i class="bi bi-plus-lg me-1"></i> Nova Tarefa
            </button>
            @endif
        </div>



    </div>


    {{-- Tabela --}}
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle mb-0 bg-white">
            <thead class="table-light">
                <tr>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Atribuido</th>
                    <th>Data finalizar</th>
                    <th>status</th>
                    <th class="text-center" style="width:150px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tarefas as $t)
                <tr>
                    <td class="fw-semibold">{{ $t['titulo'] }}</td>
                    <td>{{ $t['descricao'] }}</td>
                    <td>{{Str::title($t['user']['name']) }}</td>
                    <td>{{ date('d/m/Y H:i', strtotime($t['data_finalizada'])) }}</td>
                    <td>
                        @if($t['status'] == 'pendente')
                        <span class="badge bg-secondary">Pendente</span>
                        @elseif($t['status'] == 'andamento')
                        <span class="badge bg-warning text-dark">Andamento</span>
                        @elseif($t['status'] == 'finalizado')
                        <span class="badge bg-success">Finalizado</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($can['Editar'])

                        <button class="btn btn-sm btn-warning me-1" wire:click="editar({{ $t['id'] }})">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        @endif
                        @if($can['Deletar'])
                        <button class="btn btn-sm btn-danger" wire:click="confirmarDelete({{ $t['id'] }})">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Nenhuma tarefa encontrada.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Form --}}
    <div class="modal fade" id="modalForm" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-card-checklist me-2"></i> Tarefa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>


                <div class="modal-body">
                    @if ($errors->has('errorMessage'))
                    <div class="alert alert-danger">
                        {{ $errors->first('errorMessage') }}
                    </div>
                    @endif
                    {{-- Título --}}
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text"
                            class="form-control <?= $errors->has('tarefa.titulo') ? ' is-invalid' : '' ?>"
                            placeholder="Título"
                            wire:model.defer="tarefa.titulo">
                        @if ($errors->has('tarefa.titulo'))
                        <div class="invalid-feedback">
                            {{ $errors->first('tarefa.titulo') }}
                        </div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" wire:model="tarefa.status">
                            <option value="pendente">Pendente</option>
                            <option value="andamento">Andamento</option>
                            <option value="finalizado">Finalizado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Atribuido</label>
                        <select class="form-select <?= $errors->has('tarefa.userId') ? ' is-invalid' : '' ?>" wire:model.defer="tarefa.userId">
                            <option value="">Nenhum selecionado</option>
                            @foreach($usuarios as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('tarefa.userId'))
                        <div class="invalid-feedback">
                            {{ $errors->first('tarefa.userId') }}
                        </div>
                        @endif

                    </div>

                    {{-- Descrição --}}
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea class="form-control <?= $errors->has('tarefa.descricao') ? ' is-invalid' : '' ?>"
                            placeholder="Descrição" rows="3"
                            wire:model.defer="tarefa.descricao"></textarea>
                        @if ($errors->has('tarefa.descricao'))
                        <div class="invalid-feedback">
                            {{ $errors->first('tarefa.descricao') }}
                        </div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    @if($editId)
                    <button class="btn btn-primary shadow-sm" wire:click="atualizar">
                        <i class="bi bi-check2 me-1"></i> Atualizar
                    </button>
                    @else
                    <button class="btn btn-primary shadow-sm" wire:click="salvar">
                        <i class="bi bi-check2 me-1"></i> Salvar
                    </button>
                    @endif

                </div>
            </div>
        </div>
    </div>


    {{-- Modal Delete --}}
    <div class="modal fade" id="modalDelete" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-body text-center py-4">
                    <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-3"></i>
                    <p class="fw-semibold">Tem certeza que deseja deletar?</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn btn-danger shadow-sm" wire:click="deletar">
                            <i class="bi bi-trash-fill me-1"></i> Deletar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Script Livewire + Bootstrap --}}
    <div wire:ignore>
        <script>
            document.addEventListener('livewire:init', () => {
                const modalForm = new bootstrap.Modal(document.getElementById('modalForm'));
                const modalDelete = new bootstrap.Modal(document.getElementById('modalDelete'));

                Livewire.on('open-modal', ({
                    modal
                }) => {
                    if (modal === 'form') modalForm.show();
                    if (modal === 'delete') modalDelete.show();
                });

                Livewire.on('close-modal', () => {
                    modalForm.hide();
                    modalDelete.hide();
                });
            });
        </script>
    </div>

</div>