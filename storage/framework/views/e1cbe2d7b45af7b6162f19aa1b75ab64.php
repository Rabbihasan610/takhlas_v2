<?php $__env->startSection('panel'); ?>
    <div class="container-fluid">
        <div class="pb-2 mb-2 page-breadcrumb d-flex align-items-center border-bottom">
            <div class="ms-auto">
                <a href="<?php echo e(route('admin.setting.sms')); ?>" type="button" class="btn btn-primary btn-sm"> <i
                        class="bi bi-arrow-counterclockwise"></i> <?php echo app('translator')->get('Back To'); ?></a>
            </div>
        </div>
        <div class="card">
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-warning"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <div class="card-body">
                <form action="<?php echo e(route('admin.setting.store.sms', $sms->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3 row">
                        <div class="py-2 col-sm-12">
                            <div class="form-group">
                                <label for="name"><?php echo app('translator')->get('Name'); ?></label>
                                <input type="text" name="name" value="<?php echo e($sms->name); ?>" class="form-control">
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <?php $__currentLoopData = json_decode($sms->config, true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="py-2 col-sm-12">
                            <div class="form-group">
                                <label for="name"><?php echo e(ucwords(str_replace("_", " ", $key))); ?></label>
                                <input type="text" name="<?php echo e($key); ?>" value="<?php echo e($config); ?>" class="form-control" required>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <div class="py-2 col-sm-12">
                            <div class="form-group">
                                <label for="status"><?php echo app('translator')->get('Group'); ?></label>
                                <select name="status" class="form-control">
                                    <option <?php echo e($sms->status == 'Active' ? 'selected' : ''); ?> value="Active"><?php echo app('translator')->get('Active'); ?></option>
                                    <option <?php echo e($sms->status == 'Inactive' ? 'selected' : ''); ?> value="Inactive"><?php echo app('translator')->get('Inactive'); ?></option>
                                </select>
                                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="mt-3 col-sm-12">
                            <a href="<?php echo e(route('admin.setting.sms')); ?>" class="px-3 btn btn-warning btn-sm"><?php echo app('translator')->get('Cancel'); ?></a>
                            <button type="submit" class="px-3 btn btn-primary btn-sm"><?php echo app('translator')->get('Submit'); ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'Edit SMS'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\mail_vendor\setting\sms\edit.blade.php ENDPATH**/ ?>