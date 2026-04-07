<?php $__env->startSection('title', 'Registros de Ponto'); ?>
<?php $__env->startSection('page-title', 'Registros de Ponto'); ?>
<?php $__env->startSection('page-subtitle', 'Visualize e edite todos os registros da equipe'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('work-logs.export.csv', request()->query())); ?>" class="btn btn-ghost btn-sm">
        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
        CSV
    </a>
    <a href="<?php echo e(route('work-logs.export.pdf', request()->query())); ?>" class="btn btn-ghost btn-sm">PDF</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" class="flex gap-3 items-center flex-wrap">
            <select name="employee_id" style="width:200px;">
                <option value="">Todos os funcionários</option>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($emp->id); ?>" <?php echo e(request('employee_id') == $emp->id ? 'selected' : ''); ?>><?php echo e($emp->user->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" style="width:160px;">
            <span class="text-muted text-sm">até</span>
            <input type="date" name="date_to"   value="<?php echo e(request('date_to')); ?>"   style="width:160px;">
            <select name="status" style="width:160px;">
                <option value="">Todos status</option>
                <option value="complete"   <?php echo e(request('status') == 'complete'   ? 'selected' : ''); ?>>Concluídos</option>
                <option value="incomplete" <?php echo e(request('status') == 'incomplete' ? 'selected' : ''); ?>>Em andamento</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
            <?php if(request()->anyFilled(['employee_id','date_from','date_to','status'])): ?>
                <a href="<?php echo e(route('work-logs.index')); ?>" class="btn btn-ghost btn-sm">Limpar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Funcionário</th>
                    <th>Data</th>
                    <th>Entrada</th>
                    <th>Saída almoço</th>
                    <th>Retorno</th>
                    <th>Saída final</th>
                    <th>Trabalhado</th>
                    <th>Extras</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-medium"><?php echo e($log->employee->user->name); ?></td>
                    <td class="text-mono"><?php echo e($log->date->format('d/m/Y')); ?></td>
                    <td class="text-mono"><?php echo e($log->clock_in?->format('H:i')  ?? '—'); ?></td>
                    <td class="text-mono"><?php echo e($log->lunch_out?->format('H:i') ?? '—'); ?></td>
                    <td class="text-mono"><?php echo e($log->lunch_in?->format('H:i')  ?? '—'); ?></td>
                    <td class="text-mono"><?php echo e($log->clock_out?->format('H:i') ?? '—'); ?></td>
                    <td class="text-mono font-medium"><?php echo e($log->workedHuman()); ?></td>
                    <td class="text-mono <?php echo e($log->overtime_minutes >= 0 ? 'text-success' : 'text-danger'); ?>">
                        <?php echo e($log->isComplete() ? $log->overtimeHuman() : '—'); ?>

                    </td>
                    <td><span class="badge badge-<?php echo e($log->statusColor()); ?>"><?php echo e($log->statusLabel()); ?></span></td>
                    <td>
                        <button class="btn btn-ghost btn-sm" onclick="openEditModal(
                            <?php echo e($log->id); ?>,
                            '<?php echo e($log->clock_in?->format('H:i')  ?? ''); ?>',
                            '<?php echo e($log->lunch_out?->format('H:i') ?? ''); ?>',
                            '<?php echo e($log->lunch_in?->format('H:i')  ?? ''); ?>',
                            '<?php echo e($log->clock_out?->format('H:i') ?? ''); ?>'
                        )">Editar</button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="10" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum registro encontrado.</td></tr>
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


<div id="edit-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:50;align-items:center;justify-content:center;">
    <div class="card" style="width:440px;max-width:90vw;">
        <div class="card-header">
            <span class="card-title">Editar registro</span>
            <button onclick="closeEditModal()" class="btn btn-ghost btn-sm">✕</button>
        </div>
        <div class="card-body">
            <form id="edit-form" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Entrada</label>
                        <input type="time" name="clock_in" id="edit-clock-in">
                    </div>
                    <div class="form-group">
                        <label>Saída almoço</label>
                        <input type="time" name="lunch_out" id="edit-lunch-out">
                    </div>
                    <div class="form-group">
                        <label>Retorno almoço</label>
                        <input type="time" name="lunch_in" id="edit-lunch-in">
                    </div>
                    <div class="form-group">
                        <label>Saída final</label>
                        <input type="time" name="clock_out" id="edit-clock-out">
                    </div>
                </div>
                <div class="flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-ghost">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-rh\resources\views/work-logs/index.blade.php ENDPATH**/ ?>