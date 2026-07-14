<?php $__env->startSection('panel'); ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <td><?php echo e($contactMessage->id); ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo e($contactMessage->name); ?></td>
                            </tr>
                            <tr>
                                <th>Company Name</th>
                                <td><?php echo e($contactMessage->company_name); ?></td>
                            </tr>
                            <tr>
                                <th>Company Scope of Work</th>
                                <td><?php echo e($contactMessage->scope_of_work); ?></td>
                            </tr>
                            <tr>
                                <th>Company Headquarter Address</th>
                                <td><?php echo e($contactMessage->company_address); ?></td>
                            </tr>
                            <tr>
                                <th>Mobile</th>
                                <td><?php echo e($contactMessage->mobile); ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo e($contactMessage->email); ?></td>
                            </tr>
                            <tr>
                                <th>Required Research, Development and Innovation Field</th>
                                <td><?php echo e($contactMessage->development->title); ?></td>
                            </tr>
                        
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php if($contactMessage->status ==  "Pending"): ?>
                                        <span class="btn btn-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="btn btn-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td><?php echo e($contactMessage->created_at); ?></td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td><?php echo e($contactMessage->updated_at); ?></td>
                            </tr>
                            <tr>
                                <th>Action</th>
                                <td>
                                    <a href="<?php echo e(route('admin.submitrequest.index')); ?>" class="btn btn-primary">Back to List</a>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'Contact Message'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\requestsubmit\show.blade.php ENDPATH**/ ?>