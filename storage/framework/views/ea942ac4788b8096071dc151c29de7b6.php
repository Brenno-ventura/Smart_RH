<?php $__env->startSection('title', 'Dashboard Gestor'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-subtitle', 'Visão geral da equipe — ' . now()->format('d \d\e F \d\e Y')); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
        Novo funcionário
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="metrics-grid">
    <div class="metric-card indigo">
        <div class="metric-label">Total de funcionários</div>
        <div class="metric-value"><?php echo e($totalEmployees); ?></div>
        <div class="metric-sub">cadastrados no sistema</div>
    </div>
    <div class="metric-card emerald">
        <div class="metric-label">Presentes hoje</div>
        <div class="metric-value"><?php echo e($presentCount); ?></div>
        <div class="metric-sub">com ponto registrado</div>
    </div>
    <div class="metric-card amber">
        <div class="metric-label">Horas extras hoje</div>
        <div class="metric-value">
            <?php $h = intdiv(abs($overtimeMinutesToday), 60); $m = abs($overtimeMinutesToday) % 60; ?>
            <?php echo e($h); ?>h <?php echo e(str_pad($m, 2, '0', STR_PAD_LEFT)); ?>m
        </div>
        <div class="metric-sub">jornadas concluídas</div>
    </div>
    <div class="metric-card red">
        <div class="metric-label">Sem registro</div>
        <div class="metric-value"><?php echo e($totalEmployees - $presentCount); ?></div>
        <div class="metric-sub">funcionários hoje</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 24px;">
    
    <div class="card">
        <div class="card-header">
            <span class="card-title">Presença da Equipe (Hoje)</span>
        </div>
        <div class="card-body" style="display: flex; justify-content: center; height: 260px;">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header">
            <span class="card-title">Top 5 Funcionários (Horas no Mês)</span>
        </div>
        <div class="card-body" style="height: 260px;">
            <canvas id="topEmployeesChart"></canvas>
        </div>
    </div>
</div>

<div class="grid-2">

    
    <div class="card">
        <div class="card-header">
            <span class="card-title">Registros de hoje</span>
            <a href="<?php echo e(route('work-logs.index')); ?>" class="btn btn-ghost btn-sm">Ver todos</a>
        </div>
        <?php if($todayLogs->isEmpty()): ?>
            <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">
                Nenhum registro hoje ainda.
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Funcionário</th>
                            <th>Entrada</th>
                            <th>Trabalhado</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $todayLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="font-medium"><?php echo e($log->employee->user->name); ?></td>
                            <td class="text-mono"><?php echo e($log->clock_in?->format('H:i') ?? '—'); ?></td>
                            <td class="text-mono"><?php echo e($log->workedHuman()); ?></td>
                            <td><span class="badge badge-<?php echo e($log->statusColor()); ?>"><?php echo e($log->statusLabel()); ?></span></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="card">
        <div class="card-header">
            <span class="card-title">Horas no mês — <?php echo e(now()->format('F')); ?></span>
        </div>
        <?php if($topEmployees->isEmpty()): ?>
            <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum dado disponível.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Funcionário</th>
                            <th>Cargo</th>
                            <th>Trabalhado</th>
                            <th>Extras</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $topEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $wh = intdiv($row['worked_minutes'], 60);
                            $wm = $row['worked_minutes'] % 60;
                            $ot = $row['overtime'];
                            $oh = intdiv(abs($ot), 60);
                            $om = abs($ot) % 60;
                        ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('employees.show', $row['employee'])); ?>" style="color:var(--indigo-600);text-decoration:none;font-weight:500;">
                                    <?php echo e($row['employee']->user->name); ?>

                                </a>
                            </td>
                            <td class="text-sm text-muted"><?php echo e($row['employee']->position); ?></td>
                            <td class="text-mono"><?php echo e($wh); ?>h <?php echo e(str_pad($wm, 2, '0', STR_PAD_LEFT)); ?>m</td>
                            <td class="text-mono <?php echo e($ot >= 0 ? 'text-success' : 'text-danger'); ?>">
                                <?php echo e($ot >= 0 ? '+' : '-'); ?><?php echo e($oh); ?>h<?php echo e(str_pad($om, 2, '0', STR_PAD_LEFT)); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dados globais de cores Chart.js para Dark Mode
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.05)';

        // 1. Gráfico de Presença (Doughnut)
        const total = <?php echo e($totalEmployees); ?>;
        const present = <?php echo e($presentCount); ?>;
        const absent = total - present;

        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attendanceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Presentes', 'Ausentes'],
                datasets: [{
                    data: [present, absent],
                    backgroundColor: ['#10b981', '#f87171'],
                    borderColor: ['#059669', '#ef4444'],
                    borderWidth: 1,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // 2. Gráfico do Top 5 Funcionários (Bar)
        const topEmployees = <?php echo json_encode($topEmployees, 15, 512) ?>;
        const topLabels = topEmployees.map(item => item.employee.user.name);
        // Converter minutos para horas completas
        const topHours = topEmployees.map(item => item.worked_minutes ? (item.worked_minutes / 60).toFixed(1) : 0);

        const topCtx = document.getElementById('topEmployeesChart').getContext('2d');
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: topLabels,
                datasets: [{
                    label: 'Horas Trabalhadas',
                    data: topHours,
                    backgroundColor: 'rgba(99, 102, 241, 0.7)',
                    borderColor: '#4f46e5',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-rh\resources\views/dashboard/manager.blade.php ENDPATH**/ ?>