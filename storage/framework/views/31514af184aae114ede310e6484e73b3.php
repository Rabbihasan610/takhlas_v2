<?php
$locale = app()->getLocale();
?>


<?php $__env->startSection('title', __('Jobs')); ?>



<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalb50c8a66ac7b5039846caa46104faa7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb50c8a66ac7b5039846caa46104faa7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service_header','data' => ['title' => 'Jobs','url' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('service_header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Jobs','url' => '']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb50c8a66ac7b5039846caa46104faa7c)): ?>
<?php $attributes = $__attributesOriginalb50c8a66ac7b5039846caa46104faa7c; ?>
<?php unset($__attributesOriginalb50c8a66ac7b5039846caa46104faa7c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb50c8a66ac7b5039846caa46104faa7c)): ?>
<?php $component = $__componentOriginalb50c8a66ac7b5039846caa46104faa7c; ?>
<?php unset($__componentOriginalb50c8a66ac7b5039846caa46104faa7c); ?>
<?php endif; ?>


    <?php
        $job_content = getContent('jobs.content', true);
        $jobs_elements = getContent('jobs.elements', false, null, true);
    ?>

    <section class="py-5">
        <div class="container">
            <div class="row">

                    
                <div class="row">

                    <?php $__currentLoopData = $jobs_elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card text-center py-3 h-100">
                            <img src="<?php echo e(getImage('assets/images/frontend/jobs/' . $element->data_values->image, '377x250')); ?>" class="card-vidio-top p-3" alt="">
                            <div class="card-video-body vacancies text-center">
                                <h5 class="card-title p-2"><?php echo e($element?->lang('title')); ?></h5>
                                <a href="#"><button class="btn parimary2-btn"><?php echo app('translator')->get('Apply Now'); ?></button></a>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>


    <?php if(@$sections->secs != null): ?>
        <?php $__currentLoopData = json_decode($sections->secs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('sections.' . $sec, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views/web/pages/jobs.blade.php ENDPATH**/ ?>