<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'menus' => [],
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'menus' => [],
]); ?>
<?php foreach (array_filter(([
    'menus' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    $locale = app()->getLocale() ?? 'en';
    $desktopMenus = collect($menus)->reject(fn ($menu) => strtolower($menu['name']) === 'legal section');
?>



<div class="header-top takhlas-header-top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="header-top-text takhlas-header-top-text float-end">
                    <ul class="d-flex align-items-center">
                        <li><a href="#">Call Us : +996 012 012 012</a></li>
                        <li class="px-2">|</li>
                        <?php if(gs('multi_language')): ?>
                            <li>
                                <?php if($locale == 'en'): ?>
                                    <a href="javascript:void(0)" class="langSel" data-lang="ar">
                                        <?php echo app('translator')->get('Arabic'); ?>
                                    </a>
                                <?php endif; ?>

                                <?php if($locale == 'ar'): ?>
                                    <a href="javascript:void(0)" class="langSel" data-lang="en">
                                        <?php echo app('translator')->get('English'); ?>
                                    </a>
                                <?php endif; ?>
                            </li>


                        <?php endif; ?>


                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>


<header>
    <div class="container-fluid takhlas-header-container">
        <div class="d-none d-sm-block">
            <div class="takhlas-desktop-header">
                <div class="takhlas-header-logo">
                    <a href="<?php echo e(route('home')); ?>"><img src="<?php echo e(siteLogo()); ?>" alt="<?php echo e(gs('site_name')); ?>"></a>
                </div>

                <div class="takhlas-header-nav">
                    <div class="nav-menu">
                        <nav class="navigation" aria-label="<?php echo app('translator')->get('Main menu'); ?>">
                            <ul class="d-flex align-items-center justify-content-center">
                                <?php $__currentLoopData = $desktopMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $menuName = $menu['name'] === 'About'
                                            ? 'About us'
                                            : ($menu['name'] === 'Contact Us' ? 'Contact us' : $menu['name']);
                                    ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e($menu['url']); ?>">
                                            <?php echo e(__($menuName)); ?>

                                            <?php if($menu['name'] === 'Educational Resources'): ?>
                                                <i class="fa fa-angle-down ms-1" aria-hidden="true"></i>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </ul>
                        </nav>
                    </div>
                </div>

                <div class="takhlas-header-action">
                    <?php if(!auth()->check()): ?>
                        <a href="<?php echo e(route('user.register')); ?>" class="takhlas-sign-btn"><?php echo app('translator')->get('Sign up'); ?></a>
                    <?php else: ?>
                        <a href="<?php echo e(route('home')); ?>" class="takhlas-sign-btn"><?php echo app('translator')->get('Dashboard'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="d-block d-sm-none">
            <div class="col-12">
                <div class="mobile-menu d-flex">
                    <div class="mobile-logo w-75">
                        <img src="<?php echo e(siteLogo()); ?>" alt="">
                    </div>
                    <div class="menuicon w-25 text-end">
                        <button class="menu-bar-icon" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">
                            <i class="fa fa-bars" aria-hidden="true"></i>
                        </button>

                        <div class="offcanvas offcanvas-start custom-sidebar" data-bs-scroll="true"
                            data-bs-backdrop="false" tabindex="-1" id="offcanvasWithBothOptions"
                            aria-labelledby="offcanvasWithBothOptionsLabel">

                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel">
                                    <img src="<?php echo e(siteLogo()); ?>" alt="Logo" class="img-fluid"
                                        style="max-height: 40px;">
                                </h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>

                            <div class="offcanvas-body d-flex flex-column justify-content-between">
                                <div class="nav-menu-mobile">
                                    <nav class="navigation">
                                        <ul class="nav flex-column">
                                            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="nav-item mb-2">
                                                    <a class="nav-link d-flex align-items-center"
                                                        href="<?php echo e($menu['url']); ?>">
                                                        <i class="fa fa-angle-right me-2 text-primary"></i>
                                                        <?php echo e(__($menu['name'])); ?>

                                                    </a>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </nav>
                                </div>

                                <div class="mt-4">
                                    <?php if(gs('multi_language')): ?>
                                        <div class="mb-3">
                                            <strong><?php echo app('translator')->get('Language'); ?>:</strong>
                                            <?php if($locale == 'en'): ?>
                                                <a href="javascript:void(0)" class="langSel ms-2"
                                                    data-lang="ar"><?php echo app('translator')->get('Arabic'); ?></a>
                                            <?php elseif($locale == 'ar'): ?>
                                                <a href="javascript:void(0)" class="langSel ms-2"
                                                    data-lang="en"><?php echo app('translator')->get('English'); ?></a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="text-center">
                                        <?php if(!auth()->check()): ?>
                                            <a href="<?php echo e(route('user.login')); ?>"
                                                class="btn btn-primary w-100"><?php echo app('translator')->get('Sign In'); ?></a>
                                        <?php else: ?>
                                            <a href="<?php echo e(route('home')); ?>"
                                                class="btn btn-success w-100"><?php echo app('translator')->get('Dashboard'); ?></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</header>


<?php if (! $__env->hasRenderedOnce('a28e53cc-0a73-4014-9a8f-70b4a6ea1d3a')): $__env->markAsRenderedOnce('a28e53cc-0a73-4014-9a8f-70b4a6ea1d3a'); ?>
    <style>
        .takhlas-header-top {
            min-height: 26px;
        }

        .takhlas-header-top-text {
            font-size: 12px;
            line-height: 1.2;
            padding: 6px 28px 6px 0;
        }

        .takhlas-header-top-text ul li a {
            padding: 0 10px;
        }

        .takhlas-header-container {
            background: #fff;
            padding-left: 30px;
            padding-right: 30px;
        }

        .takhlas-desktop-header {
            display: flex;
            align-items: center;
            gap: 28px;
            min-height: 74px;
        }

        .takhlas-header-logo,
        .takhlas-header-action {
            flex: 0 0 170px;
        }

        .takhlas-header-logo img {
            display: block;
            max-width: 110px;
            max-height: 52px;
            object-fit: contain;
        }

        .takhlas-header-nav {
            display: flex;
            flex: 1 1 auto;
            justify-content: center;
            min-width: 0;
        }

        .takhlas-header-nav .nav-menu,
        .takhlas-header-nav .navigation {
            padding: 0;
        }

        .takhlas-header-nav nav ul {
            gap: 0;
            margin: 0;
            padding: 0 22px;
            min-height: 48px;
            background-color: #e9e9ff;
            border-radius: 999px;
            list-style: none;
        }

        .takhlas-header-nav .nav-item {
            padding: 0;
        }

        .takhlas-header-nav .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            min-height: 48px;
            padding: 0 10px;
            color: #24212c !important;
            font-size: 14px;
            font-weight: 400;
            white-space: nowrap;
        }

        .takhlas-header-nav .nav-link:hover,
        .takhlas-header-nav .nav-link:focus {
            color: var(--primary-color) !important;
        }

        .takhlas-header-action {
            display: flex;
            justify-content: flex-end;
        }

        .takhlas-sign-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 112px;
            min-height: 44px;
            padding: 0 24px;
            border: 1px solid var(--primary-color);
            border-radius: 999px;
            color: var(--primary-color);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }

        .takhlas-sign-btn:hover,
        .takhlas-sign-btn:focus {
            background: var(--primary-color);
            color: #fff;
        }

        [dir="rtl"] .takhlas-header-top-text {
            padding-right: 0;
            padding-left: 28px;
        }

        [dir="rtl"] .takhlas-header-action {
            justify-content: flex-start;
        }

        @media (max-width: 1199.98px) {
            .takhlas-header-container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .takhlas-desktop-header {
                gap: 16px;
            }

            .takhlas-header-logo,
            .takhlas-header-action {
                flex-basis: 130px;
            }

            .takhlas-header-nav nav ul {
                padding: 0 12px;
            }

            .takhlas-header-nav .nav-link {
                padding: 0 7px;
                font-size: 13px;
            }
        }

        .custom-sidebar {
            background: linear-gradient(to bottom right, #fff, #f8f9fa);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 1rem;
        }

        .custom-sidebar .nav-link {
            font-size: 16px;
            font-weight: 500;
            color: #333;
            transition: all 0.2s ease-in-out;
        }

        .custom-sidebar .nav-link:hover {
            color: #007bff;
            transform: translateX(5px);
        }
    </style>
<?php endif; ?>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/components/app-sidebar.blade.php ENDPATH**/ ?>