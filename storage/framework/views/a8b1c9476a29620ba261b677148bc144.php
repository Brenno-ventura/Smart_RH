<?php $__env->startSection('title', 'Meu Histórico'); ?>
<?php $__env->startSection('page-title', 'Meu Histórico'); ?>
<?php $__env->startSection('page-subtitle', 'Todos os seus registros de ponto'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Entrada</th>
                    <th>Saída almoço</th>
                    <th>Retorno</th>
                    <th>Saída final</th>
                    <th>Trabalhado</th>
                    <th>Extras</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum registro encontrado ainda.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($logs->hasPages()): ?>
        <div style="padding:16px 20px;border-top:1px solid var(--slate-100);">
            <?php echo e($logs->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-rh\resources\views/work-logs/history.blade.php ENDPATH**/ ?>