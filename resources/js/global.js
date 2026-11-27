import Alpine from 'alpinejs';

// Setup Alpine
window.Alpine = Alpine;

// Theme Manager
Alpine.data('themeManager', () => ({
    darkMode: true,
    init() {
        const saved = localStorage.getItem('ggl_theme');
        if (saved !== null) {
            this.darkMode = saved === 'dark';
        } else {
            this.darkMode = true; // Dark mode is default
        }
        this.applyTheme();
    },
    toggle() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('ggl_theme', this.darkMode ? 'dark' : 'light');
        this.applyTheme();
    },
    applyTheme() {
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        }
    }
}));

// Global Toast System
window.toasts = [];
window.showToast = function (message, type = 'success', duration = 4000) {
    window.dispatchEvent(new CustomEvent('toast-notify', {
        detail: { message, type, duration, id: Date.now() + Math.random() }
    }));
};

// Global Wishlist Action
window.toggleWishlist = async function (productId) {
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const url = window.GGL_ROUTES?.wishlistToggle || ((window.APP_URL || '') + '/wishlist/toggle');
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({ product_id: productId })
        });
        const data = await response.json();
        if (data.success) {
            // Update global header badge counter
            const badge = document.getElementById('global-wishlist-count');
            if (badge) {
                badge.textContent = data.count;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            }
            // Dispatch event for any reactive component
            window.dispatchEvent(new CustomEvent('wishlist-updated', {
                detail: { productId, in_wishlist: data.in_wishlist, count: data.count }
            }));
            window.showToast(data.message, data.in_wishlist ? 'success' : 'info');
            return data;
        } else {
            window.showToast(data.message || 'Error updating wishlist.', 'error');
            return null;
        }
    } catch (err) {
        console.error('Wishlist error:', err);
        window.showToast('Unable to update wishlist. Please try again.', 'error');
        return null;
    }
};

// Global Add To Cart AJAX Action
window.addToCartAjax = async function (variantId, quantity = 1) {
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const url = window.GGL_ROUTES?.cartAdd || ((window.APP_URL || '') + '/cart/add');
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({ variant_id: variantId, quantity: quantity })
        });
        const data = await response.json();
        if (data.success) {
            window.showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 600);
            return data;
        } else {
            window.showToast(data.message || 'Error adding to cart.', 'error');
            return null;
        }
    } catch (err) {
        console.error('Cart error:', err);
        window.showToast('Unable to add item to cart.', 'error');
        return null;
    }
};

Alpine.data('toastHandler', () => ({
    items: [],
    init() {
        window.addEventListener('toast-notify', (e) => {
            const toast = e.detail;
            this.items.push(toast);
            setTimeout(() => {
                this.remove(toast.id);
            }, toast.duration || 4000);
        });
    },
    remove(id) {
        this.items = this.items.filter(item => item.id !== id);
    }
}));

// Branded Loading Screen Dismissal
window.addEventListener('DOMContentLoaded', () => {
    const loader = document.getElementById('ggl-loading-screen');
    if (loader) {
        setTimeout(() => {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500);
        }, 300);
    }
});

Alpine.start();
