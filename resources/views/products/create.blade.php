<!-- resources/views/products/create.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>
    @vite('resources/css/product-item.css') <!-- Ensure the CSS is included -->
</head>
<body>
    <div class="form-container">
        <h1>Create a New Product</h1>
        <form action="{{ route('products.store') }}" method="post">
            @csrf

            <!-- Product Name -->
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Product Quantity -->
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}">
                @error('quantity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Product Description -->
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="form-group">
                <input type="submit" value="Create Product">
            </div>
        </form>

        <div class="links">
            <a href="{{ route('products.index') }}">Back to all product list</a>
        </div>
    </div>
</body>
</html>
