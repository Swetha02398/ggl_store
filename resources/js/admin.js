// Admin Panel Scripts

document.addEventListener('DOMContentLoaded', () => {
    // Admin image preview helper
    window.previewImage = function (event, targetId) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const target = document.getElementById(targetId);
                if (target) {
                    target.src = e.target.result;
                    target.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    };

    // Live Search and Filter Engine for Admin Panel
    initAdminLiveFilter();

    // Inline Status Toggle for Admin Tables
    initAdminStatusToggle();
});

function initAdminStatusToggle() {
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-toggle-status]');
        if (!btn) return;

        e.preventDefault();
        const url = btn.getAttribute('data-toggle-status');
        if (!url || btn.disabled) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        btn.disabled = true;
        const originalOpacity = btn.style.opacity;
        btn.style.opacity = '0.5';

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || ''
                }
            });

            if (!res.ok) {
                throw new Error('Failed to toggle status');
            }

            const data = await res.json();
            const isActive = (data.status === 'active' || data.status === 'published' || data.is_active === true || data.is_active === 1 || data.is_active === '1');

            // Update badge appearance
            btn.className = `inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition ${
                isActive
                    ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25'
                    : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25'
            }`;
            btn.textContent = isActive ? 'Active' : 'Inactive';

            if (typeof window.showToast === 'function') {
                window.showToast(data.message || 'Status updated successfully', 'success');
            }
        } catch (err) {
            console.error('Status toggle failed:', err);
            if (typeof window.showToast === 'function') {
                window.showToast('Failed to update status', 'error');
            }
        } finally {
            btn.disabled = false;
            btn.style.opacity = originalOpacity || '1';
        }
    });
}

function initAdminLiveFilter() {
    let debounceTimer = null;
    let currentAbortController = null;

    function getTableContainer() {
        return document.getElementById('admin-table-container') ||
               document.querySelector('.admin-table')?.closest('.glass-card') ||
               document.querySelector('[data-admin-table-wrapper]');
    }

    function getFilterForm() {
        return document.querySelector('form.admin-filter-form') ||
               document.querySelector('form[data-admin-filter]') ||
               document.querySelector('form[method="GET"]');
    }

    async function fetchFilteredData(url, pushHistory = true) {
        const container = getTableContainer();
        if (!container) return;

        if (currentAbortController) {
            currentAbortController.abort();
        }
        currentAbortController = new AbortController();

        // Loading state
        container.style.transition = 'opacity 0.2s ease';
        container.style.opacity = '0.5';
        container.style.pointerEvents = 'none';

        try {
            const response = await fetch(url, {
                signal: currentAbortController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) throw new Error('Network error');

            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newContainer = doc.getElementById('admin-table-container') ||
                                 doc.querySelector('.admin-table')?.closest('.glass-card') ||
                                 doc.querySelector('[data-admin-table-wrapper]');

            if (newContainer && container) {
                container.innerHTML = newContainer.innerHTML;
                
                // Re-initialize Alpine on swapped content if Alpine is present
                if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                    window.Alpine.initTree(container);
                }

                // Update count badges / showing texts if present
                const countBadge = document.querySelector('[data-admin-count]');
                const newCountBadge = doc.querySelector('[data-admin-count]');
                if (countBadge && newCountBadge) {
                    countBadge.innerHTML = newCountBadge.innerHTML;
                }

                if (pushHistory && window.history && window.history.pushState) {
                    window.history.pushState({ path: url }, '', url);
                }
            } else {
                window.location.href = url;
            }
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.warn('Live filter fetch error:', err);
            }
        } finally {
            if (container) {
                container.style.opacity = '1';
                container.style.pointerEvents = 'auto';
            }
        }
    }

    function triggerFormFilter(form) {
        if (!form) return;
        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            if (value !== '' && value !== null) {
                params.append(key, value);
            }
        }

        const actionUrl = form.getAttribute('action') || window.location.pathname;
        const finalUrl = actionUrl + (params.toString() ? '?' + params.toString() : '');
        fetchFilteredData(finalUrl, true);
    }

    // Attach listeners on all GET filter forms in admin
    document.addEventListener('input', (e) => {
        const input = e.target;
        if (input.matches('input[name="search"], input[data-live-search], .admin-filter-form input[type="text"]')) {
            const form = input.closest('form');
            if (form && form.method.toUpperCase() === 'GET') {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    triggerFormFilter(form);
                }, 300);
            }
        }
    });

    document.addEventListener('change', (e) => {
        const target = e.target;
        if (target.matches('.admin-filter-form select, form[data-admin-filter] select, form[method="GET"] select, .admin-filter-form input[type="date"], .admin-filter-form input[type="checkbox"], .admin-filter-form input[type="radio"]')) {
            const form = target.closest('form');
            if (form && form.method.toUpperCase() === 'GET') {
                clearTimeout(debounceTimer);
                triggerFormFilter(form);
            }
        }
    });

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form.matches('.admin-filter-form, form[data-admin-filter], form[method="GET"]')) {
            e.preventDefault();
            clearTimeout(debounceTimer);
            triggerFormFilter(form);
        }
    });

    // Pagination AJAX navigation
    document.addEventListener('click', (e) => {
        const link = e.target.closest('#admin-table-container nav a, .admin-table-wrapper nav a, [data-admin-table-wrapper] nav a');
        if (link && link.href) {
            e.preventDefault();
            fetchFilteredData(link.href, true);
        }

        // Reset / Clear button click inside filter
        const resetBtn = e.target.closest('.admin-filter-reset, a[data-admin-reset]');
        if (resetBtn && resetBtn.href) {
            e.preventDefault();
            const form = getFilterForm();
            if (form) {
                form.reset();
                const inputs = form.querySelectorAll('input:not([type="hidden"]), select');
                inputs.forEach(el => el.value = '');
            }
            fetchFilteredData(resetBtn.href, true);
        }
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', (e) => {
        if (e.state && e.state.path) {
            fetchFilteredData(e.state.path, false);
        } else {
            fetchFilteredData(window.location.href, false);
        }
    });
}
