<?php $content = getContent('home_recovery_cta.content', true); ?>

<section class="home-section recovery-cta-section">
    <div class="home-container">
        <div class="recovery-cta-box">
            <h2><?php echo e(@$content?->lang('title') ?: __('Start Your Recovery Today')); ?></h2>
            <p><?php echo e(@$content?->lang('description')); ?></p>
            <a href="<?php echo e(url(@$content?->data_values?->button_url ?: '/')); ?>"><?php echo e(@$content?->lang('button_text') ?: __('Start Now')); ?></a>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_recovery_cta.blade.php ENDPATH**/ ?>