<?php
require_once '../backend/config/database.php';
require_login();

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $total_amount = $_POST['total_amount'] ?? 0;

    if ($total_amount <= 0) {
        header("Location: cart.php");
        exit();
    }

    try {
        $pdo->beginTransaction();

        // Fetch cart items
        $stmt = $pdo->prepare("SELECT product_id, quantity FROM carts WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $cart_items = $stmt->fetchAll();

        if (empty($cart_items)) {
            throw new Exception("Cart is empty");
        }

        // Create order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'completed')");
        $stmt->execute([$user_id, $total_amount]);
        $order_id = $pdo->lastInsertId();

        // Move to order_items and reduce stock
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt_price = $pdo->prepare("SELECT price FROM products WHERE id = ?");

        foreach ($cart_items as $item) {
            $stmt_price->execute([$item['product_id']]);
            $product_price = $stmt_price->fetchColumn();

            $stmt_item->execute([$order_id, $item['product_id'], $item['quantity'], $product_price]);
            $stmt_stock->execute([$item['quantity'], $item['product_id']]);
        }

        // Clear cart
        $stmt = $pdo->prepare("DELETE FROM carts WHERE user_id = ?");
        $stmt->execute([$user_id]);

        $pdo->commit();
        $order_success = true;
    }
    catch (Exception $e) {
        $pdo->rollBack();
        $order_success = false;
        $error_message = "There was an issue processing your order. Please try again.";
    }
}
else {
    header("Location: cart.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="max-w-3xl mx-auto w-full mt-10">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center relative overflow-hidden">
        <?php if (isset($order_success) && $order_success): ?>
            <!-- Success Background Deco -->
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-green-50 rounded-full mix-blend-multiply flex-none opacity-50"></div>
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-green-50 rounded-full mix-blend-multiply flex-none opacity-50"></div>
            
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8 relative z-10">
                <svg class="h-12 w-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight relative z-10">Order Placed!</h1>
            <p class="text-gray-500 text-lg mb-10 max-w-lg mx-auto relative z-10">Thank you for your purchase. We've received your order <strong>#<?php echo $order_id; ?></strong> and are getting it ready to be shipped.</p>
            
            <div class="space-x-4 relative z-10">
                <a href="products.php" class="inline-flex items-center justify-center px-8 py-3 border border-brand-600 text-brand-600 rounded-xl shadow-sm hover:shadow-md text-base font-bold hover:bg-brand-50 transition transform hover:-translate-y-0.5">
                    Continue Shopping
                </a>
            </div>
        <?php
else: ?>
            <!-- Error Background Deco -->
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-red-50 rounded-full mix-blend-multiply flex-none opacity-50"></div>
            
            <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-8 relative z-10">
                <svg class="h-12 w-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight relative z-10">Order Failed</h1>
            <p class="text-gray-500 text-lg mb-10 max-w-lg mx-auto relative z-10"><?php echo htmlspecialchars($error_message ?? ''); ?></p>
            
            <div class="relative z-10">
                <a href="cart.php" class="inline-flex items-center justify-center px-8 py-3 border border-transparent rounded-xl shadow-sm hover:shadow-md text-base font-bold text-white bg-brand-600 hover:bg-brand-700 transition transform hover:-translate-y-0.5">
                    Return to Cart
                </a>
            </div>
        <?php
endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
