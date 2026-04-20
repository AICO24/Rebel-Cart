<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rebel Cart</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-brand-600 tracking-wider">REBEL CART</a>
                </div>
                <!-- Links -->
                <div class="flex items-center space-x-6">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="text-gray-500 text-sm hidden md:inline">Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></span>
                        <a href="products.php" class="text-gray-700 hover:text-brand-600 font-medium transition duration-150">Shop</a>
                        <a href="add-product.php" class="text-gray-700 hover:text-brand-600 font-medium transition duration-150">Add Product</a>
                        <a href="cart.php" class="text-gray-700 hover:text-brand-600 font-medium transition duration-150 relative">
                            Cart
                            <span id="cart-count-badge" class="absolute -top-2 -right-3 bg-red-500 text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center hidden">0</span>
                        </a>
                        <a href="logout.php" class="text-gray-500 hover:text-red-600 font-medium transition duration-150">Logout</a>
                    <?php
else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-brand-600 font-medium transition duration-150">Login</a>
                        <a href="signup.php" class="bg-brand-600 text-white px-5 py-2 rounded-lg shadow hover:bg-brand-700 hover:shadow-lg font-medium transition duration-150">Sign Up</a>
                    <?php
endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Container -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
