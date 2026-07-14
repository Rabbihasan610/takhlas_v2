<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['label', 'name', 'options' => [], 'selected' => '', 'placeholder' => 'Select one']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['label', 'name', 'options' => [], 'selected' => '', 'placeholder' => 'Select one']); ?>
<?php foreach (array_filter((['label', 'name', 'options' => [], 'selected' => '', 'placeholder' => 'Select one']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="mb-3 form-group">
    <label class="form-label"><?php echo e(__($label)); ?></label>
    <select name="<?php echo e($name); ?>" class="form-control">
        <option value=""><?php echo e(__($placeholder)); ?></option>
        <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($option['id']); ?>" <?php echo e($selected == $option['id'] ? 'selected' : ''); ?>>
                <?php echo e($option['title']); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\forms\select.blade.php ENDPATH**/ ?>