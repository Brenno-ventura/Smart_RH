<?php $__env->startSection('title', 'Meu Dashboard'); ?>
<?php $__env->startSection('page-title', 'Olá, ' . auth()->user()->name); ?>
<?php $__env->startSection('page-subtitle', now()->format('l, d \d\e F \d\e Y')); ?>

<?php $__env->startSection('content'); ?>

<?php
    $steps = [
        ['field' => 'clock_in',  'label' => "Entrada"],
        ['field' => 'lunch_out', 'label' => "Saída almoço"],
        ['field' => 'lunch_in',  'label' => "Retorno"],
        ['field' => 'clock_out', 'label' => "Saída final"],
    ];
    $nextAction = $todayLog?->nextAction();
?>

<div class="grid-2" style="gap:24px;margin-bottom:24px;">

    
    <div class="clock-widget">
        <div class="current-time" id="live-clock">--:--:--</div>
        <div class="current-date"><?php echo e(now()->format('d/m/Y')); ?></div>

        
        <div class="timeline">
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $value = $todayLog?->{$step['field']};
                $isDone = $value !== null;
                $isCurrent = !$isDone && ($nextAction === $step['field']);
                $cls = $isDone ? 'done' : ($isCurrent ? 'current' : '');
            ?>
            <div class="timeline-step <?php echo e($cls); ?>" id="step-<?php echo e($i); ?>">
                <div class="step-dot" id="step-dot-<?php echo e($i); ?>"><?php echo e($isDone ? '✓' : ($i + 1)); ?></div>
                <div class="step-label"><?php echo e($step['label']); ?></div>
                <div class="step-time" id="step-time-<?php echo e($i); ?>">
                    <?php echo e($value ? $value->format('H:i') : ''); ?>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php if($todayLog?->isComplete()): ?>
            <button class="btn next-btn" disabled>Jornada concluída ✓</button>
        <?php else: ?>
            <?php $label = $todayLog ? $todayLog->nextActionLabel() : 'Registrar entrada'; ?>
            <button id="clock-btn" data-label="<?php echo e($label); ?>" class="btn next-btn">
                <?php echo e($label); ?>

            </button>
        <?php endif; ?>
    </div>

    
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-body">
                <div class="flex items-center justify-between mb-4">
                    <span class="font-medium">Status hoje</span>
                    <span id="status-badge" class="badge badge-<?php echo e($todayLog?->statusColor() ?? 'gray'); ?>">
                        <?php echo e($todayLog?->statusLabel() ?? 'Sem registro'); ?>

                    </span>
                </div>
                <div class="grid-2" style="gap:12px;">
                    <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                        <div class="text-xs text-muted">Trabalhado hoje</div>
                        <div class="font-semibold" style="font-size:20px;margin-top:4px;" id="worked-today">
                            <?php echo e($todayLog?->workedHuman() ?? '—'); ?>

                        </div>
                    </div>
                    <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                        <div class="text-xs text-muted">Horas extras hoje</div>
                        <div class="font-semibold <?php echo e(($todayLog?->overtime_minutes ?? 0) >= 0 ? 'text-success' : 'text-danger'); ?>" style="font-size:20px;margin-top:4px;">
                            <?php echo e($todayLog?->isComplete() ? $todayLog->overtimeHuman() : '—'); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="text-xs text-muted" style="margin-bottom:8px;text-transform:uppercase;letter-spacing:.05em;"><?php echo e(now()->format('F Y')); ?></div>
                <div class="grid-2" style="gap:12px;">
                    <?php
                        $wh = intdiv($workedThisMonth, 60);
                        $wm = $workedThisMonth % 60;
                        $oh = intdiv(abs($overtimeThisMonth), 60);
                        $om = abs($overtimeThisMonth) % 60;
                    ?>
                    <div>
                        <div class="text-xs text-muted">Horas no mês</div>
                        <div class="font-semibold" style="font-size:18px;margin-top:4px;"><?php echo e($wh); ?>h <?php echo e(str_pad($wm, 2, '0', STR_PAD_LEFT)); ?>m</div>
                    </div>
                    <div>
                        <div class="text-xs text-muted">Extras no mês</div>
                        <div class="font-semibold <?php echo e($overtimeThisMonth >= 0 ? 'text-success' : 'text-danger'); ?>" style="font-size:18px;margin-top:4px;">
                            <?php echo e($overtimeThisMonth >= 0 ? '+' : '-'); ?><?php echo e($oh); ?>h<?php echo e(str_pad($om, 2, '0', STR_PAD_LEFT)); ?>m
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header">
        <span class="card-title">Histórico recente</span>
        <a href="<?php echo e(route('work-log.history')); ?>" class="btn btn-ghost btn-sm">Ver tudo</a>
    </div>
    <?php if($recentLogs->isEmpty()): ?>
        <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">
            Nenhum registro encontrado ainda.
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Entrada</th>
                        <th>Saída almoço</th>
                        <th>Retorno</th>
                        <th>Saída</th>
                        <th>Trabalhado</th>
                        <th>Extras</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="font-medium"><?php echo e($log->date->format('d/m/Y')); ?></td>
                        <td class="text-mono"><?php echo e($log->clock_in?->format('H:i')  ?? '—'); ?></td>
                        <td class="text-mono"><?php echo e($log->lunch_out?->format('H:i') ?? '—'); ?></td>
                        <td class="text-mono"><?php echo e($log->lunch_in?->format('H:i')  ?? '—'); ?></td>
                        <td class="text-mono"><?php echo e($log->clock_out?->format('H:i') ?? '—'); ?></td>
                        <td class="text-mono font-medium"><?php echo e($log->workedHuman()); ?></td>
                        <td class="text-mono <?php echo e($log->overtime_minutes >= 0 ? 'text-success' : 'text-danger'); ?>">
                            <?php echo e($log->isComplete() ? $log->overtimeHuman() : '—'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>


<div class="card" style="margin-top: 24px;">
    <div class="card-header">
        <span class="card-title">Minha Produtividade Recente (Horas Trabalhadas)</span>
    </div>
    <div class="card-body">
        <canvas id="employeeChart" width="400" height="120"></canvas>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('employeeChart').getContext('2d');
        const logs = <?php echo json_encode($recentLogs->reverse()->values(), 15, 512) ?>;

        const labels = logs.map(l => {
            const date = new Date(l.date);
            return date.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' });
        });

        const dataHours = logs.map(l => l.worked_minutes ? (l.worked_minutes / 60).toFixed(1) : 0);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Horas Trabalhadas',
                    data: dataHours,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.2)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Horas' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-rh\resources\views/dashboard/employee.blade.php ENDPATH**/ ?>