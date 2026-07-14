<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'title' => '',
    'url' => ''
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'title' => '',
    'url' => ''
]); ?>
<?php foreach (array_filter(([
    'title' => '',
    'url' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<section class="py-5 pages-banner" style="background-image: url(<?php echo e($url); ?>);">
    <div class="container">
        <div class="row">
            <div class="py-5 col-12">
                <h1><?php echo e($title); ?></h1>
            </div>
        </div>
    </div>
</section>

<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\page-top-banner.blade.php ENDPATH**/ ?>