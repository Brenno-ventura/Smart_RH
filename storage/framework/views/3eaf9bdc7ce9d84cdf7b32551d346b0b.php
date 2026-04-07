<?php $__env->startSection('title', 'Funcionários'); ?>
<?php $__env->startSection('page-title', 'Funcionários'); ?>
<?php $__env->startSection('page-subtitle', 'Gerencie os colaboradores da empresa'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
        Novo funcionário
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" class="flex gap-3 items-center">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Buscar por nome ou cargo…" style="max-width:300px;">
            <button type="submit" class="btn btn-ghost btn-sm">Buscar</button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-ghost btn-sm">Limpar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>CPF</th>
                    <th>Cargo</th>
                    <th>Admissão</th>
                    <th>Ponto hoje</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $todayLog = $employee->todayLog(); ?>
                <tr>
                    <td class="font-medium"><?php echo e($employee->user->name); ?></td>
                    <td class="text-sm text-muted"><?php echo e($employee->user->email); ?></td>
                    <td class="text-mono text-sm"><?php echo e($employee->cpf); ?></td>
                    <td><?php echo e($employee->position); ?></td>
                    <td class="text-sm"><?php echo e($employee->hired_at->format('d/m/Y')); ?></td>
                    <td>
                        <?php if($todayLog): ?>
                            <span class="badge badge-<?php echo e($todayLog->statusColor()); ?>"><?php echo e($todayLog->statusLabel()); ?></span>
                        <?php else: ?>
                            <span class="badge badge-gray">Sem registro</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <div class="flex gap-2" style="justify-content:flex-end;">
                            <a href="<?php echo e(route('employees.show', $employee)); ?>" class="btn btn-ghost btn-sm">Ver</a>
                            <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="btn btn-ghost btn-sm">Editar</a>
                            <form method="POST" action="<?php echo e(route('employees.destroy', $employee)); ?>" onsubmit="return confirm('Remover <?php echo e($employee->user->name); ?>?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-danger btn-sm">Remover</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" style="text-align:center;padding:36px;color:var(--slate-400);">Nenhum funcionário encontrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($employees->hasPages()): ?>
        <div style="padding:16px 20px;border-top:1px solid var(--slate-100);">
            <?php echo e($employees->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\smart-rh\resources\views/employees/index.blade.php ENDPATH**/ ?>