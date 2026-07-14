<?php $__env->startSection('panel'); ?>
    <div class="container-fluid">
        <div class="pb-2 mb-2 page-breadcrumb d-flex align-items-center border-bottom">
            <div class="ms-auto">
                <a href="<?php echo e(route('admin.category.index')); ?>" type="button" class="btn btn-primary btn-sm"> <i
                        class="bi bi-arrow-counterclockwise"></i> <?php echo app('translator')->get('Back To Category List'); ?></a>
            </div>
        </div>
        <!--breadcrumb-->
        <div class="card">
            <div class="card-body">
                <form action="<?php echo e(route('admin.category.update',$category->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="mb-3 row">
                        <div class="py-2 col-sm-7">
                            <div class="form-group">
                                <label for="title"><?php echo app('translator')->get('Title'); ?></label>
                                <input type="text" name="title" value="<?php echo e($category->title); ?>" class="form-control">
                                <span class="text-danger"><?php echo e($errors->first('title')); ?></span>
                            </div>
                        </div>

                        <div class="py-2 col-sm-7">
                            <div class="form-group">
                                <label for="type"><?php echo app('translator')->get('Type'); ?></label>
                                <select name="type" id="type" class="form-control">
                                    <option <?php echo e($category->type == "EMAIL" ? "selected" : ""); ?> value="EMAIL"><?php echo app('translator')->get('EMAIL'); ?></option>
                                    <option <?php echo e($category->type == "SMS" ? "selected" : ""); ?> value="SMS"><?php echo app('translator')->get('SMS'); ?></option>
                                </select>
                                <span class="text-danger"><?php echo e($errors->first('type')); ?></span>
                            </div>
                        </div>
                        <div class="mt-3 col-sm-12">
                            <a href="<?php echo e(route('admin.category.index')); ?>" class="px-3 btn btn-warning btn-sm"><?php echo app('translator')->get('Cancel'); ?></a>
                            <button type="submit" class="px-3 btn btn-primary btn-sm"><?php echo app('translator')->get('Update'); ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'Edit Blog Category'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\mail_vendor\domainconfigs\edit.blade.php ENDPATH**/ ?>