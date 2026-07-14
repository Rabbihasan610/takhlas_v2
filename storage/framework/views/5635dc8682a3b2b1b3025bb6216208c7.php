<?php $__env->startSection('content'); ?>
    <main class="authentication-content login-bg">
        <div class="container-fluid">
            <div class="authentication-card">
                <div class="overflow-hidden shadow card rounded-2">
                    <div class="p-4 card-body p-sm-5">
                        <h5 class="mb-5 text-center card-title"><?php echo app('translator')->get('Forgot Password'); ?></h5>
                        <form action="<?php echo e(route('admin.password.reset')); ?>" method="POST" class="login-form verify-gcaptcha">
                            <?php echo csrf_field(); ?>
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label"><?php echo app('translator')->get('Email'); ?></label>
                                    <div class="ms-auto position-relative">
                                        <div class="px-3 position-absolute top-50 translate-middle-y search-icon">
                                            <i class="bi bi-envelope"></i>
                                        </div>
                                        <input type="email" class="form-control radius-30 ps-5"
                                            value="<?php echo e(old('email')); ?>" name="email" placeholder="<?php echo app('translator')->get('Enter Email'); ?>"
                                            required>
                                    </div>
                                </div>
                                <?php
                                    $admin = true;
                                ?>
                                <x-captcha :$admin="$admin"/>

                                <div class="col-12">
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary radius-30"><?php echo app('translator')->get('Submit'); ?></button>
                                    </div>
                                </div>
                                <div class="text-center col-12 mt-2">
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

<?php echo $__env->make('admin.layouts.master', ['title' => 'Account Recovery'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\auth\passwords\email.blade.php ENDPATH**/ ?>