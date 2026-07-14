<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    "title" => "",
    "url" => ""
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    "title" => "",
    "url" => ""
]); ?>
<?php foreach (array_filter(([
    "title" => "",
    "url" => ""
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<section class="service-five-background" style="background-image: url('<?php echo e(asset('assets/web/images/banner.png')); ?>');">
    <div class="container">
        <div class="row py-5">
            <div class="col-12 col-md-10">
                <div class="service-hero">
                    <h1>
                        <?php if(!empty($title)): ?>
                            <?php echo e(__($title)); ?>

                        <?php endif; ?>
                    </h1>
                </div>
            </div>
            <?php if(!empty($url)): ?>
            <div class="col-12 col-md-2">
                <div class="service-hero-button">
                    <a href="<?php echo e($url); ?>"><button class="btn parimary-btn"><?php echo e(__('Get Appointment')); ?></button></a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\service_header.blade.php ENDPATH**/ ?>