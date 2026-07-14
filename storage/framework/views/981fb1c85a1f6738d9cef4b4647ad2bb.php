<?php $__env->startSection('panel'); ?>
    <div class="container-fluid">

        <div class="card">
            <div class="card-body">
                <div class="table-responsive--md table-responsive">
                    <table  class="table" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?php echo app('translator')->get('Group'); ?></th>
                                <th><?php echo app('translator')->get('Subject'); ?></th>
                                <th><?php echo app('translator')->get('Body'); ?></th>
                                <th><?php echo app('translator')->get('Participant Count'); ?></th>
                                <th><?php echo app('translator')->get('Attachment Count'); ?></th>
                                <th><?php echo app('translator')->get('Status'); ?></th>
                                <th><?php echo app('translator')->get('Start At'); ?></th>
                                <th><?php echo app('translator')->get('End At'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $mail_histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e(@$item->category->title); ?></td>
                                    <td><?php echo e($item->subject); ?></td>
                                    <td><?php echo Str::limit($item->message, '20', '...'); ?></td>
                                    <td>
                                        <?php if(!empty($item->email)): ?>
                                            <?php
                                                $decodedEmail = json_decode($item->email, true);
                                                $count = is_array($decodedEmail) ? count($decodedEmail) : 0;
                                            ?>
                                            <span class="badge bg-warning">[<?php echo e($count); ?>]</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">[0]</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(!empty($item->attachment)): ?>
                                            <?php
                                                $decodedEmail = json_decode($item->attachment, true);
                                                $count = is_array($decodedEmail) ? count($decodedEmail) : 0;
                                            ?>
                                            <span class="badge bg-warning">[<?php echo e($count); ?>]</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">[0]</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo $item->statusBadge; ?>
                                    </td>
                                    <td>
                                        <?php echo e($item->created_at->format('d-m-Y H:i:s')); ?>

                                    </td>
                                    <td>
                                        <?php echo e($item->updated_at->format('d-m-Y H:i:s')); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($mail_histories->hasPages()): ?>
                <div class="card-footer pagination-card-footer">
                    <?php echo e(paginateLinks($mail_histories)); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', ['title' => 'Mail Send History list'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\soudi-project\v2\takhlas\resources\views\mail_vendor\mail\history.blade.php ENDPATH**/ ?>