<?php
    $content = getContent('home_appointment.content', true);
    $items = getContent('home_appointment.element', false, null, true);
    $image = @$content?->data_values?->image
        ? getImage('assets/images/frontend/home_appointment/' . $content->data_values->image, '650x650')
        : asset('assets/web/images/home/consultation-handshake.png');
?>

<section class="home-section appointment-section">
    <div class="home-container appointment-grid">
        <div class="appointment-image">
            <img src="<?php echo e($image); ?>" alt="<?php echo e(@$content?->lang('image_alt') ?: __('Consultation appointment')); ?>">
            <span><?php echo e(@$content?->lang('label') ?: __('Appointment')); ?></span>
        </div>
        <div class="appointment-panel">
            <h2><?php echo nl2br(e(@$content?->lang('title') ?: __('I Need a Consultation'))); ?></h2>
            <div class="accordion-list">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="accordion-row">
                        <span><?php echo e($item->lang('title')); ?></span> <i class="fa-solid fa-chevron-down"></i>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <a class="primary-action" href="<?php echo e(url(@$content?->data_values?->button_url ?: '/')); ?>">
                <?php echo e(@$content?->lang('button_text') ?: __('Get Appointment')); ?>

            </a>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_appointment.blade.php ENDPATH**/ ?>