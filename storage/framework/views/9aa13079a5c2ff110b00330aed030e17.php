<?php
$locale = app()->getLocale();
?>


<?php $__env->startSection('title', __('Educational Resources')); ?>



<?php $__env->startPush('css'); ?>
<style>
    .education-img{
        width: 100%;
        height: 350px !important;
        border-radius: 15px !important;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginalb50c8a66ac7b5039846caa46104faa7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb50c8a66ac7b5039846caa46104faa7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service_header','data' => ['title' => 'Educational Resources','url' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('service_header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Educational Resources','url' => '']); ?>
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


         <!----------- Educational video section start --------------->

      <?php if($basic_categories->count() > 0): ?>
      <?php $__currentLoopData = $basic_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

      <section class="py-5">
            <div class="container">
                  <div class="row">
                        <div class="col-12 col-md-6">
                              <div class="educational-video">
                                    <h1><?php echo e($category?->lang('title')); ?></h1>
                              </div>
                        </div>
                        <hr>
                  </div>
                  <div class="row row-cols-1 row-cols-md-3">
                        <?php $__currentLoopData = $category->educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $education): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="col mb-3">
                              <div class="card text-center h-100">
                                    <img src="<?php echo e(getImage(getFilePath('education') . '/' . $education->image)); ?>" class="card-vidio-top education-img p-3" alt="<?php echo e($education?->lang('title')); ?>">
                                    <div class="card-video-body text-center">
                                          <h5 class="card-title p-2"><?php echo e($education?->lang('title')); ?></h5>
                                          <p class="card-title mb-5 px-3">
                                                <?php echo e($education?->lang('description')); ?>

                                          </p>
                                    </div>
                              </div>
                        </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </div>
            </div>
      </section>

      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>

      <!----------- Educational video section End --------------->

      <!----------- Periods and Magazines section End ------------>

      <!----------- Online Course section start ------------>
      <section class="online_class_bg py-5">
            <div class="container">
                  <div class="row py-md-5">
                        <div class="col-12">
                              <div class="online_class_text text-center">
                                    <h1><?php echo app('translator')->get('Online Course'); ?></h1>
                              </div>
                        </div>

                  </div>


            </div>
      </section>

      <!----------- Online Course section start ------------>

      <!----------- Educational platforms section start ------------>

      <?php if($online_categories->count() > 0): ?>
      <?php $__currentLoopData = $online_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <section class="py-5">
            <div class="container">
                  <div class="row py-md-5">
                        <div class="col-12">
                              <div class="educational-video">
                                    <h1><?php echo e($category?->lang('title')); ?></h1>
                              </div>
                        </div>
                        <hr>
                  </div>
                  <div class="row">
                    <?php $__currentLoopData = $category->educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $education): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12 col-md-4 mb-3">
                              <div class="card text-center h-100">
                                    <img src="<?php echo e(getImage(getFilePath('education') . '/' . $education->image)); ?>" class="card-vidio-top p-3 education-img" alt="<?php echo e($education?->lang('title')); ?>">
                                    <div class="card-video-body text-center">
                                        <?php if($education->type == 'youtube' || $education->type == 'website'): ?>
                                            <p class="text-center px-3"><?php echo e($education?->lang('title')); ?></p>
                                            <a href="<?php echo e($education->link); ?>"><?php echo app('translator')->get('Click Here'); ?></a>
                                        <?php elseif($education->type == 'file'): ?>
                                            <p class="text-center px-3"><?php echo e($education?->lang('title')); ?></p>
                                            <a href="<?php echo e(getFile(getFilePath('education') . '/' . $education->file)); ?>" download><?php echo app('translator')->get('Download'); ?></a>

                                        <?php else: ?>
                                            <h5 class="card-title p-2"><?php echo e($education?->lang('title')); ?></h5>
                                           <p class="card-title mb-5 px-5"><?php echo e($education?->lang('description')); ?></p>
                                        <?php endif; ?>
                                    </div>
                              </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<?php echo $__env->make('web.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views/web/pages/educational_resources.blade.php ENDPATH**/ ?>