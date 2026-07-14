<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('sections.breadcrumb',['title' => 'Cookie Policy'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="py-5">
        <div class="container">
            <?php
                echo $cookie->data_values->description;
            ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('web.layouts.frontend', ['title' => 'Cookie Policy'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\cookie.blade.php ENDPATH**/ ?>