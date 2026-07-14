<?php
    $locale = app()->getLocale() ?? 'en';
?>


<!DOCTYPE html>

<?php if($locale == 'en'): ?>
    <html lang="en" dir="auto">
<?php elseif($locale == 'ar'): ?>
    <html lang="ar" dir="rtl">
<?php endif; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title'); ?> | <?php echo e(gs('site_name')); ?> </title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(siteFavicon()); ?>">

    <?php echo $__env->yieldPushContent('meta'); ?>

    <!--    BOOSTRAP-->
    <?php if($locale == 'ar'): ?>
        <link rel="stylesheet" href="<?php echo e(asset('assets/global/css/bootstrap.rtl.min.css')); ?>">
    <?php else: ?>
        <link rel="stylesheet" href="<?php echo e(asset('assets/web/bs/bootstrap.min.css')); ?>">
    <?php endif; ?>

    <!-- fontwasome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
        integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--    slick slider-->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <!--    boostrap icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <!--    google font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display+SC:wght@700;900&family=Roboto:wght@300;400;500;700;900&display=swap"
        rel="stylesheet">
    <!-- TOSTER -->
    <link rel="stylesheet" href="https://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" />
    <!--    MAIN CSS-->
    <link rel="stylesheet" href="<?php echo e(asset('assets/web/css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/web/css/responsive.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">

    <?php if($locale == 'ar'): ?>
        <link rel="stylesheet" href="<?php echo e(asset('assets/web/css/arabic.css')); ?>">
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('css'); ?>

    <meta name="google-site-verification" content="3MkuHN7kLTnzGzl0cCIsQxYhoQ_8BNLwZqGtS8tQzXY" />
</head>

<body>

    <?php
        $menus = [
            [
                'name' => 'Home',
                'url' => route('home'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'About',
                'url' => route('about'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Educational Resources',
                'url' => route('education.resources'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Workshops',
                'url' => route('workshop'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Legal section',
                'url' => route('legal'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Training',
                'url' => route('training'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Jobs',
                'url' => route('jobs'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Research',
                'url' => route('research.development'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Event',
                'url' => route('events'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Blog',
                'url' => route('blogs'),
                'icon' => 'fas fa-home',
            ],
            [
                'name' => 'Contact Us',
                'url' => route('contact'),
                'icon' => 'fas fa-home',
            ],
            // [
            //     'name' => 'workshop',
            //     'url' => route('workshop'),
            //     'icon' => 'fas fa-home',
            // ],
        ];
    ?>

    <?php if (isset($component)) { $__componentOriginaldb4249790d48373143e5b6a3fcfb71cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldb4249790d48373143e5b6a3fcfb71cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-sidebar','data' => ['menus' => $menus]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('app-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['menus' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($menus)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldb4249790d48373143e5b6a3fcfb71cf)): ?>
<?php $attributes = $__attributesOriginaldb4249790d48373143e5b6a3fcfb71cf; ?>
<?php unset($__attributesOriginaldb4249790d48373143e5b6a3fcfb71cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldb4249790d48373143e5b6a3fcfb71cf)): ?>
<?php $component = $__componentOriginaldb4249790d48373143e5b6a3fcfb71cf; ?>
<?php unset($__componentOriginaldb4249790d48373143e5b6a3fcfb71cf); ?>
<?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>


    <?php echo $__env->make('web.layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    <!--    JQUERY GOOGLE HOST-->
    <script src="<?php echo e(asset('assets/global/js/jquery.min.js')); ?>"></script>
    <!--    BOOSTRAP-->
    <!--    slick slider-->

    <!-- SMOOTH SCROLL -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/smoothscroll/1.4.10/SmoothScroll.min.js"
        integrity="sha512-HaoDYc3PGduguBWOSToNc0AWGHBi2Y432Ssp3wNIdlOzrunCtB2qq6FrhtPbo+PlbvRbyi86dr5VQx61eg/daQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!--    BOOSTRAP-->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>


    <!-- TOSTER JS -->
    <script src="https://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>

    <!-- TYPED JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.11/typed.min.js"></script>
    <script>
        //        MOBILE MENU
        function mobileClick() {
            $("#mobile-menu").toggleClass('mobileAdd');
            $("#mobileOverlay").toggleClass('mobile-overlay');
        }
        //        MOBILE MENU END
    </script>

    <?php echo $__env->make('partials.notify', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <script>
        (function($) {
            "use strict";

            $(".langSel").on("click", function() {
                var langCode = $(this).data('lang');
                window.location.href = "<?php echo e(route('home')); ?>/change/" + langCode;
            });

            $('.policy').on('click', function() {
                $.get('<?php echo e(route('cookie.accept')); ?>', function(response) {
                    $('.cookies-card').addClass('d-none');
                });
            });

            setTimeout(function() {
                $('.cookies-card').removeClass('hide')
            }, 2000);

            var inputElements = $('[type=text],select,textarea');
            $.each(inputElements, function(index, element) {
                element = $(element);
                element.closest('.form-group').find('label').attr('for', element.attr('name'));
                element.attr('id', element.attr('name'))
            });

            $.each($('input, select, textarea'), function(i, element) {
                var elementType = $(element);
                if (elementType.attr('type') != 'checkbox') {
                    if (element.hasAttribute('required')) {
                        $(element).closest('.form-group').find('label').addClass('required');
                    }
                }

            });

            $(document).ready(function() {
                $('.select2-multiple').select2({
                    tags: true
                });
            });


        })(jQuery);
    </script>


    <?php echo $__env->yieldPushContent('js'); ?>
    <?php echo $__env->yieldPushContent('script'); ?>

</body>

</html>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/web/layouts/app.blade.php ENDPATH**/ ?>