<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'title' => 'Add New Item',
    'items' => [],
    'name' => 'items',
    'role' => 'default'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'title' => 'Add New Item',
    'items' => [],
    'name' => 'items',
    'role' => 'default'
]); ?>
<?php foreach (array_filter(([
    'title' => 'Add New Item',
    'items' => [],
    'name' => 'items',
    'role' => 'default'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="card my-4 shadow-lg border-light rounded">
    <div class="card-header text-white bg-primary">
        <h5 class="mb-0"><?php echo e(ucfirst($title)); ?></h5>
    </div>
    <div class="card-body">
        <div class="skills-wrapper" data-role="<?php echo e($role); ?>">
            <?php if(!empty($items)): ?>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="text-dark"><?php echo e(ucfirst($item['title'])); ?></span>
                            <button class="btn btn-danger remove-skill" type="button" title="Remove Skill">✖</button>
                        </div>
                        <div class="card-body">
                            <div class="input-group mb-2">
                                <input
                                    type="text"
                                    name="<?php echo e($name); ?>[<?php echo e($index); ?>][title]"
                                    class="form-control"
                                    value="<?php echo e($item['title']); ?>"
                                    placeholder="Enter skill"
                                    aria-label="Enter skill"
                                >
                            </div>
                            <div class="input-group mb-2">
                                <input
                                    type="text"
                                    name="<?php echo e($name); ?>[<?php echo e($index); ?>][title_ar]"
                                    class="form-control"
                                    value="<?php echo e($item['title_ar']); ?>"
                                    placeholder="Enter skill in Arabic"
                                    aria-label="Enter skill in Arabic"
                                >
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
        <button type="button" class="btn btn-outline-success add-skill" data-role="<?php echo e($role); ?>">
            <i class="bi bi-plus-lg"></i> Add Skill
        </button>
    </div>
</div>

<?php if (! $__env->hasRenderedOnce('559eec22-4c8f-4d83-be50-3055451723fc')): $__env->markAsRenderedOnce('559eec22-4c8f-4d83-be50-3055451723fc'); ?>
    <?php $__env->startPush('script'); ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Add new skill functionality
            document.querySelectorAll(".add-skill").forEach(button => {
                button.addEventListener("click", function () {
                    const role = this.dataset.role;
                    const wrapper = document.querySelector(`.skills-wrapper[data-role="${role}"]`);
                    const index = wrapper.querySelectorAll(".card").length; // Calculate the index for new skill

                    const inputGroup = document.createElement("div");
                    inputGroup.className = "card shadow-sm mb-3";
                    inputGroup.innerHTML = `
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="text-dark">New Skill</span>
                            <button class="btn btn-danger remove-skill" type="button" title="Remove Skill">✖</button>
                        </div>
                        <div class="card-body">
                            <div class="input-group mb-2">
                                <input type="text" name="<?php echo e($name); ?>[${index}][title]" class="form-control" placeholder="Enter new skill" aria-label="Enter new skill">
                            </div>
                            <div class="input-group mb-2">
                                <input type="text" name="<?php echo e($name); ?>[${index}][title_ar]" class="form-control" placeholder="Enter new skill in Arabic" aria-label="Enter new skill in Arabic">
                            </div>
                        </div>
                    `;
                    wrapper.appendChild(inputGroup);
                });
            });

            // Remove skill functionality
            document.addEventListener("click", function (e) {
                if (e.target.classList.contains("remove-skill")) {
                    e.target.closest(".card").remove();
                }
            });
        });
    </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\components\forms\item-inputs.blade.php ENDPATH**/ ?>