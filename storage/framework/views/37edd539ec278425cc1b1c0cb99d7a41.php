<?php
    $footerContents = getContent('contact_information.content', true);
    $socialMediaElements = getContent('social_media.element', null, false, true);
?>




    <footer class="footer_full_background py-5">
        <div class="container footer-backgorund">
            <div class="row">
                <div class="col-12 col-md-9">
                    <div class="footer-logo py-3">
                        <img src="<?php echo e(siteLogo()); ?>" alt="">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="footer-top-text py-3">
                        <p class="px-3"><span><?php echo e(gs()->site_name); ?></span> <?php echo e(__('specialized for addiction treatment')); ?></p>
                    </div>
                </div>
                <div class="row py-3">
                    <div class="col-12 col-md-4">
                        <div class="footer-menu">
                            <h5><?php echo app('translator')->get('Contact with us!'); ?></h5>
                            <p class="d-flex address"><span><?php echo app('translator')->get('Address'); ?> </span><span class="px-3"> <?php echo e(@$footerContents?->lang('address')); ?></span></p>
                            <div class="call-icon d-flex">
                                <i class="fa-solid fa-phone-volume"></i>
                                <div class="emearjency-number pb-3">
                                    <h6><?php echo app('translator')->get('Emergency Call'); ?></h6>
                                    <p><?php echo e(@$footerContents?->lang('phone')); ?></p>
                                </div>

                            </div>
                            <a href="#"><button class="btn "><?php echo app('translator')->get('Request for appointment'); ?></button></a>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="footer-menu">
                            <h5><?php echo app('translator')->get('Menu Link'); ?></h5>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('about')); ?>"><?php echo app('translator')->get('About us'); ?></a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('education.resources')); ?>"><?php echo app('translator')->get('Resources'); ?></a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('workshop')); ?>"><?php echo app('translator')->get('Workshop'); ?></a>

                                </li>
                                <li>
                                    <a href="<?php echo e(route('legal')); ?>"><?php echo app('translator')->get('Legal Section'); ?></a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('blogs')); ?>"><?php echo app('translator')->get('Blogs'); ?></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-md-5">
                        <div class="footer-menu">
                            <h5><?php echo app('translator')->get('Subscriber Newsletter'); ?></h5>
                            <div class="subscribe-icon d-flex">
                                <span><i class="fa-solid fa-bell"></i></span>
                                <p><?php echo app('translator')->get('Please sign up to follow the latest news and vents from us, we promise not to spam your inbox'); ?></p>
                            </div>

                            <div class="input-group subscribe mb-3">
                                <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Enter your email address'); ?>">
                                <button class="btn btn-primary"><?php echo app('translator')->get('Subscribe'); ?></button>

                            </div>

                            <div class="sorcial-icon">
                                <?php $__currentLoopData = $socialMediaElements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e($element->data_values->link); ?>" target="_blank"><i style="color:black !important" class="<?php echo e($element->data_values->icon); ?>"></i></a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </footer>


<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/web/layouts/footer.blade.php ENDPATH**/ ?>