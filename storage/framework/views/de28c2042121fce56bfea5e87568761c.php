<?php
    $content = getContent('home_consultations.content', true);
    $items = getContent('home_consultations.element', false, null, true);
?>

<section class="home-section consultation-cards-section">
    <div class="home-container">
        <div class="section-head stacked-head">
            <h2><?php echo nl2br(e(@$content?->lang('title') ?: __('Professional Consultation'))); ?></h2>
        </div>
        <div class="consultation-card-grid">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="consultation-card">
                    <i class="<?php echo e(@$item->data_values?->icon); ?>"></i>
                    <h3><?php echo e($item->lang('title')); ?></h3>
                    <p><?php echo e($item->lang('description')); ?></p>
                    <a href="<?php echo e(url(@$item->data_values?->url ?: '/')); ?>"><?php echo e(@$content?->lang('button_text') ?: __('Book Now')); ?></a>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_consultations.blade.php ENDPATH**/ ?>