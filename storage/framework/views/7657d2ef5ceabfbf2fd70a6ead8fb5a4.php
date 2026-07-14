<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'columns' => [],
    'datas' => [],
    'actions' => [],
    'imageFields' => [],
    'emptyMessage' => 'No data found.',
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'columns' => [],
    'datas' => [],
    'actions' => [],
    'imageFields' => [],
    'emptyMessage' => 'No data found.',
]); ?>
<?php foreach (array_filter(([
    'columns' => [],
    'datas' => [],
    'actions' => [],
    'imageFields' => [],
    'emptyMessage' => 'No data found.',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive table-responsive--md">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <?php if($imageFields): ?>
                            <?php $__currentLoopData = $imageFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imageField): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th><?php echo e(__(Str::title(str_replace('_', ' ', $imageField['field'])))); ?></th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                        <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th><?php echo e(__(Str::title(str_replace('_', ' ', $col)))); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!empty($actions)): ?>
                            <th><?php echo app('translator')->get('Actions'); ?></th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <?php if($imageFields): ?>
                                <?php $__currentLoopData = $imageFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imageField): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <td>
                                        <div class="avatar avatar--sm">
                                            <img src="<?php echo e(getImage(getFilePath($imageField['path']) . '/' . $item->{$imageField['field']})); ?>" alt="Image">
                                        </div>
                                    </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>

                            <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td><?php echo e(data_get($item, $col)); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if(!empty($actions)): ?>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $url = is_callable($action['route']) ? $action['route']($item) : $action['route'];
                                                    $label = $action['label'] ?? 'Action';
                                                    $icon = $action['icon'] ?? 'bi-gear';
                                                    $method = $action['method'] ?? 'link';
                                                    $confirm = $action['confirm'] ?? null;
                                                ?>

                                                <li>
                                                    <?php if($method === 'button'): ?>
                                                        <button class="dropdown-item confirmationBtn"
                                                            data-question="<?php echo e(__($confirm ?? 'Are you sure?')); ?>"
                                                            data-action="<?php echo e($url); ?>">
                                                            <i class="bi <?php echo e($icon); ?> me-1"></i> <?php echo e(__($label)); ?>

                                                        </button>
                                                    <?php else: ?>
                                                        <a class="dropdown-item" href="<?php echo e($url); ?>">
                                                            <i class="bi <?php echo e($icon); ?> me-1"></i> <?php echo e(__($label)); ?>

                                                        </a>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(count($columns) + (count($imageFields) ? 1 : 0) + (!empty($actions) ? 1 : 0)); ?>"
                                class="text-center text-muted py-4">
                                <?php echo e(__($emptyMessage)); ?>

                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if($datas instanceof \Illuminate\Pagination\LengthAwarePaginator && $datas->hasPages()): ?>
        <div class="card-footer">
            <?php echo e(paginateLinks($datas)); ?>

        </div>
    <?php endif; ?>
</div>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\data-table.blade.php ENDPATH**/ ?>