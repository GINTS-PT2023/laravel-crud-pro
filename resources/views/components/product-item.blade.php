<!-- resources/views/components/product-item.blade.php -->
<li class="product-item">
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->description }}</p>
    <a href="/products/{{ $product->id }}">Show</a>
    <a href="/products/{{ $product->id }}/edit">Edit</a>
    <form action="/products/{{ $product->id }}" method="post">
        @csrf
        @method('DELETE')
        <input type="submit" value="Delete">
    </form>
</li>
