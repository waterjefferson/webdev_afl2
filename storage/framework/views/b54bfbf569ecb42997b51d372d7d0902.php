

<?php $__env->startSection('content'); ?>
<section class="products">
    <h2>Produk Kami</h2>
    <div class="product-list">
        <div class="product-card">
            <img src="<?php echo e(asset('images/matcha1.jpg')); ?>" alt="Matcha Latte">
            <h3>Matcha Latte</h3>
            <p>Kombinasi sempurna antara matcha halus dan susu segar, menghadirkan rasa lembut dan aroma khas matcha.</p>
        </div>
        <div class="product-card">
            <img src="<?php echo e(asset('images/matcha2.jpg')); ?>" alt="Cold Brew Matcha">
            <h3>Cold Brew Matcha</h3>
            <p>Diseduh dingin selama 12 jam untuk menghasilkan rasa yang ringan, segar, dan penuh energi.</p>
        </div>
        <div class="product-card">
            <img src="<?php echo e(asset('images/matcha3.jpg')); ?>" alt="Matcha Original">
            <h3>Matcha Original</h3>
            <p>Serbuk matcha murni 100% dari Uji, Kyoto — nikmati keaslian rasa teh hijau Jepang.</p>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jap_j\Herd\afl2\resources\views/products.blade.php ENDPATH**/ ?>