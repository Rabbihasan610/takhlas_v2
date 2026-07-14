<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['label', 'name', 'value' => '', 'type' => 'text']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['label', 'name', 'value' => '', 'type' => 'text']); ?>
<?php foreach (array_filter((['label', 'name', 'value' => '', 'type' => 'text']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="mb-3 form-group">
    <label class="form-label"><?php echo e(__($label)); ?></label>
    <input type="<?php echo e($type); ?>" name="<?php echo e($name); ?>" class="form-control"
        value="<?php echo e(old($name, $value)); ?>">
</div>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\forms\input.blade.php ENDPATH**/ ?>