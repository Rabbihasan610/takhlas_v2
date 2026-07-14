<?php
    $content = getContent('home_conditions.content', true);
    $items = getContent('home_conditions.element', false, null, true);
?>

<section class="home-section condition-strip" id="conditions">
    <div class="home-container text-center">
        <h2><?php echo e(@$content?->lang('title') ?: __('Popular Condition')); ?></h2>
        <div class="condition-pills">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(url(@$item->data_values?->url ?: '#conditions')); ?>"><?php echo e($item->lang('title')); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <a class="see-all-link" href="<?php echo e(url(@$content?->data_values?->button_url ?: '#conditions')); ?>">
            <?php echo e(@$content?->lang('button_text') ?: __('See All')); ?>

        </a>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_conditions.blade.php ENDPATH**/ ?>