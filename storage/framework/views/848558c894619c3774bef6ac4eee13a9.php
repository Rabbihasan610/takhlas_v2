<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'datas' => [],
    'label' => 'Select',
    'name'  => 'country_id',
    'selected' => ''
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'datas' => [],
    'label' => 'Select',
    'name'  => 'country_id',
    'selected' => ''
]); ?>
<?php foreach (array_filter(([
    'datas' => [],
    'label' => 'Select',
    'name'  => 'country_id',
    'selected' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="form-group mb-3">
    <label for="form-label"><?php echo e($label); ?></label>
    <select class="form-control" name="<?php echo e($name); ?>">
        <option value="" disabled><?php echo e($label); ?></option>
        <?php $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->id); ?>" <?php echo e($data->name === $selected ? 'selected' : ''); ?>><?php echo e($data->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\search-select.blade.php ENDPATH**/ ?>