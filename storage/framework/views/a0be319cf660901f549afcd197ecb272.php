<?php
    $our_goals_content = getContent('our_goal.content', true);
    $our_goals_elements = getContent('our_goal.element', false, null, true);
?>

<section class="goals_background py-md-5">
    <div class="container mb-5">
        <div class="row">
            <div class="col-12">
                <div class="goals-card-head">
                    <h1><?php echo e(@$our_goals_content?->lang('title')); ?></h1>
                    <hr>
                </div>
            </div>
            <div class="row">
                <?php $__currentLoopData = $our_goals_elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $our_goals_element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 col-md-3 mb-3">
                    <div class="service-goals-card h-100">
                        <h1><?php echo e($key + 1); ?></h1>
                        <p><?php echo e(@$our_goals_element?->lang('title')); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/our_goal.blade.php ENDPATH**/ ?>