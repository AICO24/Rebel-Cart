<?php
require_once '../backend/config/database.php';
require_login();

$user_id = $_SESSION['user_id'];

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.image_url, p.stock 
    FROM carts c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$subtotal = 0;
foreach ($cart_items as $item) {
    // Ensuring we don't display a price for more items than exist in stock (safety net)
    $actual_qty = min($item['quantity'], $item['stock']);
    $subtotal += $item['price'] * $actual_qty;
}
$tax = $subtotal * 0.10; // 10% tax
$total = $subtotal + $tax;

require_once 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Shopping Cart</h1>
    <p class="text-gray-500 mt-1">Review your items before checkout</p>
</div>

<?php if (empty($cart_items)): ?>
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center mt-8">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h3>
        <p class="text-gray-500 mb-8">Looks like you haven't added anything to your cart yet.</p>
        <a href="products.php" class="inline-flex items-center justify-center px-8 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-brand-600 hover:bg-brand-700 transition transform hover:-translate-y-0.5">
            Start Shopping
        </a>
    </div>
<?php
else: ?>
    <div class="flex flex-col lg:flex-row gap-8 mt-6">
        <!-- Cart Items -->
        <div class="lg:w-2/3">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <ul class="divide-y divide-gray-100">
                    <?php foreach ($cart_items as $item): ?>
                        <li class="p-6 sm:p-8 flex flex-col sm:flex-row items-center sm:items-start gap-6 hover:bg-gray-50 transition" id="cart-item-<?php echo $item['cart_id']; ?>">
                            <div class="flex-shrink-0 w-32 h-32 bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                                <img src="uploads/<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-full h-full object-cover">
                            </div>
                            
                            <div class="flex-1 flex flex-col items-center sm:items-start text-center sm:text-left w-full h-full justify-between">
                                <div class="w-full flex flex-col sm:flex-row justify-between">
                                    <div class="text-left max-w-[14rem] sm:max-w-[15rem] md:max-w-xs">
                                        <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">
                                            <a href="product-detail.php?id=<?php echo $item['product_id']; ?>" class="hover:text-brand-600 transition" title="<?php echo htmlspecialchars($item['name']); ?>">
                                                <?php echo htmlspecialchars($item['name']); ?>
                                            </a>
                                        </h3>
                                        <p class="text-brand-600 font-bold">$<?php echo number_format($item['price'], 2); ?></p>
                                        
                                        <?php if ($item['quantity'] > $item['stock']): ?>
                                            <p class="text-red-500 text-xs mt-2 font-semibold">Only <?php echo $item['stock']; ?> available. Adjusted to max stock.</p>
                                        <?php
        endif; ?>
                                    </div>
                                    <div class="mt-4 sm:mt-0 flex items-center justify-center">
                                        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm h-10">
                                            <button onclick="updateCart(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] - 1; ?>)" class="px-4 text-gray-500 hover:text-brand-600 hover:bg-gray-50 transition h-full focus:outline-none flex items-center justify-center font-bold disabled:opacity-50" <?php echo $item['quantity'] <= 1 ? 'disabled' : ''; ?>>-</button>
                                            <span class="px-2 font-bold text-gray-900 border-x border-gray-200 bg-gray-50 min-w-[3rem] text-center h-full flex items-center justify-center"><?php echo min($item['quantity'], $item['stock']); ?></span>
                                            <button onclick="updateCart(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] + 1; ?>)" class="px-4 text-gray-500 hover:text-brand-600 hover:bg-gray-50 transition h-full focus:outline-none flex items-center justify-center font-bold disabled:opacity-50" <?php echo $item['quantity'] >= $item['stock'] ? 'disabled' : ''; ?>>+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 w-full flex justify-between items-center border-t border-gray-100 pt-4">
                                    <p class="text-gray-900 font-bold">Subtotal: $<?php echo number_format($item['price'] * min($item['quantity'], $item['stock']), 2); ?></p>
                                    <button onclick="removeCartItem(<?php echo $item['cart_id']; ?>)" class="text-red-500 hover:text-red-700 font-bold text-sm flex items-center transition p-2 rounded-lg hover:bg-red-50 active:bg-red-100">
                                        <svg class="h-4 w-4 mr-1.5 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </li>
                    <?php
    endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:w-1/3">
            <div class="bg-gray-50 rounded-3xl shadow-sm border border-gray-200 p-8 sticky top-24">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6 text-sm md:text-base">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-bold text-gray-900">$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Tax (10%)</span>
                        <span class="font-bold text-gray-900">$<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span class="font-bold text-green-600">Free</span>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-6 mb-8">
                    <div class="flex justify-between items-end">
                        <span class="text-lg font-bold text-gray-900">Total</span>
                        <span class="text-3xl font-black text-brand-600">$<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
                
                <form action="checkout.php" method="POST">
                    <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                    <button type="submit" class="w-full flex justify-center items-center py-4 px-8 border border-transparent rounded-xl shadow-md text-lg font-bold text-white bg-brand-600 hover:bg-brand-700 hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 <?php echo $total <= 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>" <?php echo $total <= 0 ? 'disabled' : ''; ?>>
                        Proceed to Checkout
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php
endif; ?>

<script>
function updateCart(cartId, quantity) {
    if (quantity < 1) return;
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);

    fetch('cart_action.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            showToast(data.message || 'Error updating cart', 'error');
        }
    });
}

function removeCartItem(cartId) {
    if (!confirm('Are you sure you want to remove this item?')) return;
    
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('cart_id', cartId);

    fetch('cart_action.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            showToast(data.message || 'Error removing item', 'error');
        }
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
