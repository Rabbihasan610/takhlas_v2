<?php
    $jobsContent = getContent('jobs.content', true);
    $jobsElements = getContent('jobs.element', false, null, true);
?>

<section class="py-5">
    <div class="container">
        <div class="row">

            <div class="col-12 col-md-6">
                <div class="educational-video">
                    <h1><?php echo e(@$jobsContent?->lang('title')); ?></h1>
                    <p><?php echo app('translator')->get('79 Job Available'); ?></p>

                </div>
            </div>
            <hr>

            <div class="row">
                <?php $__currentLoopData = $jobsElements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jobsElement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-12 col-md-4 mb-3">

                        <div class="card text-center pb-3 h-100">
                            <img src="<?php echo e(getImage('assets/images/frontend/jobs/' . @$jobsElement?->data_values?->image, '377x250')); ?>"
                                class="img-fluid" alt="">
                            <div class="card-video-body vacancies text-center">
                                <h5 class="card-title p-2"><?php echo e(@$jobsElement?->lang('title')); ?></h5>
                                <a href="#"><button class="btn parimary2-btn"><?php echo app('translator')->get('Apply Now'); ?></button></a>
                            </div>
                        </div>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/jobs.blade.php ENDPATH**/ ?>