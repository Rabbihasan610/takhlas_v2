
<?php $__env->startSection('panel'); ?>
    <div class="card">
        <div class="card-body">
            <form action="<?php echo e(route('admin.doctor.store', @$doctor->id)); ?>" method="post" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Category'); ?> <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="category_id">
                            <option value="0"><?php echo app('translator')->get('Select one'); ?></option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>"
                                    <?php echo e(old('category_id', @$doctor->category_id) == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e(__($category->title)); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>


                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Name'); ?> <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="name" class="form-control" required
                            value="<?php echo e(old('name', @$doctor->name)); ?>">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Name Ar'); ?> <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="name_ar" class="form-control" required
                            value="<?php echo e(old('name_ar', @$doctor->name_ar)); ?>">
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Designation'); ?> <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="designation" class="form-control" required
                            value="<?php echo e(old('designation', @$doctor->designation)); ?>">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Designation Ar'); ?> <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="designation_ar" class="form-control" required
                            value="<?php echo e(old('designation_ar', @$doctor->designation_ar)); ?>">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Education'); ?> <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="education" class="form-control" required
                            value="<?php echo e(old('education', @$doctor->education)); ?>">
                    </div>
                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Education Ar'); ?> <span class="text-danger fs-6">*</span></label>
                        <input type="text" name="education_ar" class="form-control" required
                            value="<?php echo e(old('education_ar', @$doctor->education_ar)); ?>">
                    </div>
                    <div class="mb-3 form-group w-25">
                        <label class="form-label"><?php echo app('translator')->get('Image'); ?> <span class="text-danger fs-6">*</span></label>
                        <?php if (isset($component)) { $__componentOriginaldbcc027cdd3569f61821c56d10b77c01 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbcc027cdd3569f61821c56d10b77c01 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.image-uploader','data' => ['image' => ''.e(@$doctor->image).'','name' => 'image','class' => 'w-100','type' => 'doctor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('image-uploader'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['image' => ''.e(@$doctor->image).'','name' => 'image','class' => 'w-100','type' => 'doctor']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbcc027cdd3569f61821c56d10b77c01)): ?>
<?php $attributes = $__attributesOriginaldbcc027cdd3569f61821c56d10b77c01; ?>
<?php unset($__attributesOriginaldbcc027cdd3569f61821c56d10b77c01); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbcc027cdd3569f61821c56d10b77c01)): ?>
<?php $component = $__componentOriginaldbcc027cdd3569f61821c56d10b77c01; ?>
<?php unset($__componentOriginaldbcc027cdd3569f61821c56d10b77c01); ?>
<?php endif; ?>
                    </div>

                    <div class="mb-3 form-group">
                        <label class="form-label"><?php echo app('translator')->get('Status'); ?> <span class="text-danger fs-6">*</span></label>
                        <select class="form-control" name="status">
                            <option value="0"><?php echo app('translator')->get('Select'); ?></option>
                            <option value="Active" <?php echo e(old('status', @$doctor->type) == 'Active' ? 'selected' : ''); ?>>
                                <?php echo app('translator')->get('Active'); ?></option>
                            <option value="Inactive" <?php echo e(old('status', @$doctor->type) == 'Inactive' ? 'selected' : ''); ?>>
                                <?php echo app('translator')->get('Inactive'); ?></option>
                        </select>
                    </div>

                    <div class="mb-3 form-group">
                        <button type="submit" class="btn btn-primary w-100"><?php echo app('translator')->get('Submit'); ?></button>
                    </div>
                </div>
        </div>
        </form>
    </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('breadcrumb-plugins'); ?>
    <a href="<?php echo e(route('admin.doctor.index')); ?>" class="btn btn-primary"><i class="bi bi-arrow-clockwise"></i>
        <?php echo app('translator')->get('Back'); ?></a>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => @$title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\doctors\create.blade.php ENDPATH**/ ?>