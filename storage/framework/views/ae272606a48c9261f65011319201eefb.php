<?php $__env->startSection('panel'); ?>
    <div class="container">
        <div class="pb-2 mb-2 page-breadcrumb d-flex align-items-center border-bottom">
            <div>
                <h6 class="m-0"><?php echo e(__('Email Config')); ?></h6>
            </div>
            <div class="ms-auto">
                <a href="<?php echo e(route('admin.setting.createEmail')); ?>" type="button" class="btn btn-primary btn-sm"> <i
                        class="bi bi-plus-circle"></i><?php echo e(__('Add New')); ?></a>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="mb-3">
                    <?php if(session('success')): ?>
                        <div class="mb-2 alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="mb-2 alert alert-warning"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>
                </div>
                <?php $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-1 mx-1 card">
                        <div class="d-flex justify-content-between">
                            <div class="p-3">
                                <h5><?php echo e($provider->title); ?></h5>
                                <p><?php echo e($provider->domain); ?></p>
                            </div>
                            <div class="p-3">
                                <?php if($provider->status == 1): ?>
                                <a href="#" class="btn btn-success">Active</a>
                                <?php else: ?>
                                <a href="#" class="btn btn-warning">Inactive</a>
                                <?php endif; ?>

                                <a href="<?php echo e(route('admin.setting.edit.email', $provider->id)); ?>" class="btn btn-info">Edit</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'Mail Config'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\mail_vendor\setting\email\index.blade.php ENDPATH**/ ?>