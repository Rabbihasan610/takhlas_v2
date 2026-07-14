<?php
$locale = app()->getLocale();
?>


<?php $__env->startSection('title', __('Events')); ?>



<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalb50c8a66ac7b5039846caa46104faa7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb50c8a66ac7b5039846caa46104faa7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service_header','data' => ['title' => 'Events','url' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('service_header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Events','url' => '']); ?>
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


     <!-----------Event section Start ------------------>


     <?php
         $sports_events_and_participation_content = getContent('sports_events_and_participation.content', true);
     ?>
    <section class="py-5">
        <div class="container">
            <div class="row py-md-5">
                <div class="col-12 col-md-6">
                    <div class="certificates-img">
                        <img src="<?php echo e(getImage('assets/images/frontend/sports_events_and_participation/' . @$sports_events_and_participation_content->data_values->image)); ?>" class="img-fluid" alt="">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="certificates p-md-5 mt-md-5">
                        <h1><?php echo e(@$sports_events_and_participation_content?->lang('title') ?? __('Sports Events & Participation')); ?></h1>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!----------- Event section end ------------------>


    <?php if($event_categories->count() > 0): ?>
     <?php $__currentLoopData = $event_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="educational-video">
                        <h1><?php echo e($category?->lang('title')); ?></h1>
                        <hr>
                    </div>
                </div>
                <div class="row py-3">
                    <?php if($category->events->count() == 0): ?>
                        <div class="col-12">
                            <p class="text-center"><?php echo app('translator')->get('No events available in this category.'); ?></p>
                        </div>

                    <?php endif; ?>

                    <?php $__currentLoopData = $category->events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-12 col-md-3 mb-3">
                        <div class="card-section Research-bg h-100 ">
                            <div class="card-section-body pb-3">
                                <img src="<?php echo e(getImage(getFilePath('event') . '/' . $event->image)); ?>" class="card-im" class="card-img-top p-3" alt="...">
                                <div class="event-body text-center px-2">
                                    <h5 class="card-title">
                                        <?php echo e($event?->lang('title')); ?>

                                    </h5>
                                    <hr>
                                    <a href="#"><?php echo app('translator')->get('Book Event'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
            </div>
        </div>
    </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>



    <?php if(@$sections->secs != null): ?>
        <?php $__currentLoopData = json_decode($sections->secs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('sections.' . $sec, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views/web/pages/events.blade.php ENDPATH**/ ?>