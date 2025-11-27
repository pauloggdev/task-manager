<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #212529;
            position: fixed;
            padding-top: 25px;
            transition: 0.3s;
        }

        .sidebar h4 {
            font-weight: 600;
            color: #fff;
            margin-left: 15px;
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 20px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 6px;
            transition: .2s;
        }

        .sidebar .nav-link:hover {
            background: #343a40;
            color: #fff;
        }

        .sidebar .nav-link.active {
            background: #0d6efd;
            color: white;
        }

        /* Main content */
        .content {
            margin-left: 260px;
            padding: 0;
        }

        /* Topbar */
        .topbar {
            height: 60px;
            background: #fff;
            padding: 0 25px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            box-shadow: 0px 2px 4px rgba(0,0,0,0.08);
        }

        /* Notification Icon */
        .notif-icon {
            position: relative;
            cursor: pointer;
        }

        .notif-icon .badge {
            position: absolute;
            top: -4px;
            right: -6px;
            font-size: .65rem;
        }

        /* Logout button */
        .logout-btn {
            color: #fff;
            position: absolute;
            bottom: 25px;
            left: 20px;
            padding: 10px 20px;
            border-radius: 6px;
            background: #dc3545;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            gap: 8px;
            align-items: center;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background: #c82333;
        }
          .error{
      border: 1px solid red;
    }
    .isInvalid{
        color: red;
    }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <h4>Menu</h4>

        <ul class="nav flex-column mt-4">

         <li class="nav-item mb-2">
                <a href="/"
                   class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="/tarefas"
                   class="nav-link {{ request()->is('tarefas') ? 'active' : '' }}">
                    <i class="bi bi-list-check"></i> Tarefas
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/usuarios"
                   class="nav-link {{ request()->is('usuarios') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Usuários
                </a>
            </li>

        </ul>

        <!-- Logout -->
        <a href="/logout" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i> Sair
        </a>
    </aside>

    <!-- Main Content -->
    <div class="content">

        <!-- Topbar -->
        <div class="topbar">

            <!-- Notificação -->
            <div class="notif-icon me-3">
                <i class="bi bi-bell-fill fs-4 text-primary"></i>
                <span class="badge bg-danger">3</span>
            </div>

        </div>

        <!-- Conteúdo da página -->
        <div class="container py-4">
            {{ $slot }}
        </div>
    </div>

    @stack('scripts')
    @livewireScripts
    <script>
    document.addEventListener('livewire:load', function () {
        window.Echo.channel('tarefas')
            .listen('.tarefa.criada', (e) => {
                // Mostrar notificação
                alert(`Nova tarefa criada: ${e.tarefa.titulo}`);

                // Atualizar tabela via Livewire
                Livewire.emit('atualizarTarefas');
            });
    });
    </script>
</body>
</html>
