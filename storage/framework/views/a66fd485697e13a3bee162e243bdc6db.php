<?php
    $content = getContent('home_how_it_works.content', true);
    $items = getContent('home_how_it_works.element', false, null, true);
?>

<section class="home-section works-section">
    <div class="home-container text-center">
        <h2><?php echo e(@$content?->lang('title') ?: __('How Takhlas Works')); ?></h2>
        <p class="section-subtitle"><?php echo e(@$content?->lang('sub_title')); ?></p>
        <div class="works-grid">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article>
                    <i class="<?php echo e(@$item->data_values?->icon); ?>"></i>
                    <h3><?php echo e($item->lang('title')); ?></h3>
                    <p><?php echo e($item->lang('description')); ?></p>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_how_it_works.blade.php ENDPATH**/ ?>