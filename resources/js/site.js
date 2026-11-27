// Storefront Scripts - 3D Scroll, Interactions & 3D Coffee Seed Cursor

document.addEventListener('DOMContentLoaded', () => {
    init3DScrollReveal();
    init3DCardTilt();
    initScrollParallax();
    initCoffeeSeedCursor();
});

/**
 * 1. 3D Scroll Reveal with Intersection Observer
 */
function init3DScrollReveal() {
    const targets = document.querySelectorAll('.scroll-3d, .scroll-3d-left, .scroll-3d-right, .scroll-reveal');
    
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

    targets.forEach(el => observer.observe(el));
}

/**
 * 2. Interactive 3D Card Tilt on Hover
 */
function init3DCardTilt() {
    if (window.matchMedia('(hover: none)').matches) {
        return;
    }

    const cards = document.querySelectorAll('.card-3d-tilt');

    cards.forEach(card => {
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
                <svg viewBox="0 0 40 48" class="coffee-seed-svg" width="28" height="34">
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

        cursor.style.transform = `translate3d(${cursorX - 16}px, ${cursorY - 19}px, 0)`;
        if (wrap) {
            wrap.style.transform = `perspective(600px) rotateZ(${rollAngle.toFixed(1)}deg) rotateX(${tiltX.toFixed(1)}deg) rotateY(${tiltY.toFixed(1)}deg)`;
        }

        // Dampen scroll velocity
        scrollVelocity *= 0.92;

        requestAnimationFrame(render);
    }
    render();
}
