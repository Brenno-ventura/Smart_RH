<?php $__env->startSection('title', $employee->user->name); ?>
<?php $__env->startSection('page-title', $employee->user->name); ?>
<?php $__env->startSection('page-subtitle', $employee->position . ' · desde ' . $employee->hired_at->format('d/m/Y')); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="btn btn-ghost btn-sm">Editar</a>
    <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-ghost btn-sm">← Voltar</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $wh = intdiv($workedThisMonth, 60); $wm = $workedThisMonth % 60;
    $oh = intdiv(abs($overtimeThisMonth), 60); $om = abs($overtimeThisMonth) % 60;
?>

<div class="grid-2" style="margin-bottom:24px;">
    <div class="card">
        <div class="card-body">
            <div class="text-xs text-muted" style="margin-bottom:12px;text-transform:uppercase;letter-spacing:.05em;">Informações</div>
            <table style="font-size:14px;width:100%;">
                <tr><td style="color:var(--slate-400);padding:6px 0;width:40%;">E-mail</td><td><?php echo e($employee->user->email); ?></td></tr>
                <tr><td style="color:var(--slate-400);padding:6px 0;">CPF</td><td class="text-mono"><?php echo e($employee->cpf); ?></td></tr>
                <tr><td style="color:var(--slate-400);padding:6px 0;">Endereço</td><td><?php echo e($employee->address); ?></td></tr>
                <tr><td style="color:var(--slate-400);padding:6px 0;">Admissão</td><td><?php echo e($employee->hired_at->format('d/m/Y')); ?></td></tr>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="text-xs text-muted" style="margin-bottom:12px;text-transform:uppercase;letter-spacing:.05em;"><?php echo e(now()->format('F Y')); ?></div>
            <div class="grid-2" style="gap:12px;">
                <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                    <div class="text-xs text-muted">Horas trabalhadas</div>
                    <div class="font-semibold" style="font-size:20px;margin-top:4px;"><?php echo e($wh); ?>h <?php echo e(str_pad($wm, 2, '0', STR_PAD_LEFT)); ?>m</div>
                </div>
                <div style="background:var(--slate-50);border-radius:8px;padding:14px;">
                    <div class="text-xs text-muted">Horas extras</div>
                    <div class="font-semibold <?php echo e($overtimeThisMonth >= 0 ? 'text-success' : 'text-danger'); ?>" style="font-size:20px;margin-top:4px;">
                        <?php echo e($overtimeThisMonth >= 0 ? '+' : '-'); ?><?php echo e($oh); ?>h<?php echo e(str_pad($om, 2, '0', STR_PAD_LEFT)); ?>m
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Histórico de registros</span>
    </div>
    <?php if($recentLogs->isEmpty()): ?>
        <div class="card-body" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum registro encontrado.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Data</th><th>Entrada</th><th>Saída almoço</th><th>Retorno</th><th>Saída</th><th>Trabalhado</th><th>Extras</th><th>Status</th>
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
                        <td><span class="badge badge-<?php echo e($log->statusColor()); ?>"><?php echo e($log->statusLabel()); ?></span></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-rh\resources\views/employees/show.blade.php ENDPATH**/ ?>