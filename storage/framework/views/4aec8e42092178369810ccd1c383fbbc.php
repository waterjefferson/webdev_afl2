

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1 class="display-5 fw-bold">Best Matcha in Town</h1>
        <p class="mt-3 mb-4">Premium matcha made from the finest tea leaves — experience the art of wellness.</p>
        <a href="/products" class="btn btn-green px-4 py-2 rounded-pill">Shop Now</a>
        <div class="mt-5">
            <img src="<?php echo e(asset('images/matcha-bowl.png')); ?>" alt="Matcha Bowl">
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title">Discover the World of Matcha</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm product-card p-3">
                    <img src="<?php echo e(asset('images/matcha-powder.jpg')); ?>" class="card-img-top" alt="Matcha Powder">
                    <div class="card-body">
                        <h5 class="fw-bold">Ceremonial Grade Matcha</h5>
                        <p>Rich aroma & premium texture from Kyoto.</p>
                        <p class="fw-bold">$32 / 30g</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm product-card p-3">
                    <img src="<?php echo e(asset('images/matcha-whisk.jpg')); ?>" class="card-img-top" alt="Matcha Whisk">
                    <div class="card-body">
                        <h5 class="fw-bold">Matcha Whisk (Chasen)</h5>
                        <p>Handcrafted bamboo whisk for frothy blends.</p>
                        <p class="fw-bold">$12</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm product-card p-3">
                    <img src="<?php echo e(asset('images/matcha-mug.jpg')); ?>" class="card-img-top" alt="Matcha Mug">
                    <div class="card-body">
                        <h5 class="fw-bold">Matcha Mug</h5>
                        <p>Minimalist ceramic mug for every sip.</p>
                        <p class="fw-bold">$15</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Wellness Section -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="section-title">Experience Wellness with Every Sip</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold">Anti Oxidant</h5>
                <p>Boost your metabolism naturally.</p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">Relax & Focus</h5>
                <p>Calm your mind, enhance your clarity.</p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">Health & Sustainability</h5>
                <p>Eco-friendly farming, 100% organic.</p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jap_j\Herd\afl2\resources\views/home.blade.php ENDPATH**/ ?>