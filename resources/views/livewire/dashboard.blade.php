<div class="container py-4">

    <div class="row g-4">

        <!-- Usuários -->
        <div class="col-md-4">
            <div class="card text-bg-primary h-100 shadow-sm">
                <div class="card-header d-flex align-items-center">
                    <i class="bi bi-people-fill me-2 fs-4"></i> Usuários
                </div>
                <div class="card-body">
                    <h3 class="card-title fw-bold">{{$qtyUsuarios}}</h3>
                    <p class="card-text">Usuários cadastrados</p>
                </div>
            </div>
        </div>

        <!-- Tarefas -->
        <div class="col-md-4">
            <div class="card text-bg-success h-100 shadow-sm">
                <div class="card-header d-flex align-items-center">
                    <i class="bi bi-list-check me-2 fs-4"></i> Tarefas
                </div>
                <div class="card-body">
                    <h3 class="card-title fw-bold">{{$qtyTarefa}}</h3>
                    <p class="card-text">Tarefas cadastradas</p>
                </div>
            </div>
        </div>

        <!-- Gráfico de tarefas -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header d-flex align-items-center">
                    <i class="bi bi-bar-chart-fill me-2 fs-4"></i> Status das Tarefas
                </div>
                <div class="card-body">
                    <canvas id="tarefasChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('tarefasChart').getContext('2d');
    const data = @json([$qtyPendente, $qtyAndamento, $qtyFinalizado]);

    const tarefasChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pendente', 'Em andamento', 'Finalizado'],
            datasets: [{
                label: 'Tarefas',
                data: data, // aqui você coloca os valores reais
                backgroundColor: ['#ffc107', '#0d6efd', '#198754'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.raw;
                        }
                    }
                }
            }
        }
    });
</script>
