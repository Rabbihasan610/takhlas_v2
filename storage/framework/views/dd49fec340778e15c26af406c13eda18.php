<?php $__env->startSection('panel'); ?>
    <div class="container-fluid">

        <div class="card">
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-warning"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <div class="card-body">
                <?php $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-1 mx-1 card">
                        <div class="d-flex justify-content-between">
                            <div class="p-3">
                                <h5><?php echo e($provider->name); ?></h5>
                                <p><?php echo e($provider->code); ?></p>
                            </div>
                            <div class="p-3">
                                <?php if($provider->status == "Active"): ?>
                                <a href="#" class="btn btn-success">@lang('Active)</a>
                                @else
                                <a href="#" class="btn btn-warning"><?php echo app('translator')->get('Inactive'); ?></a>
                                <?php endif; ?>

                                <a href="<?php echo e(route('admin.setting.edit.sms', $provider->id)); ?>" class="btn btn-info"><?php echo app('translator')->get('Edit'); ?></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'SMS'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\mail_vendor\setting\sms\index.blade.php ENDPATH**/ ?>