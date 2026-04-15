<nav class="navbar navbar-expand-lg header-navbar text-white py-3 sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('products.index')); ?>">
            AuthenticDev Product Management
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse"
         data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('/')); ?>">Home </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('products.index')); ?>">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('categories.index')); ?>">Categories</a>
                </li>
            </ul>
        </div>
    </div>
</nav><?php /**PATH C:\Users\DORVYN'S GAMING!\Documents\Product-Inventory-Management-main\resources\views/partials/header.blade.php ENDPATH**/ ?>