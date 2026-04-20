<?php
require_once '../backend/config/database.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: products.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: products.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="mb-8">
    <a href="products.php" class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-brand-600 transition-colors">
        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Products
    </a>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mt-4">
    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-100">
        <!-- Image Gallery -->
        <div class="bg-white p-8 md:p-12 flex items-center justify-center relative group">
            <img src="uploads/<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="max-w-full h-auto object-cover max-h-[500px] rounded-2xl shadow-sm transform group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop';">
            
            <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                <span class="absolute top-8 left-8 bg-red-500 text-white text-xs uppercase font-bold px-4 py-1.5 rounded-full shadow-md">Low Stock</span>
            <?php
endif; ?>
            <?php if ($product['stock'] <= 0): ?>
                <span class="absolute top-8 left-8 bg-gray-800 text-white text-xs uppercase font-bold px-4 py-1.5 rounded-full shadow-md">Sold Out</span>
            <?php
endif; ?>
        </div>
        
        <!-- Details -->
        <div class="p-8 md:p-12 xl:p-16 flex flex-col justify-center bg-gray-50">
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight leading-tight mb-4"><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="text-4xl font-extrabold text-brand-600 mb-8">$<?php echo number_format($product['price'], 2); ?></p>
            
            <div class="prose prose-brand text-gray-600 mb-10 whitespace-pre-line text-lg leading-relaxed">
                <?php echo htmlspecialchars($product['description']); ?>
            </div>

            <hr class="border-gray-200 mb-8">

            <div class="mt-auto">
                <form id="add-to-cart-form" onsubmit="event.preventDefault(); addToCartDetail(<?php echo $product['id']; ?>);" class="flex flex-col sm:flex-row gap-5">
                    <div class="flex items-center border-2 border-gray-200 hover:border-brand-300 rounded-xl overflow-hidden w-full sm:w-40 bg-white transition-colors h-14">
                        <button type="button" onclick="decrementQty()" class="px-5 text-gray-500 hover:text-brand-600 hover:bg-gray-50 transition h-full focus:outline-none flex items-center justify-center font-bold text-xl">-</button>
                        <input type="number" id="qty" name="quantity" value="1" min="1" max="<?php echo $product['stock'] > 0 ? $product['stock'] : 1; ?>" class="w-full text-center border-none focus:ring-0 text-gray-900 font-bold p-0 text-lg" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?> readonly>
                        <button type="button" onclick="incrementQty(<?php echo $product['stock']; ?>)" class="px-5 text-gray-500 hover:text-brand-600 hover:bg-gray-50 transition h-full focus:outline-none flex items-center justify-center font-bold text-xl">+</button>
                    </div>
                    
                    <button type="submit" class="flex-grow flex justify-center items-center py-0 px-8 rounded-xl shadow-md text-lg font-bold text-white <?php echo $product['stock'] > 0 ? 'bg-brand-600 hover:bg-brand-700 hover:shadow-xl transform hover:-translate-y-0.5 border border-transparent' : 'bg-gray-300 text-gray-500 cursor-not-allowed'; ?> transition-all duration-200 h-14" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                        <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <?php echo $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock'; ?>
                    </button>
                </form>
                
                <p class="text-sm text-gray-500 mt-6 flex items-center justify-center sm:justify-start">
                    <svg class="w-4 h-4 mr-1.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Secure checkout with pure PHP sessions
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function incrementQty(max) {
    let input = document.getElementById('qty');
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    } else {
        showToast("Maximum stock limit reached", "error");
    }
}
function decrementQty() {
    let input = document.getElementById('qty');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
