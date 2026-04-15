<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .form-control, .form-select {
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2 class="mb-0">Add Product</h2>

        <!-- Back Button -->
        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary">
            ← Back
        </a>
    </div>

    <!-- Success Message -->
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="card p-4">

        <form action="<?php echo e(route('products.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter product name"
                       required>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       step="0.01"
                       placeholder="Enter price"
                       required>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option disabled selected>
                        <?php echo e($categories->count() ? '-- Select Category --' : 'No categories available'); ?>

                    </option>
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($category->id); ?>">
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option disabled>No categories added yet</option>
                    <?php endif; ?>
                </select>
                <?php if($categories->isEmpty()): ?>
                    <div class="form-text">
                        No categories found. <a href="<?php echo e(route('categories.create')); ?>">Add one now</a>.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    Save Product
                </button>

                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-light border px-4">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html><?php /**PATH C:\Users\DORVYN'S GAMING!\Documents\Product-Inventory-Management-main\resources\views/products/create.blade.php ENDPATH**/ ?>