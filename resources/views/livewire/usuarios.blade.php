<div>

    {{-- Cabeçalho --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Usuários</h3>
        @if($can['Cadastrar'])
        <button class="btn btn-primary shadow-sm" wire:click="novo">
            <i class="bi bi-plus-lg me-1"></i> Novo Usuário
        </button>
        @endif
    </div>

    {{-- Tabela --}}
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle mb-0 bg-white">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Função</th>
                    <th>Permissões</th>
                    <th class="text-center" style="width:150px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $u)
                <tr>
                    <td class="fw-semibold">{{ $u['name'] }}</td>
                    <td>{{ $u['email'] }}</td>
                    <td>{{ $u['telefone'] }}</td>
                    <td>{{ ucfirst($u['funcao']) }}</td>
                    <td>
                        @foreach($u['permissions'] as $key=> $p)
                        <span class="badge bg-info text-dark me-1">{{ $p->descricao }}</span>
                        @endforeach
                    </td>
                    <td class="text-center">
                        @if($can['Visualizar'])
                        <button class="btn btn-sm btn-warning me-1" wire:click="editar({{ $u['id'] }})">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        @endif
                        @if($can['Deletar'])
                        <button class="btn btn-sm btn-danger" wire:click="confirmarDelete({{ $u['id'] }})">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Nenhum usuário cadastrado.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Form --}}
    <div class="modal fade" id="modalForm" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i> Usuário</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->has('errorMessage'))
                    <div class="alert alert-danger">
                        {{ $errors->first('errorMessage') }}
                    </div>
                    @endif
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nome</label>
                            <input type="text" class="form-control <?= $errors->has('usuario.name') ? ' is-invalid' : '' ?>" wire:model.defer="usuario.name" placeholder="Nome">
                            @if ($errors->has('usuario.name'))
                            <div class="invalid-feedback">
                                {{ $errors->first('usuario.name') }}
                            </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control <?= $errors->has('usuario.email') ? ' is-invalid' : '' ?>" wire:model.defer="usuario.email" placeholder="Email">
                            @if ($errors->has('usuario.email'))
                            <div class="invalid-feedback">
                                {{ $errors->first('usuario.email') }}
                            </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Telefone</label>
                            <input type="text" class="form-control <?= $errors->has('usuario.telefone') ? ' is-invalid' : '' ?>" wire:model.defer="usuario.telefone" placeholder="Telefone">
                            @if ($errors->has('usuario.telefone'))
                            <div class="invalid-feedback">
                                {{ $errors->first('usuario.telefone') }}
                            </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Função</label>
                            <select class="form-select" wire:model.defer="usuario.funcao">
                                <option value="super_admin">Super Admin</option>
                                <option value="operador">Operador</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Senha</label>
                            <input type="password" class="form-control <?= $errors->has('usuario.password') ? ' is-invalid' : '' ?>" wire:model.defer="usuario.password">
                            @if ($errors->has('usuario.password'))
                            <div class="invalid-feedback">
                                {{ $errors->first('usuario.password') }}
                            </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirmar senha</label>
                            <input type="password" class="form-control <?= $errors->has('usuario.password_confirm') ? ' is-invalid' : '' ?>" wire:model.defer="usuario.password_confirm">
                            @if ($errors->has('usuario.password_confirm'))
                            <div class="invalid-feedback">
                                {{ $errors->first('usuario.password_confirm') }}
                            </div>
                            @endif
                        </div>

                        <div class="col-12">
                            <h4 class="form-label">Permissões</h4>

                            @foreach($permissoes as $key => $p)
                            <div class="form-check form-check-inline">
                                <input
                                    class="form-check-input"
                                    id="perm_{{ $key }}"
                                    type="checkbox"
                                    wire:model="usuario.permission_ids"
                                    value="{{ $key }}">
                                <label class="form-check-label" for="perm_{{ $key }}">
                                    {{ $p }}
                                </label>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                <div class="modal-footer mt-3">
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
                    <p class="fw-semibold">Tem certeza que deseja deletar este usuário?</p>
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
            function setupModals() {
                const modalFormEl = document.getElementById('modalForm');
                const modalDeleteEl = document.getElementById('modalDelete');

                window.modalForm = modalFormEl ? new bootstrap.Modal(modalFormEl) : null;
                window.modalDelete = modalDeleteEl ? new bootstrap.Modal(modalDeleteEl) : null;
            }

            document.addEventListener('DOMContentLoaded', () => {
                setupModals();

                Livewire.on('open-modal', ({
                    modal
                }) => {
                    if (modal === 'form' && window.modalForm) window.modalForm.show();
                    if (modal === 'delete' && window.modalDelete) window.modalDelete.show();
                });

                Livewire.on('close-modal', () => {
                    if (window.modalForm) window.modalForm.hide();
                    if (window.modalDelete) window.modalDelete.hide();
                });

                // Recria modais depois de cada update do Livewire
                Livewire.hook('message.processed', (message, component) => {
                    setupModals();
                });
            });
        </script>
    </div>


</div>