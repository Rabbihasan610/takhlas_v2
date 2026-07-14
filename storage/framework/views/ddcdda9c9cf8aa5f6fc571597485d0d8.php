<?php
    $content = getContent('home_need_help.content', true);
    $items = getContent('home_need_help.element', false, null, true);
?>

<section class="home-section need-help-section">
    <div class="home-container">
        <div class="need-help-heading">
            <h2><?php echo e(@$content?->lang('title') ?: __('I need help with')); ?></h2>
            <?php if(@$content?->data_values?->button_url): ?>
                <a href="<?php echo e(url($content->data_values->button_url)); ?>"><?php echo e(@$content?->lang('button_text') ?: __('See All')); ?></a>
            <?php endif; ?>
        </div>
        <div class="need-help-grid">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="need-help-card">
                    <h3><i class="<?php echo e(@$item->data_values?->icon ?: 'fa-solid fa-file-medical'); ?>"></i> <?php echo e($item->lang('title')); ?></h3>
                    <ul>
                        <?php $__currentLoopData = preg_split('/\r\n|\r|\n/', $item->lang('items') ?: ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(trim($line)): ?> <li><?php echo e(trim($line)); ?></li> <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <a href="<?php echo e(url(@$item->data_values?->url ?: '/')); ?>">
                        <?php echo e(app()->getLocale() === 'ar' ? 'استكشف' : __('Explore')); ?> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_need_help.blade.php ENDPATH**/ ?>