<?php
    $content = getContent('home_hero.content', true);
    $items = getContent('home_hero.element', false, null, true);
    $background = @$content?->data_values?->image
        ? getImage('assets/images/frontend/home_hero/' . $content->data_values->image, '1920x720')
        : asset('assets/web/images/home/hero-stethoscope-clean.png');
?>

<section class="home-hero-exact" style="--hero-background: url('<?php echo e($background); ?>')">
    <div class="hero-overlay"></div>
    <div class="hero-container">
        <div class="hero-content">
            <h1><?php echo nl2br(e(@$content?->lang('title') ?: __('Takhlas | Addiction Recovery & Mental Health Platform'))); ?></h1>
            <h2><?php echo e(@$content?->lang('sub_title') ?: __('Your Recovery Starts Today')); ?></h2>
            <p><?php echo e(@$content?->lang('description')); ?></p>
            <form class="hero-search" action="<?php echo e(url(@$content?->data_values?->search_url ?: '/')); ?>" method="GET">
                <div class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                <input name="search" type="search" placeholder="<?php echo e(@$content?->lang('search_placeholder')); ?>">
                <button type="submit"><?php echo e(@$content?->lang('button_text') ?: __('Search')); ?></button>
            </form>
            <?php if($items->isNotEmpty()): ?>
                <div class="popular-search">
                    <span><?php echo e(@$content?->lang('popular_label') ?: __('Popular Searches:')); ?></span>
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(url(@$item->data_values?->url ?: '/')); ?>"><?php echo e($item->lang('title')); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $__env->startPush('css'); ?>
<style>
.home-hero-exact{position:relative;min-height:720px;background-position:center;background-size:cover;background-repeat:no-repeat;display:flex;align-items:center;overflow:hidden}.hero-overlay{position:absolute;inset:0 auto 0 0;width:56%;height:100%;background:rgba(244,249,248,.88)}.hero-container{width:100%;max-width:1320px;margin:auto;position:relative;z-index:2;padding:0 30px}.hero-content{width:620px}.hero-content h1{font-size:58px;line-height:1.12;font-weight:700;color:#0d2745;margin-bottom:30px}.hero-content h2{font-size:64px;font-weight:300;color:#5f119f;margin-bottom:30px;line-height:1.1}.hero-content p{font-size:22px;line-height:1.8;color:#324760;margin-bottom:45px}.hero-search{display:flex;align-items:center;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 20px 40px rgba(0,0,0,.08);height:76px;margin-bottom:28px}.search-icon{width:70px;text-align:center;color:#999}.hero-search input{flex:1;border:0;outline:0;font-size:18px}.hero-search button{width:170px;height:58px;margin-right:9px;border:0;background:#5b0fb3;color:#fff;border-radius:14px;font-size:18px;font-weight:600}.popular-search{display:flex;align-items:center;flex-wrap:wrap;gap:10px}.popular-search span{color:#5b6775;font-size:15px;margin-right:5px}.popular-search a{color:#5d6978;border:1px solid #d8dde3;background:rgba(255,255,255,.85);border-radius:30px;padding:8px 16px;font-size:14px}.popular-search a:hover{background:#5b0fb3;color:#fff}@media(max-width:992px){.hero-overlay{width:100%}.hero-content{width:100%}.hero-content h1{font-size:42px}.hero-content h2{font-size:46px}.hero-content p{font-size:18px}.hero-search{flex-direction:column;height:auto;padding:15px;gap:15px}.search-icon{display:none}.hero-search input,.hero-search button{width:100%;height:55px;margin:0}}
</style>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views/sections/home_hero.blade.php ENDPATH**/ ?>