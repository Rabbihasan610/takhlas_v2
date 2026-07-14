<table>
    <thead>
    <tr>
        <th><?php echo app('translator')->get('Id'); ?></th>
        <th><?php echo app('translator')->get('Name'); ?></th>
        <th><?php echo app('translator')->get('Username '); ?></th>
        <th><?php echo app('translator')->get('Email'); ?></th>
        <th><?php echo app('translator')->get('Country code'); ?></th>
        <th><?php echo app('translator')->get('Mobile'); ?></th>
        <th><?php echo app('translator')->get('Position Title'); ?></th>
        <th><?php echo app('translator')->get('Address'); ?></th>
        <th><?php echo app('translator')->get('Created At'); ?></th>
        <th><?php echo app('translator')->get('Status'); ?></th>
    </tr>
    </thead>
    <tbody>
    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($user->id); ?></td>
            <td><?php echo e($user->name); ?></td>
            <td><?php echo e($user->username); ?></td>
            <td><?php echo e($user->email); ?></td>
            <td><?php echo e($user->country_code); ?></td>
            <td><?php echo e($user->mobile); ?></td>
            <td><?php echo e($user->position_title); ?></td>
            <td>
                <?php if($user->address): ?>
                    <?php
                        $addresses = json_decode($user->address, true);
                    ?>

                    <?php if(is_array($addresses)): ?>
                        <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u_address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($u_address); ?>,
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
            <td><?php echo e($user->created_at->format('d-m-Y')); ?></td>
            <td><?php if($user->status == 1): ?> Active <?php endif; ?> </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\exports\users.blade.php ENDPATH**/ ?>