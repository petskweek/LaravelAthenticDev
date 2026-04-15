<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>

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

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2 class="mb-0">Edit Product</h2>

        <!-- Back Button -->
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            ← Back
        </a>
    </div>

    <div class="card p-4">

        <form method="POST" action="{{ route('products.update', $product->id) }}">
            @csrf
            @method('PUT')

            <!-- Product Name -->
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="name"
                       value="{{ $product->name }}"
                       class="form-control"
                       required>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number"
                       name="price"
                       value="{{ $product->price }}"
                       class="form-control"
                       step="0.01"
                       required>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option disabled selected>
                        {{ $categories->count() ? '-- Select Category --' : 'No categories available' }}
                    </option>
                    @forelse($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @empty
                        <option disabled>No categories added yet</option>
                    @endforelse
                </select>
                @if($categories->isEmpty())
                    <div class="form-text">
                        No categories found. <a href="{{ route('categories.create') }}">Add one now</a>.
                    </div>
                @endif
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    Update Product
                </button>

                <a href="{{ route('products.index') }}" class="btn btn-light border px-4">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>