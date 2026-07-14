<?php
    $aboutusContent = getContent('about_us.content', true);
    $aboutusElements = getContent('about_us.element', false, null, true);
?>

<?php $__env->startPush('css'); ?>
<style>
    .aboutus-icon{
        width: 40px;
        height: 40px;
        background: #D3D3D3;
        border-radius: 50%;
        background: #2490eb;
    }
    .aboutus-icon img{
        width: 30px;
        height: 30px;
        margin: 5px;
    }

    .respect p{
        font-weight: 400;
        font-size: 14px;
        line-height: 26px;
        color: #000000;
        margin-top: -10px;
    }
</style>
<?php $__env->stopPush(); ?>


<section class="py-md-5 aboutus-background">
    <div class="container">
        <div class="row py-5">
            <div class="col-12 col-md-5">
                <div class="aboutus-img">
                    <img src="<?php echo e(getImage('assets/images/frontend/about_us/' . @$aboutusContent?->data_values?->image, '500x500')); ?>" alt="<?php echo e(@$aboutusContent?->lang('heading')); ?>" class="img-fluid">
                </div>

            </div>
            <div class="col-12 col-md-7">
                <div class="aboutus-section">
                    <div class="aboutus-body">
                        <h2><?php echo e(@$aboutusContent?->lang('heading')); ?></h2>
                        <p>
                            <?php echo e(@$aboutusContent?->lang('description')); ?>

                        </p>

                    </div>
                    <div class="row">

                        <?php $__currentLoopData = $aboutusElements->chunk(ceil($aboutusElements->count() / 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $elements): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12 col-md-6">
                            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="respect d-flex">
                                <div class="aboutus-icon">
                                    <img src="<?php echo e(getImage('assets/images/frontend/about_us/' . @$element?->data_values?->image, '50x50')); ?>" alt="<?php echo e(@$element?->lang('title')); ?>" class="img-fluid">
                                </div>
                                <p><?php echo e(@$element?->lang('title')); ?></p>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <div class="read-more-button">
                            <a href="<?php echo e(route('about')); ?>"><button class="btn primary-btn"><?php echo app('translator')->get('Read More'); ?></button></a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/about_us.blade.php ENDPATH**/ ?>