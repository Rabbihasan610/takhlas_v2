<?php
    $content = getContent('home_help_choice.content', true);
    $items = getContent('home_help_choice.element', false, null, true);
?>

<section class="home-section help-choice-section">
    <div class="home-container">
        <div class="section-head with-ruler">
            <div>
                <span class="vertical-label"><?php echo e(@$content?->lang('label') ?: __('Services')); ?></span>
                <h2><?php echo nl2br(e(@$content?->lang('title') ?: __('What Would You Like Help With?'))); ?></h2>
            </div>
        </div>
        <div class="help-card-grid">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="help-card tone-<?php echo e(@$item->data_values?->tone ?: 'purple'); ?>">
                    <div class="help-icon"><i class="<?php echo e(@$item->data_values?->icon); ?>"></i></div>
                    <h3><?php echo e($item->lang('title')); ?></h3>
                    <p><?php echo e($item->lang('description')); ?></p>
                    <a href="<?php echo e(url(@$item->data_values?->url ?: '/')); ?>">
                        <?php echo e(@$content?->lang('button_text') ?: __('Explore')); ?> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_help_choice.blade.php ENDPATH**/ ?>