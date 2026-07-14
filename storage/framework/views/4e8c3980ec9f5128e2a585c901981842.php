<?php
    $menus = \App\Constants\Menu::getMenu('admin');
?>


<?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li class="sidebar--menu sidebar--dropdown <?php echo e(menuActive([$menu['url']])); ?>">
        <a href="javascript:;" class="has-arrow">
            <div class="parent-icon">
                <i class="<?php echo e($menu['icon'] ?? 'bi bi-arrow-right'); ?>"></i>
            </div>
            <div class="menu-title">
                <?php echo e(__($menu['name'])); ?>

            </div>
        </a>
        <ul>
            <?php if(isset($menu['subs'])): ?>
                <?php $__currentLoopData = $menu['subs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="<?php echo e(menuActive([$sub['url']])); ?>">
                        <a href="<?php echo e(route($sub['url'])); ?>">
                            <i class="bi bi-record-circle"></i><?php echo e(__($sub['name'])); ?>

                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </ul>
    </li>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\partials\admin-sidebar.blade.php ENDPATH**/ ?>