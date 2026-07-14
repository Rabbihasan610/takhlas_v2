<?php $__env->startSection('panel'); ?>
    <div class="container">
        <div class="pb-2 mb-2 page-breadcrumb d-flex align-items-center border-bottom">
            <div>
                <h6 class="m-0"><?php echo e(__('Email Config')); ?></h6>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="<?php echo e(route('admin.setting.storeEmail')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3 row">
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="name"><?php echo e(__('Title')); ?></label>
                                <input type="text" name="title" value="<?php echo e(old('title')); ?>" class="form-control">
                                <?php $__errorArgs = ['title'];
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
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Configuration Email')); ?></label>
                                <input type="email" name="domain" value="<?php echo e(old('domain')); ?>" class="form-control">
                                <?php $__errorArgs = ['domain'];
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
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Mailer')); ?></label>
                                <input type="text" name="mail" value="<?php echo e(old('mail')); ?>" class="form-control">
                                <?php $__errorArgs = ['mail'];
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
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Host')); ?></label>
                                <input type="text" name="host" value="<?php echo e(old('host')); ?>" class="form-control">
                                <?php $__errorArgs = ['host'];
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
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Port')); ?></label>
                                <input type="text" name="port" value="<?php echo e(old('port')); ?>" class="form-control">
                                <?php $__errorArgs = ['port'];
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
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('User Name')); ?></label>
                                <input type="text" name="user_name" value="<?php echo e(old('user_name')); ?>" class="form-control">
                                <?php $__errorArgs = ['user_name'];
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
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Password')); ?></label>
                                <input type="text" name="password" value="<?php echo e(old('password')); ?>" class="form-control">
                                <?php $__errorArgs = ['password'];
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
                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Encryption')); ?></label>
                                <input type="text" name="encryption" value="<?php echo e(old('encryption')); ?>" class="form-control">
                                <?php $__errorArgs = ['encryption'];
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

                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Name')); ?></label>
                                <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="form-control">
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

                        <div class="py-2 col-sm-6">
                            <div class="form-group">
                                <label for="title"><?php echo e(__('Address')); ?></label>
                                <input type="text" name="address" value="<?php echo e(old('address')); ?>" class="form-control">
                                <?php $__errorArgs = ['address'];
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

                        <div class="py-2 col-sm-12">
                            <div class="form-group">
                                <label for="status"><?php echo e(__('Status')); ?></label>
                                <select name="status" class="form-control">
                                    <option <?php echo e(old('status') == '1' ? 'selected' : ''); ?> value="1"><?php echo e(__('Active')); ?></option>
                                    <option <?php echo e(old('status') == '0' ? 'selected' : ''); ?> value="0"><?php echo e(__('Inactive')); ?></option>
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
                            <a href="<?php echo e(route('admin.setting.email')); ?>" class="px-3 btn btn-warning btn-sm"><?php echo e(__('Cancel')); ?></a>
                            <button type="submit" class="px-3 btn btn-primary btn-sm"><?php echo e(__('Submit')); ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'Mail Config'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\mail_vendor\setting\email\create.blade.php ENDPATH**/ ?>