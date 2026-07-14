<?php $__env->startSection('content'); ?>
<main class="authentication-content login-bg">
    <div class="container-fluid">
        <div class="authentication-card">
            <div class="overflow-hidden shadow card rounded-2">
                <div class="p-4 card-body p-sm-5">
                    <h5 class="mb-5 text-center card-title"><?php echo app('translator')->get('Reset Your Password'); ?></h5>
                    <form action="<?php echo e(route('admin.password.change')); ?>" method="POST" class="login-form">
                        <?php echo csrf_field(); ?>

                        <input type="hidden" name="email" value="<?php echo e($email); ?>">
                        <input type="hidden" name="token" value="<?php echo e($token); ?>">


                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label"><?php echo app('translator')->get('New Password'); ?></label>
                                <div class="ms-auto position-relative">
                                    <div class="px-3 position-absolute top-50 translate-middle-y search-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <input type="password" class="form-control radius-30 ps-5"
                                     name="password" placeholder="<?php echo app('translator')->get('Enter new password'); ?>"
                                        required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label"><?php echo app('translator')->get('Confirm Password'); ?></label>
                                <div class="ms-auto position-relative">
                                    <div class="px-3 position-absolute top-50 translate-middle-y search-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <input type="password" class="form-control radius-30 ps-5"
                                     name="password_confirmation" placeholder="<?php echo app('translator')->get('Enter Confirm password'); ?>"
                                        required>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary radius-30"><?php echo app('translator')->get('Submit'); ?></button>
                                </div>
                            </div>
                            <div class="text-center col-12">
                                <a href="<?php echo e(route('admin.login')); ?>"> <?php echo app('translator')->get('Login Here'); ?> </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>







<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.master',['title'=>'Reset Password'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\auth\passwords\reset.blade.php ENDPATH**/ ?>