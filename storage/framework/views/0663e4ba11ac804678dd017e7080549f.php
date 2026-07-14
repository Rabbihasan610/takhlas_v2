<?php
    $content = getContent('home_recovery_programs.content', true);
    $items = getContent('home_recovery_programs.element', false, null, true);
?>

<section class="home-section recovery-programs-section">
    <div class="home-container">
        <h2><?php echo e(@$content?->lang('title') ?: __('Recovery Programs')); ?></h2>
        <div class="program-timeline">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article>
                    <span><?php echo e(@$item->data_values?->number); ?></span>
                    <h3><?php echo e($item->lang('title')); ?></h3>
                    <p><?php echo e($item->lang('description')); ?></p>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_recovery_programs.blade.php ENDPATH**/ ?>