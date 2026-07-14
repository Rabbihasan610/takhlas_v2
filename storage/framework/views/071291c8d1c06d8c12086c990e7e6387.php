<?php
    $content = getContent('home_why_choose.content', true);
    $items = getContent('home_why_choose.element', false, null, true);
    $image = @$content?->data_values?->image
        ? getImage('assets/images/frontend/home_why_choose/' . $content->data_values->image, '650x560')
        : asset('assets/web/images/home/why-choose-doctor.png');
?>

<section class="home-section why-choose-section">
    <div class="home-container why-choose-grid">
        <div class="why-choose-image"><img src="<?php echo e($image); ?>" alt="<?php echo e(@$content?->lang('image_alt') ?: __('Why choose Takhlas')); ?>"></div>
        <div class="why-choose-content">
            <h2><?php echo nl2br(e(@$content?->lang('title') ?: __('Why Choose Takhlas?'))); ?></h2>
            <div class="why-choose-list">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><i class="fa-solid fa-circle-check"></i><span><?php echo e($item->lang('title')); ?></span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_why_choose.blade.php ENDPATH**/ ?>