// Storefront Scripts - 3D Scroll, Interactions & 3D Coffee Seed Cursor

document.addEventListener('DOMContentLoaded', () => {
    init3DScrollReveal();
    init3DCardTilt();
    initScrollParallax();
    initCoffeeSeedCursor();
    initBackToTop();
});

/**
 * 1. 3D Scroll Reveal with Intersection Observer
 */
function init3DScrollReveal(root = document) {
    const targets = root.querySelectorAll('.scroll-3d, .scroll-3d-left, .scroll-3d-right, .scroll-reveal, [data-reveal="fade-up"], [data-stagger]');
    
    if (!('IntersectionObserver' in window)) {
        targets.forEach(el => el.classList.add('in-view', 'opacity-100', 'translate-y-0'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view', 'opacity-100', 'translate-y-0');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -40px 0px'
    });

    targets.forEach(el => {
        if (!el.classList.contains('in-view')) {
            observer.observe(el);
        }
    });
}

/**
 * 2. Interactive 3D Card Tilt on Hover
 */
function init3DCardTilt(root = document) {
    if (window.matchMedia('(hover: none)').matches) {
        return;
    }

    const cards = root.querySelectorAll('.card-3d-tilt');

    cards.forEach(card => {
        if (card.dataset.tiltInitialized) return;
        card.dataset.tiltInitialized = 'true';

        let bounds;

        function updateBounds() {
            bounds = card.getBoundingClientRect();
        }

        card.addEventListener('mouseenter', () => {
            updateBounds();
            card.style.transition = 'transform 0.1s ease-out, box-shadow 0.2s ease-out';
        });

        card.addEventListener('mousemove', (e) => {
            if (!bounds) updateBounds();
            const mouseX = e.clientX;
            const mouseY = e.clientY;
            const leftX = mouseX - bounds.x;
            const topY = mouseY - bounds.y;
            const center = {
                x: leftX - bounds.width / 2,
                y: topY - bounds.height / 2
            };

            const rotateX = -(center.y / (bounds.height / 2)) * 7;
            const rotateY = (center.x / (bounds.width / 2)) * 7;

            card.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateZ(10px) scale3d(1.02, 1.02, 1.02)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transition = 'transform 0.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.5s cubic-bezier(0.16, 1, 0.3, 1)';
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0) scale3d(1, 1, 1)';
        });
    });
}

// Global exposure for dynamic AJAX content
window.init3DScrollReveal = init3DScrollReveal;
window.init3DCardTilt = init3DCardTilt;
window.reinitSiteInteractions = function(container = document) {
    init3DScrollReveal(container);
    init3DCardTilt(container);
};

/**
 * 3. Smooth Scroll Parallax for Background Depth Elements
 */
function initScrollParallax() {
    const parallaxElements = document.querySelectorAll('[data-parallax-speed]');
    if (!parallaxElements.length) return;

    let ticking = false;

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                const scrollY = window.pageYOffset || document.documentElement.scrollTop;
                
                parallaxElements.forEach(el => {
                    const speed = parseFloat(el.getAttribute('data-parallax-speed') || '0.15');
                    const offset = scrollY * speed;
                    el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
                });

                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
}

/**
 * 4. 3D Coffee Seed Cursor with Scroll Tumbling & Smooth Tracking
 */
function initCoffeeSeedCursor() {
    // Only run on desktop fine-pointer devices
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    document.body.classList.add('coffee-cursor-enabled');

    // Create cursor container if not already in DOM
    let cursor = document.getElementById('coffee-cursor');
    if (!cursor) {
        cursor = document.createElement('div');
        cursor.id = 'coffee-cursor';
        cursor.className = 'coffee-seed-cursor';
        cursor.innerHTML = `
            <div class="coffee-seed-wrap">
                <svg viewBox="0 0 40 48" class="coffee-seed-svg" width="18" height="22">
                    <defs>
                        <radialGradient id="coffeeRoast" cx="38%" cy="32%" r="65%">
                            <stop offset="0%" stop-color="#9E5D2A" />
                            <stop offset="35%" stop-color="#5E3117" />
                            <stop offset="75%" stop-color="#2D1409" />
                            <stop offset="100%" stop-color="#150803" />
                        </radialGradient>
                        <linearGradient id="coffeeRim" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#D5AE67" stop-opacity="0.75" />
                            <stop offset="50%" stop-color="#7A4B20" stop-opacity="0.3" />
                            <stop offset="100%" stop-color="#000000" stop-opacity="0.85" />
                        </linearGradient>
                        <filter id="coffeeDropShadow" x="-20%" y="-20%" width="140%" height="140%">
                            <feDropShadow dx="0" dy="4" stdDeviation="3.5" flood-color="#000" flood-opacity="0.65" />
                        </filter>
                    </defs>
                    <!-- 3D Roasted Coffee Bean Body -->
                    <path d="M 20 4 C 31 4, 38 13, 38 24 C 38 35, 31 44, 20 44 C 9 44, 2 35, 2 24 C 2 13, 9 4, 20 4 Z" 
                          fill="url(#coffeeRoast)" 
                          stroke="url(#coffeeRim)" 
                          stroke-width="1.2"
                          filter="url(#coffeeDropShadow)" />
                    <!-- Center Fissure / Crease with S-curve -->
                    <path d="M 20 7 Q 15 16, 21 24 Q 26 32, 19 41" 
                          fill="none" 
                          stroke="#110502" 
                          stroke-width="2.6" 
                          stroke-linecap="round" />
                    <!-- Highlight along the crease -->
                    <path d="M 22 8 Q 17 17, 23 24 Q 28 32, 21 40" 
                          fill="none" 
                          stroke="#C8A858" 
                          stroke-width="0.7" 
                          stroke-linecap="round" 
                          opacity="0.5" />
                    <!-- Specular 3D Gloss Highlight -->
                    <ellipse cx="14" cy="14" rx="4" ry="7" transform="rotate(-22 14 14)" fill="#FFFFFF" opacity="0.18" />
                </svg>
            </div>
            <div class="coffee-seed-glow"></div>
        `;
        document.body.appendChild(cursor);
    }

    const wrap = cursor.querySelector('.coffee-seed-wrap');
    let mouseX = -100;
    let mouseY = -100;
    let cursorX = -100;
    let cursorY = -100;
    let rollAngle = 0;
    let targetRollAngle = 0;
    let lastScrollY = window.pageYOffset || document.documentElement.scrollTop;
    let scrollVelocity = 0;
    let isMoving = false;

    // Track mouse coordinates
    window.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        isMoving = true;
    }, { passive: true });

    // Track scroll and spin the coffee seed in 3D!
    window.addEventListener('scroll', () => {
        const currentScrollY = window.pageYOffset || document.documentElement.scrollTop;
        const delta = currentScrollY - lastScrollY;
        scrollVelocity = delta;
        targetRollAngle += delta * 1.5; // Spins faster or slower with scroll speed
        lastScrollY = currentScrollY;
    }, { passive: true });

    // Mouse down / up squash & bounce
    window.addEventListener('mousedown', () => cursor.classList.add('cursor-click'));
    window.addEventListener('mouseup', () => cursor.classList.remove('cursor-click'));

    // Hover detection on interactive elements
    function bindHoverTargets() {
        const interactiveElements = document.querySelectorAll('a, button, input, select, textarea, [role="button"], label');
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('cursor-hover'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('cursor-hover'));
        });
    }
    bindHoverTargets();

    // Re-check dynamic elements when DOM mutates
    const observer = new MutationObserver(() => bindHoverTargets());
    observer.observe(document.body, { childList: true, subtree: true });

    // Hide cursor when leaving window
    document.addEventListener('mouseleave', () => {
        cursor.style.opacity = '0';
    });
    document.addEventListener('mouseenter', () => {
        cursor.style.opacity = '1';
    });

    // 60FPS RAF animation loop with lerping & 3D rotation
    function render() {
        // Smooth lerping position
        cursorX += (mouseX - cursorX) * 0.22;
        cursorY += (mouseY - cursorY) * 0.22;

        // Smooth roll angle lerping
        rollAngle += (targetRollAngle - rollAngle) * 0.15;

        // Subtle 3D tilt based on scroll velocity and movement
        const tiltX = Math.min(Math.max(scrollVelocity * 0.6, -25), 25);
        const tiltY = Math.min(Math.max((mouseX - cursorX) * 0.8, -20), 20);

        cursor.style.transform = `translate3d(${cursorX - 10}px, ${cursorY - 12}px, 0)`;
        if (wrap) {
            wrap.style.transform = `perspective(600px) rotateZ(${rollAngle.toFixed(1)}deg) rotateX(${tiltX.toFixed(1)}deg) rotateY(${tiltY.toFixed(1)}deg)`;
        }

        // Dampen scroll velocity
        scrollVelocity *= 0.92;

        requestAnimationFrame(render);
    }
    render();
}

/**
 * 5. Back to Top Smooth Scroll Helper
 */
function initBackToTop() {
    const btn = document.getElementById('btn-back-to-top');
    if (!btn) return;

    btn.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/**
 * 6. Alpine Component: Collection Showcase
 * Handles tab switching with smooth indicator slide, sessionStorage persistence,
 * keyboard accessibility, and dynamic min-height to prevent layout jump.
 */
if (typeof window.collectionShowcase !== 'function') {
    window.collectionShowcase = function (config) {
        config = config || {};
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
    };
}

if (window.Alpine) {
    try {
        window.Alpine.data('collectionShowcase', window.collectionShowcase);
    } catch(e) {}
} else {
    document.addEventListener('alpine:init', () => {
        try {
            window.Alpine.data('collectionShowcase', window.collectionShowcase);
        } catch(e) {}
    });
}

