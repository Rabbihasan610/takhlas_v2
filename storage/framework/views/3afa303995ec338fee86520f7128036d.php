<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'typeInfo' => null,
    'type' => null,
    'name' => null,
    'id' => null,
    'required' => false,
    'darkMode' => false,
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'typeInfo' => null,
    'type' => null,
    'name' => null,
    'id' => null,
    'required' => false,
    'darkMode' => false,
]); ?>
<?php foreach (array_filter(([
    'typeInfo' => null,
    'type' => null,
    'name' => null,
    'id' => null,
    'required' => false,
    'darkMode' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="product-card">
    <div class="product-card-header">
        <h6 class="m-0 text-light"><span><?php echo app('translator')->get('Detail'); ?></span></h6>
    </div>
    <div class="product-card-body">

        <?php if($typeInfo != null): ?>
            <div class="row">
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Electricity'); ?></label>
                        <select name="electricity" class="form-control">
                            <option value=""><?php echo app('translator')->get('Select One'); ?></option>
                            <option value="Yes" <?php if(old('electricity') == 'Yes'): echo 'selected'; endif; ?>><?php echo app('translator')->get('Yes'); ?></option>
                            <option value="No" <?php if(old('electricity') == 'No'): echo 'selected'; endif; ?>><?php echo app('translator')->get('No'); ?></option>
                        </select>
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Water'); ?></label>
                        <select name="water" class="form-control">
                            <option value=""><?php echo app('translator')->get('Select One'); ?></option>
                            <option value="Yes" <?php if(old('water') == 'Yes'): echo 'selected'; endif; ?>><?php echo app('translator')->get('Yes'); ?></option>
                            <option value="No" <?php if(old('water') == 'No'): echo 'selected'; endif; ?>><?php echo app('translator')->get('No'); ?></option>
                        </select>
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Property Length'); ?></label>
                        <input type="text" name="length" value="<?php echo e(old('length')); ?>" class="form-control">
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Property Width'); ?></label>
                        <input type="text" name="width" value="<?php echo e(old('width')); ?>" class="form-control">
                    </div>
                </div>

                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Property Age'); ?></label>
                        <input type="text" name="age" value="<?php echo e(old('age')); ?>" class="form-control">
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Bedrooms'); ?></label>
                        <input type="number" name="bed_rooms" value="<?php echo e(old('bed_rooms')); ?>" class="form-control">
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Bathrooms'); ?></label>
                        <input type="number" name="bath_rooms" value="<?php echo e(old('bath_rooms')); ?>" class="form-control">
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Living Rooms'); ?></label>
                        <input type="number" name="living_room" value="<?php echo e(old('living_room')); ?>"
                            class="form-control">
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Guest Rooms'); ?></label>
                        <input type="number" name="guest_room" value="<?php echo e(old('guest_room')); ?>"
                            class="form-control">
                    </div>
                </div>
                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Land Area'); ?></label>
                        <input type="text" name="land_area" value="<?php echo e(old('land_area')); ?>" class="form-control">
                    </div>
                </div>

                <div class="mb-3 col-12 col-md-6 col-lg-4">
                    <div class="form-group">
                        <label class="form-label"><?php echo app('translator')->get('Built-Up Area'); ?></label>
                        <input type="text" name="build_up_area" value="<?php echo e(old('build_up_area')); ?>"
                            class="form-control">
                    </div>
                </div>
            </div>
        <?php else: ?>
        <div class="row">
            <div class="mb-3 col-12 col-md-12 col-lg-12">
                <h6 class="text-center"><?php echo app('translator')->get('Please selected one property type'); ?></h6>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\property-type-info.blade.php ENDPATH**/ ?>