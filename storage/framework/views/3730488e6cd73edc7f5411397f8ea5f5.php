<?php
$locale = app()->getLocale();
?>


<?php $__env->startSection('title', __('About Us')); ?>



<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalb50c8a66ac7b5039846caa46104faa7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb50c8a66ac7b5039846caa46104faa7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service_header','data' => ['title' => 'About Us','url' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('service_header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'About Us','url' => '']); ?>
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

    <?php if(@$sections->secs != null): ?>
        <?php $__currentLoopData = json_decode($sections->secs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('sections.' . $sec, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>


    <?php
        $doctorCategories = App\Models\DoctorCategory::where('status', "Active")
        ->whereHas('doctors', function ($query) {
            $query->where('status', 1);
        })
        ->get();
    ?>


<?php $__currentLoopData = $doctorCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="dr-card-top">
                    <h4><?php echo e($category?->lang('title')); ?></h4>
                    <hr>
                </div>
            </div>
            <div class="row ">
                <?php if($category->doctors->count() > 0): ?>
                    <?php $__currentLoopData = $category->doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12 col-md-3  mb-3">
                            <div class="dr-list">
                                <img src="<?php echo e(getImage(getFilePath('doctor') . '/' . $doctor->image)); ?>" class="img-fluid" alt="<?php echo e($doctor?->lang('name')); ?>">
                                <div class="dr-boy">
                                    <h4 class="pt-3"><?php echo e($doctor?->lang('name')); ?></h4>
                                    <p><?php echo e($category?->lang('title')); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views/web/about.blade.php ENDPATH**/ ?>