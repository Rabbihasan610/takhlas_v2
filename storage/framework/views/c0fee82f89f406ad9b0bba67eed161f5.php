<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/web/css/home.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $homeSections = @$sections?->secs
            ? json_decode($sections->secs)
            : [
                'home_hero',
                'home_help_choice',
                'home_conditions',
                'home_need_help',
                'home_consultations',
                'home_appointment',
                'home_recovery_programs',
                'home_how_it_works',
                'home_why_choose',
                'home_recovery_cta',
            ];
    ?>

    <?php $__currentLoopData = $homeSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('sections.' . $section, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views/web/home.blade.php ENDPATH**/ ?>