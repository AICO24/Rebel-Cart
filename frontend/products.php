<?php
require_once '../backend/config/database.php';
require_login();

$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? '';

$query = "SELECT * FROM products WHERE name LIKE :search OR description LIKE :search";
$params = [':search' => "%$search%"];

if ($sort === 'price_asc') {
    $query .= " ORDER BY price ASC";
}
elseif ($sort === 'price_desc') {
    $query .= " ORDER BY price DESC";
}
else {
    $query .= " ORDER BY created_at DESC";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Our Collection</h1>
        <p class="text-gray-500 mt-1">Discover our premium range of products</p>
    </div>
    
    <!-- Search & Filter -->
    <form method="GET" action="products.php" class="flex flex-col sm:flex-row gap-3">
        <div class="relative">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products..." class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-500 focus:border-brand-500 shadow-sm transition outline-none">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        <select name="sort" onchange="this.form.submit()" class="border border-gray-300 rounded-lg py-2 pl-3 pr-8 focus:ring-brand-500 focus:border-brand-500 shadow-sm transition outline-none text-gray-700 bg-white">
            <option value="">Sort by...</option>
            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
        </select>
    </form>
</div>

<?php if (empty($products)): ?>
    <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100 mt-8">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">No products found</h3>
        <p class="mt-1 text-sm text-gray-500">We couldn't find anything matching "<?php echo htmlspecialchars($search); ?>"</p>
        <div class="mt-6">
            <a href="products.php" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-brand-700 bg-brand-100 hover:bg-brand-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition">
                Clear all filters
            </a>
        </div>
    </div>
<?php
else: ?>
    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mt-6">
        <?php foreach ($products as $product): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col h-full transform hover:-translate-y-1">
                <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="block relative overflow-hidden bg-gray-50 aspect-w-4 aspect-h-3 h-64 border-b border-gray-100">
                    <img src="uploads/<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700" onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop';">
                    <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                        <span class="absolute top-3 left-3 bg-red-500 text-white text-[10px] uppercase font-bold px-3 py-1 rounded shadow-sm">Low Stock</span>
                    <?php
        endif; ?>
                    <?php if ($product['stock'] <= 0): ?>
                        <span class="absolute top-3 left-3 bg-gray-800 text-white text-[10px] uppercase font-bold px-3 py-1 rounded shadow-sm">Out of Stock</span>
                    <?php
        endif; ?>
                </a>
                <div class="p-6 flex flex-col flex-grow">
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-brand-600 transition-colors truncate" title="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h3>
                    </a>
                    <p class="text-gray-500 text-sm mt-3 line-clamp-2 mb-6 flex-grow leading-relaxed"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="flex items-center justify-between mt-auto pt-5 border-t border-gray-50">
                        <span class="text-2xl font-black text-gray-900">$<?php echo number_format($product['price'], 2); ?></span>
                        
                        <?php if ($product['stock'] > 0): ?>
                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="bg-gray-900 text-white p-3 rounded-xl hover:bg-brand-600 transition-colors shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 hover:scale-105 transform active:scale-95" aria-label="Add to cart" title="Add to Cart">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </button>
                        <?php
        else: ?>
                            <button disabled class="bg-gray-100 text-gray-400 p-3 rounded-xl cursor-not-allowed border border-gray-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </button>
                        <?php
        endif; ?>
                    </div>
                </div>
            </div>
        <?php
    endforeach; ?>
    </div>
<?php
endif; ?>

<?php require_once 'includes/footer.php'; ?>
