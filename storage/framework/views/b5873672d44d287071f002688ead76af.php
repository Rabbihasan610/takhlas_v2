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
                                <th>Title</th>
                                <td><?php echo e($contactMessage->title); ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo e($contactMessage->name); ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo e($contactMessage->email); ?></td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td><?php echo e($contactMessage->phone); ?></td>
                            </tr>
                            <tr>
                                <th>Job Title</th>
                                <td><?php echo e($contactMessage->jobtitle); ?></td>
                            </tr>
                            <tr>
                                <th>Message</th>
                                <td><?php echo e($contactMessage->message); ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php if($contactMessage->status): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'Contact Message'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\contact\show.blade.php ENDPATH**/ ?>