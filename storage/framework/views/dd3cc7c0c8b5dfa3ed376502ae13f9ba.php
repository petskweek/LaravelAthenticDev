<?php $__env->startSection('title', 'AuthenticDev - Home'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .hero {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
        background: radial-gradient(circle at top left, rgba(79, 70, 229, 0.18), transparent 25%),
            radial-gradient(circle at bottom right, rgba(99, 102, 241, 0.14), transparent 25%),
            linear-gradient(180deg, #f8fbff 0%, #eef2ff 100%);
    }

    .hero-card {
        max-width: 900px;
        width: 100%;
        border: none;
        border-radius: 2rem;
        box-shadow: 0 32px 80px rgba(15, 23, 42, 0.12);
        padding: 2.5rem;
        text-align: center;
        overflow: hidden;
        position: relative;
        background: rgba(255, 255, 255, 0.96);
    }

    .hero-card::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.16);
    }

    .hero-card::after {
        content: '';
        position: absolute;
        bottom: -30px;
        left: -40px;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(79, 70, 229, 0.11);
    }

    .hero-title {
        font-size: clamp(2.5rem, 4vw, 3.6rem);
        font-weight: 800;
        letter-spacing: -0.04em;
        margin-bottom: 1rem;
    }

    .hero-subtitle {
        color: #4b5563;
        margin-bottom: 2rem;
        line-height: 1.85;
        font-size: 1.1rem;
    }

    .btn-card {
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        font-weight: 600;
        transition: transform 0.25s ease;
    }

    .btn-card:hover {
        transform: translateY(-3px);
    }

    .feature-box {
        background: white;
        border-radius: 1.5rem;
        padding: 1.4rem;
        box-shadow: 0 24px 55px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(79, 70, 229, 0.08);
    }

    .feature-box h5 {
        font-weight: 700;
        margin-bottom: 0.75rem;
    }

    .feature-box p {
        color: #6b7280;
        margin-bottom: 0;
    }
</style>

<div class="hero">
    <div class="card hero-card">

        <h1 class="hero-title">
            Welcome to <span class="text-primary">AuthenticDev</span>
        </h1>

        <p class="hero-subtitle">
            A modern product and inventory dashboard designed to keep your categories, stock, and pricing organized.
        </p>

        <div class="row g-3 mt-4">
            <div class="col-md-6">
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-card w-100">
                    📦 View Products
                </a>
            </div>
            <div class="col-md-6">
                <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-outline-primary btn-card w-100">
                    🗂 View Categories
                </a>
            </div>
        </div>

        <div class="row g-3 mt-4">
            <div class="col-md-4">
                <div class="feature-box">
                    <h5>Easy management</h5>
                    <p>Fast category and product workflows with a clean, friendly interface.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <h5>Visual insight</h5>
                    <p>Bright cards, soft gradients, and subtle motion make every page feel alive.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <h5>Built for speed</h5>
                    <p>Navigate inventory actions quickly with intuitive controls and clear feedback.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DORVYN'S GAMING!\Documents\Product-Inventory-Management-main\resources\views/welcome.blade.php ENDPATH**/ ?>