<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Welcome'; ?> - Waine</title>
    <link rel="stylesheet" href="<?php echo asset('css/app.css'); ?>">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1><a href="/">Waine</a></h1>
            </div>
            <ul class="nav-links">
                <li><a href="/" class="<?php echo Route::currentRouteName() == 'home' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="/products" class="<?php echo Route::currentRouteName() == 'products' ? 'active' : ''; ?>">Products & Services</a></li>
                <li><a href="/about" class="<?php echo Route::currentRouteName() == 'about' ? 'active' : ''; ?>">About Us</a></li>
                <li><a href="/contact" class="<?php echo Route::currentRouteName() == 'contact' ? 'active' : ''; ?>">Contact Us</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <?php echo isset($content) ? $content : ''; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Waine. All rights reserved.</p>
        </div>
    </footer>

    <script src="<?php echo asset('js/app.js'); ?>"></script>
</body>
</html>
