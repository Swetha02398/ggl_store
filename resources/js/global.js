import Alpine from 'alpinejs';

// Setup Alpine
window.Alpine = Alpine;

// Theme Manager
Alpine.data('themeManager', () => ({
    darkMode: true,
    themeColor: 'gold', // 'gold' | 'green' | 'ivory' | 'navy'
    themeMenu: false,
    themes: [
        { id: 'gold', name: 'Royal Gold', badge: 'Classic Luxury', swatch: 'from-amber-400 to-yellow-500', icon: '👑' },
        { id: 'green', name: 'Golden Green', badge: 'Signature Leaf', swatch: 'from-emerald-600 to-green-400', icon: '🌿' },
        { id: 'ivory', name: 'Warm Ivory', badge: 'Organic Olive', swatch: 'from-amber-300 via-lime-600 to-emerald-700', icon: '🌾' },
        { id: 'navy', name: 'Midnight Navy', badge: 'Royal Sapphire', swatch: 'from-blue-600 via-indigo-600 to-amber-400', icon: '💎' },
    ],
    init() {
        const saved = localStorage.getItem('ggl_theme');
        if (saved !== null) {
            this.darkMode = saved === 'dark';
        } else {
            this.darkMode = true; // Dark mode is default
        }

        const savedColor = localStorage.getItem('ggl_theme_color');
        if (['gold', 'green', 'ivory', 'navy'].includes(savedColor)) {
            this.themeColor = savedColor;
        } else {
            this.themeColor = 'gold'; // Default Royal Gold
        }

        this.applyTheme();
    },
    toggle() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('ggl_theme', this.darkMode ? 'dark' : 'light');
        this.applyTheme();
    },
    setThemeColor(color) {
        if (['gold', 'green', 'ivory', 'navy'].includes(color)) {
            this.themeColor = color;
            localStorage.setItem('ggl_theme_color', color);
            this.applyTheme();
            this.themeMenu = false;
        }
    },
    get currentThemeName() {
        const found = this.themes.find(t => t.id === this.themeColor);
        return found ? found.name : 'Royal Gold';
    },
    applyTheme() {
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        }

        document.documentElement.classList.remove('theme-gold', 'theme-green', 'theme-ivory', 'theme-navy');
        document.documentElement.classList.add('theme-' + this.themeColor);
        document.documentElement.setAttribute('data-theme-color', this.themeColor);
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

// Global Buy Now AJAX Action (Adds to cart & navigates straight to checkout)
window.buyNowAjax = async function (variantId, quantity = 1) {
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const url = window.GGL_ROUTES?.cartAdd || ((window.APP_URL || '') + '/cart/add');
        const checkoutUrl = window.GGL_ROUTES?.checkout || ((window.APP_URL || '') + '/checkout');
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
            window.location.href = checkoutUrl;
            return data;
        } else {
            window.showToast(data.message || 'Error processing request.', 'error');
            return null;
        }
    } catch (err) {
        console.error('Buy Now error:', err);
        window.showToast('Unable to proceed to checkout.', 'error');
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

// Collection Showcase Tabbed Component
export function createCollectionShowcase(config = {}) {
    return {
        availableTabs: config.availableTabs || ['best_sellers', 'new', 'featured'],
        activeTab: config.defaultTab || 'best_sellers',
        viewAllUrls: config.viewAllUrls || {},
        minHeight: 'auto',
        indicatorStyle: {
            transform: 'translateX(0px)',
            width: '0px'
        },

        init() {
            try {
                const saved = sessionStorage.getItem('ggl_collection_active_tab');
                if (saved && this.availableTabs.includes(saved)) {
                    this.activeTab = saved;
                }
            } catch (e) {}

            this.updateIndicator();
            this.updateMinHeight();
            this.$nextTick(() => {
                this.updateIndicator();
                this.updateMinHeight();
            });
            setTimeout(() => {
                this.updateIndicator();
                this.updateMinHeight();
            }, 100);
        },

        setTab(tabKey) {
            if (!this.availableTabs.includes(tabKey)) return;
            this.activeTab = tabKey;

            try {
                sessionStorage.setItem('ggl_collection_active_tab', tabKey);
            } catch (e) {}

            this.$nextTick(() => {
                this.updateIndicator();
                this.updateMinHeight();
            });
        },

        nextTab() {
            const idx = this.availableTabs.indexOf(this.activeTab);
            const nextIdx = (idx + 1) % this.availableTabs.length;
            this.setTab(this.availableTabs[nextIdx]);
            this.focusActiveTab();
        },

        prevTab() {
            const idx = this.availableTabs.indexOf(this.activeTab);
            const prevIdx = (idx - 1 + this.availableTabs.length) % this.availableTabs.length;
            this.setTab(this.availableTabs[prevIdx]);
            this.focusActiveTab();
        },

        firstTab() {
            if (this.availableTabs.length > 0) {
                this.setTab(this.availableTabs[0]);
                this.focusActiveTab();
            }
        },

        lastTab() {
            if (this.availableTabs.length > 0) {
                this.setTab(this.availableTabs[this.availableTabs.length - 1]);
                this.focusActiveTab();
            }
        },

        focusActiveTab() {
            this.$nextTick(() => {
                const btn = this.$refs['tabBtn_' + this.activeTab];
                if (btn && typeof btn.focus === 'function') {
                    btn.focus();
                }
            });
        },

        updateIndicator() {
            const activeBtn = this.$refs['tabBtn_' + this.activeTab];
            const tabList = this.$refs.tabList;
            if (!activeBtn || !tabList) return;

            const listRect = tabList.getBoundingClientRect();
            const btnRect = activeBtn.getBoundingClientRect();
            const left = btnRect.left - listRect.left + tabList.scrollLeft;
            const width = btnRect.width;

            this.indicatorStyle = {
                transform: `translateX(${left}px)`,
                width: `${width}px`
            };
        },

        updateMinHeight() {
            const container = this.$refs.panelsContainer;
            if (!container) return;

            const panels = container.querySelectorAll('.collection-tabpanel');
            let maxHeight = 0;

            panels.forEach(panel => {
                const isHidden = (panel.style.display === 'none' || panel.hasAttribute('hidden') || panel.classList.contains('hidden'));
                if (isHidden) {
                    panel.style.visibility = 'hidden';
                    panel.style.display = 'block';
                    panel.style.position = 'absolute';
                    panel.style.top = '-9999px';
                    panel.style.left = '0';
                    panel.style.width = '100%';
                }

                const height = panel.offsetHeight;
                if (height > maxHeight) {
                    maxHeight = height;
                }

                if (isHidden) {
                    panel.style.visibility = '';
                    panel.style.display = '';
                    panel.style.position = '';
                    panel.style.top = '';
                    panel.style.left = '';
                    panel.style.width = '';
                }
            });

            if (maxHeight > 0) {
                this.minHeight = `${maxHeight}px`;
            }
        },

        onResize() {
            this.updateIndicator();
            this.updateMinHeight();
        }
    };
}

window.collectionShowcase = createCollectionShowcase;
Alpine.data('collectionShowcase', createCollectionShowcase);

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

// =========================================================================
// Global Frontend Form Validation Engine
// Handles all forms across the storefront and admin panel with inline red text
// =========================================================================
window.GGLValidator = {
    isTamil() {
        return document.documentElement.lang === 'ta';
    },

    cleanLabel(text) {
        if (!text) return '';
        return text
            .replace(/[*:\(\)]/g, '')
            .replace(/\(English\)/gi, '')
            .replace(/\(Tamil\)/gi, '')
            .replace(/\(Optional\)/gi, '')
            .replace(/_ta/gi, '')
            .replace(/\s+/g, ' ')
            .trim();
    },

    cleanName(name) {
        if (!name) return 'This field';
        const clean = name
            .replace(/\[\d*\]/g, ' ')
            .replace(/variants\s*/gi, 'Variant ')
            .replace(/_/g, ' ')
            .replace(/[\[\]]/g, ' ')
            .trim();
        return clean.charAt(0).toUpperCase() + clean.slice(1);
    },

    getFieldLabel(field) {
        if (field.dataset.label) return field.dataset.label;

        // Try label by 'for'
        if (field.id) {
            const labelFor = document.querySelector(`label[for="${field.id}"]`);
            if (labelFor && labelFor.textContent.trim()) {
                return this.cleanLabel(labelFor.textContent);
            }
        }

        // Try parent or container label
        const container = field.closest('.w-full, .space-y-4, .space-y-5, div');
        if (container) {
            const labelEl = container.querySelector('label');
            if (labelEl && labelEl.textContent.trim() && !labelEl.contains(field)) {
                return this.cleanLabel(labelEl.textContent);
            }
        }

        // Try placeholder
        if (field.placeholder && field.placeholder.length > 2 && !field.placeholder.includes('••••')) {
            return this.cleanLabel(field.placeholder);
        }

        // Fallback to name
        if (field.name) {
            return this.cleanName(field.name);
        }

        return this.isTamil() ? 'இப்புலம்' : 'This field';
    },

    validateField(field) {
        if (!field || field.disabled || field.type === 'hidden' || field.type === 'submit' || field.type === 'button' || field.type === 'reset') {
            return { valid: true };
        }

        // Allow skipping elements with data-no-validate
        if (field.dataset.noValidate !== undefined || field.classList.contains('no-validate')) {
            return { valid: true };
        }

        // Check if field is inside a hidden tab/accordion with display none
        if (field.offsetParent === null && field.type !== 'file') {
            return { valid: true };
        }

        const isTa = this.isTamil();
        const isRequired = field.hasAttribute('required') || 
                           field.getAttribute('aria-required') === 'true' || 
                           field.dataset.required === 'true';
        const label = this.getFieldLabel(field);
        const val = field.value !== undefined ? field.value.trim() : '';

        // 1. Checkbox required
        if (field.type === 'checkbox') {
            if (isRequired && !field.checked) {
                return { 
                    valid: false, 
                    message: isTa ? 'தொடர இந்த தேர்வுப்பெட்டியைத் தேர்ந்தெடுக்கவும்.' : 'Please check this box to continue.' 
                };
            }
            return { valid: true };
        }

        // 2. Radio group required
        if (field.type === 'radio') {
            if (isRequired && field.name) {
                const group = field.form 
                    ? field.form.querySelectorAll(`input[name="${field.name}"]`) 
                    : document.querySelectorAll(`input[name="${field.name}"]`);
                const anyChecked = Array.from(group).some(r => r.checked);
                if (!anyChecked) {
                    return { 
                        valid: false, 
                        message: isTa ? `${label} தேர்வு செய்யவும்.` : `Please select an option for ${label}.` 
                    };
                }
            }
            return { valid: true };
        }

        // 3. File input
        if (field.type === 'file') {
            if (isRequired && (!field.files || field.files.length === 0)) {
                return { 
                    valid: false, 
                    message: isTa ? 'பதிவேற்ற ஒரு கோப்பைத் தேர்ந்தெடுக்கவும்.' : 'Please choose a file to upload.' 
                };
            }
            return { valid: true };
        }

        // 4. Select dropdown
        if (field.tagName === 'SELECT') {
            if (isRequired && (!field.value || field.value === '')) {
                return { 
                    valid: false, 
                    message: isTa ? `${label} தேர்ந்தெடுக்கவும்.` : `Please select ${label.toLowerCase().startsWith('select') ? label : label}.` 
                };
            }
            return { valid: true };
        }

        // 5. Empty check for required text / password / textarea / number / tel / email
        if (isRequired && val === '') {
            return { 
                valid: false, 
                message: isTa ? `${label} உள்ளிடவும்.` : `${label} is required.` 
            };
        }

        // If field is empty and not required, it is valid
        if (val === '') {
            return { valid: true };
        }

        // 6. Email validation
        if (field.type === 'email' || field.name === 'email' || /email/i.test(field.name)) {
            const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)+$/;
            if (!emailRegex.test(val)) {
                return { 
                    valid: false, 
                    message: isTa ? 'சரியான மின்னஞ்சல் முகவரியை உள்ளிடவும் (எ.கா: name@example.com).' : 'Please enter a valid email address (e.g. name@example.com).' 
                };
            }
        }

        // 7. Phone / Mobile validation
        if (field.type === 'tel' || /(phone|mobile|contact|helpline)/i.test(field.name)) {
            const cleanDigits = val.replace(/[\s\-\(\)\+]/g, '');
            const finalDigits = (cleanDigits.length === 12 && cleanDigits.startsWith('91')) ? cleanDigits.slice(2) : cleanDigits;
            if (!/^[6-9]\d{9}$/.test(finalDigits)) {
                return { 
                    valid: false, 
                    message: isTa ? 'சரியான 10 இலக்க மொபைல் எண்ணை உள்ளிடவும்.' : 'Please enter a valid 10-digit mobile number.' 
                };
            }
        }

        // 8. Pincode / Postal Code validation
        if (/(pincode|postal_code|zip)/i.test(field.name)) {
            if (!/^[1-9][0-9]{5}$/.test(val)) {
                return { 
                    valid: false, 
                    message: isTa ? 'சரியான 6 இலக்க அஞ்சல் குறியீட்டு எண்ணை உள்ளிடவும்.' : 'Please enter a valid 6-digit pincode.' 
                };
            }
        }

        // 9. OTP Code validation
        if (field.name === 'otp') {
            if (!/^[0-9]{6}$/.test(val)) {
                return { 
                    valid: false, 
                    message: isTa ? 'சரியான 6 இலக்க சரிபார்ப்புக் குறியீட்டை உள்ளிடவும்.' : 'Please enter the 6-digit numeric verification code.' 
                };
            }
        }

        // 10. Password Confirmation match
        if (field.name === 'password_confirmation' || field.name === 'password_confirm') {
            const pwField = field.form ? field.form.querySelector('input[name="password"]') : document.querySelector('input[name="password"]');
            if (pwField && field.value !== pwField.value) {
                return { 
                    valid: false, 
                    message: isTa ? 'கடவுச்சொற்கள் பொருந்தவில்லை.' : 'Passwords do not match.' 
                };
            }
        }

        // 11. Password minimum length (for registration, reset, admin forms)
        if (field.type === 'password' && field.name === 'password') {
            let minLen = field.getAttribute('minlength') ? parseInt(field.getAttribute('minlength')) : null;
            if (!minLen && (document.body.innerText.includes('Create Account') || document.body.innerText.includes('Reset Password') || document.body.innerText.includes('New Password'))) {
                minLen = 6;
            }
            if (minLen && val.length < minLen) {
                return { 
                    valid: false, 
                    message: isTa ? `கடவுச்சொல் குறைந்தது ${minLen} எழுத்துக்கள் இருக்க வேண்டும்.` : `Password must be at least ${minLen} characters.` 
                };
            }
        }

        // 12. Minlength / Maxlength
        if (field.hasAttribute('minlength')) {
            const min = parseInt(field.getAttribute('minlength'));
            if (val.length < min) {
                return { 
                    valid: false, 
                    message: isTa ? `${label} குறைந்தது ${min} எழுத்துக்கள் கொண்டிருக்க வேண்டும்.` : `${label} must be at least ${min} characters.` 
                };
            }
        }
        if (field.hasAttribute('maxlength')) {
            const max = parseInt(field.getAttribute('maxlength'));
            if (val.length > max) {
                return { 
                    valid: false, 
                    message: isTa ? `${label} ${max} எழுத்துக்களுக்கு மிகாமல் இருக்க வேண்டும்.` : `${label} cannot exceed ${max} characters.` 
                };
            }
        }

        // 13. Number validation
        if (field.type === 'number') {
            const num = Number(val);
            if (isNaN(num)) {
                return { 
                    valid: false, 
                    message: isTa ? 'சரியான எண்ணை உள்ளிடவும்.' : 'Please enter a valid number.' 
                };
            }
            if (field.hasAttribute('min') && num < Number(field.getAttribute('min'))) {
                return { 
                    valid: false, 
                    message: isTa ? `மதிப்பு குறைந்தது ${field.getAttribute('min')} ஆக இருக்க வேண்டும்.` : `${label} must be at least ${field.getAttribute('min')}.` 
                };
            }
            if (field.hasAttribute('max') && num > Number(field.getAttribute('max'))) {
                return { 
                    valid: false, 
                    message: isTa ? `மதிப்பு ${field.getAttribute('max')} ஐ விட அதிகமாக இருக்கக்கூடாது.` : `${label} cannot exceed ${field.getAttribute('max')}.` 
                };
            }
        }

        // 14. URL validation
        if (field.type === 'url') {
            if (!/^https?:\/\/.+/i.test(val)) {
                return { 
                    valid: false, 
                    message: isTa ? 'சரியான URL முகவரியை உள்ளிடவும் (http:// அல்லது https://).' : 'Please enter a valid URL (starting with http:// or https://).' 
                };
            }
        }

        return { valid: true };
    },

    showFieldError(field, message) {
        // Target wrapper: If field is inside a .relative container (e.g. eye toggle or +91 prefix), place error after that container
        const wrapper = field.closest('.relative') || field;
        const fieldKey = field.name || field.id || 'field';

        let errorEl = wrapper.nextElementSibling;
        if (!errorEl || !errorEl.classList.contains('ggl-field-error')) {
            errorEl = document.createElement('div');
            errorEl.className = 'ggl-field-error text-red-500 text-xs mt-1.5 font-medium flex items-center gap-1.5 animate-fadeIn';
            errorEl.setAttribute('data-for', fieldKey);
            errorEl.innerHTML = `
                <svg class="w-3.5 h-3.5 flex-shrink-0 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span class="error-msg-text"></span>
            `;
            wrapper.insertAdjacentElement('afterend', errorEl);
        }

        const textSpan = errorEl.querySelector('.error-msg-text');
        if (textSpan) {
            textSpan.textContent = message;
        }
        errorEl.style.display = 'flex';

        // Add invalid classes to field
        field.classList.add('border-red-500', 'focus:border-red-500', 'ring-1', 'ring-red-500/50', 'input-invalid');
        field.classList.remove('border-gold-500/30', 'border-gold-500/40', 'focus:border-gold-400');

        // Hide any server-rendered error message for this field to avoid duplication
        const parent = field.closest('.w-full, div');
        if (parent) {
            parent.querySelectorAll('p.text-red-400, span.text-red-400').forEach(p => {
                if (p !== errorEl && !p.classList.contains('ggl-field-error')) {
                    p.style.display = 'none';
                }
            });
        }
    },

    clearFieldError(field) {
        const wrapper = field.closest('.relative') || field;
        const next = wrapper.nextElementSibling;
        if (next && next.classList.contains('ggl-field-error')) {
            next.remove();
        }

        field.classList.remove('border-red-500', 'focus:border-red-500', 'ring-1', 'ring-red-500/50', 'input-invalid');
        field.classList.add('border-gold-500/30', 'focus:border-gold-400');
    },

    validateForm(form) {
        if (!form) return true;
        const fields = form.querySelectorAll('input:not([type="submit"]):not([type="reset"]):not([type="button"]):not([type="hidden"]), select, textarea');
        let isValid = true;
        let firstInvalidField = null;

        fields.forEach(field => {
            const res = this.validateField(field);
            if (!res.valid) {
                isValid = false;
                this.showFieldError(field, res.message);
                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            } else {
                this.clearFieldError(field);
            }
        });

        if (!isValid && firstInvalidField) {
            try {
                firstInvalidField.focus();
                firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (e) {}

            if (window.showToast) {
                const toastMsg = this.isTamil() 
                    ? 'சிவப்பு நிறத்தில் குறிக்கப்பட்டுள்ள விவரங்களைச் சரிபார்க்கவும்.' 
                    : 'Please fix the fields highlighted in red.';
                window.showToast(toastMsg, 'error');
            }
        }

        return isValid;
    },

    attachFieldListeners(form) {
        const fields = form.querySelectorAll('input, select, textarea');
        fields.forEach(field => {
            if (field._ggl_bound) return;
            field._ggl_bound = true;

            const handleLive = () => {
                // If field currently has an error, revalidate live as the user fixes it
                if (field.classList.contains('input-invalid') || field.classList.contains('border-red-500')) {
                    const res = this.validateField(field);
                    if (res.valid) {
                        this.clearFieldError(field);
                    } else {
                        this.showFieldError(field, res.message);
                    }
                }
            };

            const handleBlur = () => {
                // Validate on blur if field has value or is required
                if (field.value || field.hasAttribute('required')) {
                    const res = this.validateField(field);
                    if (!res.valid) {
                        this.showFieldError(field, res.message);
                    } else {
                        this.clearFieldError(field);
                    }
                }
            };

            field.addEventListener('input', handleLive);
            field.addEventListener('change', handleLive);
            field.addEventListener('blur', handleBlur);
        });
    },

    init() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            if (form.dataset.noValidate !== undefined || form.classList.contains('no-validate')) return;
            if (form.method && form.method.toUpperCase() === 'GET' && !form.querySelector('[required]')) return;

            // Suppress native browser bubbles so our red error text displays consistently
            form.setAttribute('novalidate', 'novalidate');

            this.attachFieldListeners(form);

            if (!form._ggl_submit_bound) {
                form._ggl_submit_bound = true;
                form.addEventListener('submit', (e) => {
                    if (!this.validateForm(form)) {
                        e.preventDefault();
                        e.stopPropagation();
                        return false;
                    }
                });
            }
        });
    }
};

// Global helper functions
window.validateForm = function (form) {
    return window.GGLValidator.validateForm(form);
};
window.validateField = function (field) {
    return window.GGLValidator.validateField(field);
};
window.clearFormErrors = function (form) {
    if (!form) return;
    const fields = form.querySelectorAll('input, select, textarea');
    fields.forEach(f => window.GGLValidator.clearFieldError(f));
};
window.initFormValidation = function () {
    window.GGLValidator.init();
};

// Global form submit interceptor (Capture Phase)
document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!form || form.tagName !== 'FORM') return;
    if (form.dataset.noValidate !== undefined || form.classList.contains('no-validate')) return;
    if (form.method && form.method.toUpperCase() === 'GET' && !form.querySelector('[required]')) return;

    // Run validation
    if (!window.GGLValidator.validateForm(form)) {
        e.preventDefault();
        e.stopImmediatePropagation();
        return false;
    }
}, true);

// Initialize form validation on DOM Ready
window.addEventListener('DOMContentLoaded', () => {
    window.GGLValidator.init();

    // Observe DOM mutations to bind dynamic forms (e.g. Alpine modals)
    const observer = new MutationObserver(() => {
        window.GGLValidator.init();
    });
    observer.observe(document.body, { childList: true, subtree: true });
});

Alpine.start();
