document.addEventListener('DOMContentLoaded', () => {
    updateCartBadge();
});

function updateCartBadge() {
    fetch('../backend/api/cart_action.php?action=count')
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('cart-count-badge');
            if (badge) {
                if (data.success && data.count > 0) {
                    badge.textContent = data.count > 99 ? '99+' : data.count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }
        });
}

function addToCart(productId) {
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);
    formData.append('quantity', 1);

    fetch('../backend/api/cart_action.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                updateCartBadge();
            } else {
                showToast(data.message || 'Error adding to cart', 'error');
                if (data.message === 'Please log in first.') {
                    setTimeout(() => { window.location.href = 'login.php'; }, 1500);
                }
            }
        });
}

function addToCartDetail(productId) {
    const qty = document.getElementById('qty').value;
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);
    formData.append('quantity', qty);

    fetch('../backend/api/cart_action.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                updateCartBadge();
            } else {
                showToast(data.message || 'Error adding to cart', 'error');
            }
        });
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const borderClass = type === 'success' ? 'border-green-500' : 'border-red-500';
    const bgClass = type === 'success' ? 'bg-white' : 'bg-white';
    const textClass = type === 'success' ? 'text-gray-900' : 'text-gray-900';
    const iconBase = type === 'success'
        ? '<div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center"><svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>'
        : '<div class="flex-shrink-0 w-10 h-10 rounded-full bg-red-100 flex items-center justify-center"><svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></div>';

    toast.className = `flex items-center w-full max-w-sm p-4 space-x-4 rounded-xl shadow-xl border-l-4 ${borderClass} ${bgClass} transform transition-all duration-300 translate-y-8 opacity-0 z-50 pointer-events-auto`;
    toast.innerHTML = `
        ${iconBase}
        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold ${textClass}">${type === 'success' ? 'Success' : 'Error'}</p>
            <p class="text-sm text-gray-500 truncate">${message}</p>
        </div>
        <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-transparent text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 transition" onclick="this.parentElement.remove()">
            <span class="sr-only">Close</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    `;

    container.appendChild(toast);

    // Animate in
    requestAnimationFrame(() => {
        setTimeout(() => {
            toast.classList.remove('translate-y-8', 'opacity-0');
        }, 10);
    });

    // Auto remove
    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-x-[120%]');
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}
