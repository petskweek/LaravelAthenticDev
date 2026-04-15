<?php $__env->startSection('title', 'AuthenticDev - Product List'); ?>

<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .container-box {
            margin-top: 40px;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }

        .table th {
            background: #f1f3f5;
        }

        .btn-sm {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container container-box">

    <div class="card p-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Product List</h2>

            <div class="d-flex gap-2">
                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary btn-sm">
                    + Add Product
                </a>

                <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-outline-primary btn-sm">
                    + Add Category
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($product->name); ?></td>
                        <td>₱<?php echo e(number_format($product->price, 2)); ?></td>
                        <td>
                            <span class="badge bg-secondary">
                                <?php echo e($product->category->name); ?>

                            </span>
                        </td>

                        <td>
                            <a href="<?php echo e(route('products.edit', $product->id)); ?>"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="<?php echo e(route('products.destroy', $product->id)); ?>"
                                  method="POST"
                                  class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

</body>
</html>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DORVYN'S GAMING!\Documents\Product-Inventory-Management-main\resources\views/products/index.blade.php ENDPATH**/ ?>