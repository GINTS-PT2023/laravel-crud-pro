<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PHP Laravel CRUD pro-version</title>

    <!-- Vite CSS -->
    @vite('resources/css/home.css')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header Section -->
    <header class="home-header">
        <div class="container">
            <nav>
                <div class="logo">
                    <a href="/">
                        Gints Brunovskis
                    </a>
                </div>
                <div class="nav-links">
                    <ul>
                        <li><a href="/products">Products Table</a></li>
                        <li><a href="{{ route('products.create') }}">Create Product</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="home-main">
        <div class="container">
            <h1>Welcome to the Laravel CRUD Pro Version</h1>
            <p class="intro-text">Manage your products efficiently with this simple Laravel application.</p>
            
            <!-- Call to Action Buttons -->
            <div class="cta-buttons">
                <a href="/products" class="btn btn-primary">View Products</a>
                <a href="{{ route('products.create') }}" class="btn btn-secondary">Add New Product</a>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="home-footer">
        <div class="container">
            <p>&copy; 2025 Your Company. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Vite JS -->
    @vite('resources/js/home.js')
</body>
</html>
