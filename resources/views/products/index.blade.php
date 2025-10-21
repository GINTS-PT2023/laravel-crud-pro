<!-- resources/views/products/index.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    @vite('resources/css/product-item.css') <!-- Load the component-specific CSS -->
</head>
<body>

    <h1>Product List</h1>

    <ul>
        @foreach ($products as $product)
            <x-product-item :product="$product" />
        @endforeach
    </ul>

    <div class="links">
        <a href="{{ route('products.create') }}">Create new product</a>
        <a href="/">Home</a>
    </div>

</body>
</html>
