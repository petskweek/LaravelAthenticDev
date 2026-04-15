<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>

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

        .form-control {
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

        <h2 class="mb-0">Edit Category</h2>

        <!-- Back Button -->
        <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-outline-secondary">
            ← Back
        </a>
    </div>

    <!-- Card -->
    <div class="card p-4">

        <form method="POST" action="<?php echo e(route('categories.update', $category->id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text"
                       name="name"
                       value="<?php echo e($category->name); ?>"
                       class="form-control"
                       placeholder="Enter category name"
                       required>
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    Update Category
                </button>

                <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-light border px-4">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html><?php /**PATH C:\Users\DORVYN'S GAMING!\Documents\Product-Inventory-Management-main\resources\views/categories/edit.blade.php ENDPATH**/ ?>