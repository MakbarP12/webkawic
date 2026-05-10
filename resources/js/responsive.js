/**
 * RESPONSIVE & ZOOM HANDLER
 * Handles zoom in/out and responsive interactions
 */

class ResponsiveZoomHandler {
    constructor() {
        this.zoomLevel = 1;
        this.minZoom = 0.8;
        this.maxZoom = 1.5;
        this.zoomStep = 0.1;
        this.isTouch = this.detectTouchDevice();
        this.init();
    }

    /**
     * Detect if device is touch-enabled
     */
    detectTouchDevice() {
        return (
            (navigator.maxTouchPoints > 0) ||
            (navigator.msMaxTouchPoints > 0) ||
            ('ontouchstart' in window) ||
            ('onmsgesturechange' in window)
        );
    }

    /**
     * Initialize all event listeners and setup
     */
    init() {
        this.setupZoomControls();
        this.setupKeyboardZoom();
        this.setupPinchZoom();
        this.setupTouchGestures();
        this.setupWindowResize();
        this.setupOrientationChange();
        this.loadZoomPreference();
        console.log('📱 Responsive Zoom Handler Initialized');
    }

    /**
     * Setup keyboard zoom (Ctrl/Cmd + Plus/Minus)
     */
    setupKeyboardZoom() {
        document.addEventListener('keydown', (e) => {
            // Windows: Ctrl+Plus, Ctrl+Minus
            // macOS: Cmd+Plus, Cmd+Minus
            const isMac = /Mac|iPhone|iPad|iPod/.test(navigator.platform);
            const modifier = isMac ? e.metaKey : e.ctrlKey;

            if (modifier) {
                if (e.key === '+' || e.key === '=') {
                    e.preventDefault();
                    this.zoomIn();
                } else if (e.key === '-' || e.key === '_') {
                    e.preventDefault();
                    this.zoomOut();
                } else if (e.key === '0') {
                    e.preventDefault();
                    this.resetZoom();
                }
            }
        });
    }

    /**
     * Setup pinch-to-zoom on touch devices
     */
    setupPinchZoom() {
        let lastDistance = 0;

        document.addEventListener('touchmove', (e) => {
            if (e.touches.length !== 2) {
                lastDistance = 0;
                return;
            }

            // Get distance between two touches
            const touch1 = e.touches[0];
            const touch2 = e.touches[1];
            const distance = Math.hypot(
                touch2.clientX - touch1.clientX,
                touch2.clientY - touch1.clientY
            );

            if (lastDistance === 0) {
                lastDistance = distance;
                return;
            }

            // Calculate zoom change
            const diff = distance - lastDistance;
            if (Math.abs(diff) > 10) {
                if (diff > 0) {
                    this.zoomIn();
                } else {
                    this.zoomOut();
                }
                lastDistance = distance;
            }
        }, { passive: true });

        document.addEventListener('touchend', () => {
            lastDistance = 0;
        });
    }

    /**
     * Setup mouse wheel/trackpad zoom
     */
    setupMouseWheel() {
        document.addEventListener('wheel', (e) => {
            // Only zoom when Ctrl/Cmd is held
            const isMac = /Mac|iPhone|iPad|iPod/.test(navigator.platform);
            const modifier = isMac ? e.metaKey : e.ctrlKey;

            if (modifier) {
                e.preventDefault();
                if (e.deltaY < 0) {
                    this.zoomIn();
                } else if (e.deltaY > 0) {
                    this.zoomOut();
                }
            }
        }, { passive: false });
    }

    /**
     * Setup zoom buttons in UI
     */
    setupZoomControls() {
        // Create zoom control UI
        this.createZoomControlUI();

        // Setup control button listeners
        const zoomInBtn = document.getElementById('zoom-in-btn');
        const zoomOutBtn = document.getElementById('zoom-out-btn');
        const zoomResetBtn = document.getElementById('zoom-reset-btn');

        if (zoomInBtn) zoomInBtn.addEventListener('click', () => this.zoomIn());
        if (zoomOutBtn) zoomOutBtn.addEventListener('click', () => this.zoomOut());
        if (zoomResetBtn) zoomResetBtn.addEventListener('click', () => this.resetZoom());
    }

    /**
     * Create zoom control buttons in DOM
     */
    createZoomControlUI() {
        if (document.getElementById('zoom-controls')) return; // Already exists

        const zoomControl = document.createElement('div');
        zoomControl.id = 'zoom-controls';
        zoomControl.innerHTML = `
            <div class="zoom-control-panel">
                <button id="zoom-out-btn" title="Zoom Out (Ctrl/Cmd -)" class="zoom-btn zoom-out" aria-label="Zoom out">
                    <svg class="zoom-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                        <line x1="8" y1="11" x2="14" y2="11"></line>
                    </svg>
                </button>
                <span class="zoom-level-display" id="zoom-level">100%</span>
                <button id="zoom-in-btn" title="Zoom In (Ctrl/Cmd +)" class="zoom-btn zoom-in" aria-label="Zoom in">
                    <svg class="zoom-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                        <line x1="11" y1="8" x2="11" y2="14"></line>
                        <line x1="8" y1="11" x2="14" y2="11"></line>
                    </svg>
                </button>
                <button id="zoom-reset-btn" title="Reset Zoom (Ctrl/Cmd 0)" class="zoom-btn zoom-reset" aria-label="Reset zoom">
                    <svg class="zoom-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                        <path d="M21 3v5h-5"></path>
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                        <path d="M3 21v-5h5"></path>
                    </svg>
                </button>
            </div>
        `;

        // Add styles for zoom control panel
        const style = document.createElement('style');
        style.textContent = `
            #zoom-controls {
                position: fixed;
                bottom: 30px;
                right: 30px;
                z-index: 9999;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            }

            .zoom-control-panel {
                display: flex;
                align-items: center;
                gap: 8px;
                background: rgba(0, 0, 0, 0.8);
                padding: 10px 12px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(10px);
            }

            .zoom-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                border-radius: 6px;
                color: white;
                cursor: pointer;
                transition: all 0.2s ease;
                padding: 0;
            }

            .zoom-btn:hover {
                transform: scale(1.05);
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            }

            .zoom-btn:active {
                transform: scale(0.95);
            }

            .zoom-btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }

            .zoom-icon {
                width: 18px;
                height: 18px;
                stroke-linecap: round;
                stroke-linejoin: round;
            }

            .zoom-level-display {
                min-width: 50px;
                text-align: center;
                color: white;
                font-weight: 600;
                font-size: 13px;
                letter-spacing: 0.5px;
            }

            /* Mobile responsive */
            @media (max-width: 640px) {
                #zoom-controls {
                    bottom: 15px;
                    right: 15px;
                }

                .zoom-control-panel {
                    gap: 6px;
                    padding: 8px 10px;
                }

                .zoom-btn {
                    width: 32px;
                    height: 32px;
                }

                .zoom-icon {
                    width: 16px;
                    height: 16px;
                }

                .zoom-level-display {
                    font-size: 11px;
                }
            }
        `;
        document.head.appendChild(style);
        document.body.appendChild(zoomControl);
    }

    /**
     * Zoom in
     */
    zoomIn() {
        if (this.zoomLevel < this.maxZoom) {
            this.zoomLevel = Math.min(this.zoomLevel + this.zoomStep, this.maxZoom);
            this.applyZoom();
        }
    }

    /**
     * Zoom out
     */
    zoomOut() {
        if (this.zoomLevel > this.minZoom) {
            this.zoomLevel = Math.max(this.zoomLevel - this.zoomStep, this.minZoom);
            this.applyZoom();
        }
    }

    /**
     * Reset zoom to normal
     */
    resetZoom() {
        this.zoomLevel = 1;
        this.applyZoom();
    }

    /**
     * Apply zoom level to document
     */
    applyZoom() {
        const html = document.documentElement;
        const zoomPercentage = Math.round(this.zoomLevel * 100);

        // Set CSS custom property
        html.style.setProperty('--zoom-level', this.zoomLevel);

        // Update display
        const display = document.getElementById('zoom-level');
        if (display) {
            display.textContent = zoomPercentage + '%';
        }

        // Apply zoom class for CSS-based adjustments
        html.classList.remove('zoom-out-2', 'zoom-out-1', 'zoom-in-1', 'zoom-in-2', 'zoom-in-3');

        if (this.zoomLevel > 1) {
            const zoomDelta = Math.round((this.zoomLevel - 1) * 10);
            if (zoomDelta >= 10) html.classList.add('zoom-in-1');
            if (zoomDelta >= 20) html.classList.add('zoom-in-2');
            if (zoomDelta >= 30) html.classList.add('zoom-in-3');
        } else if (this.zoomLevel < 1) {
            const zoomDelta = Math.round((1 - this.zoomLevel) * 10);
            if (zoomDelta >= 5) html.classList.add('zoom-out-1');
            if (zoomDelta >= 15) html.classList.add('zoom-out-2');
        }

        // Save preference
        this.saveZoomPreference();

        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('zoomchange', {
            detail: { zoomLevel: this.zoomLevel, percentage: zoomPercentage }
        }));

        console.log(`🔍 Zoom: ${zoomPercentage}%`);
    }

    /**
     * Setup touch gestures for navigation
     */
    setupTouchGestures() {
        let touchStartX = 0;
        let touchEndX = 0;

        document.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        document.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            this.handleSwipeGesture(touchStartX, touchEndX);
        }, { passive: true });
    }

    /**
     * Handle swipe gestures
     */
    handleSwipeGesture(startX, endX) {
        const swipeThreshold = 50;
        const difference = startX - endX;

        if (Math.abs(difference) > swipeThreshold) {
            window.dispatchEvent(new CustomEvent('swipegesture', {
                detail: { direction: difference > 0 ? 'left' : 'right' }
            }));
        }
    }

    /**
     * Setup window resize handler
     */
    setupWindowResize() {
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                this.handleViewportChange();
            }, 250);
        });
    }

    /**
     * Setup orientation change handler
     */
    setupOrientationChange() {
        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                this.handleViewportChange();
            }, 500);
        });
    }

    /**
     * Handle viewport changes
     */
    handleViewportChange() {
        const width = window.innerWidth;
        const height = window.innerHeight;

        // Update viewport classes
        const html = document.documentElement;
        html.classList.remove('viewport-small', 'viewport-medium', 'viewport-large', 'viewport-xlarge');

        if (width < 480) {
            html.classList.add('viewport-small');
        } else if (width < 768) {
            html.classList.add('viewport-medium');
        } else if (width < 1024) {
            html.classList.add('viewport-large');
        } else {
            html.classList.add('viewport-xlarge');
        }

        // Check orientation
        if (height > width) {
            html.classList.remove('orientation-landscape');
            html.classList.add('orientation-portrait');
        } else {
            html.classList.remove('orientation-portrait');
            html.classList.add('orientation-landscape');
        }

        console.log(`📐 Viewport: ${width}x${height}`);
        window.dispatchEvent(new CustomEvent('viewportchange', {
            detail: { width, height }
        }));
    }

    /**
     * Save zoom preference to localStorage
     */
    saveZoomPreference() {
        try {
            localStorage.setItem('appZoomLevel', JSON.stringify({
                level: this.zoomLevel,
                timestamp: Date.now()
            }));
        } catch (e) {
            console.warn('Could not save zoom preference:', e);
        }
    }

    /**
     * Load zoom preference from localStorage
     */
    loadZoomPreference() {
        try {
            const saved = localStorage.getItem('appZoomLevel');
            if (saved) {
                const data = JSON.parse(saved);
                // Only apply if saved recently (within 30 days)
                if (Date.now() - data.timestamp < 30 * 24 * 60 * 60 * 1000) {
                    this.zoomLevel = Math.max(this.minZoom, Math.min(this.maxZoom, data.level));
                    this.applyZoom();
                }
            }
        } catch (e) {
            console.warn('Could not load zoom preference:', e);
        }

        // Always trigger viewport change detection
        this.handleViewportChange();
    }

    /**
     * Get current viewport info
     */
    getViewportInfo() {
        return {
            width: window.innerWidth,
            height: window.innerHeight,
            zoomLevel: this.zoomLevel,
            isTouch: this.isTouch,
            orientation: window.innerHeight > window.innerWidth ? 'portrait' : 'landscape'
        };
    }
}

/**
 * Enhanced Touch Support for Interactive Elements
 */
class TouchInteractionHandler {
    constructor() {
        this.init();
    }

    init() {
        this.enhanceTouchTargets();
        this.setupFastClick();
        this.setupTouchFeedback();
    }

    /**
     * Ensure all interactive elements have minimum touch target size (48x48px)
     */
    enhanceTouchTargets() {
        const isTouch = navigator.maxTouchPoints > 0 || navigator.msMaxTouchPoints > 0;

        if (isTouch) {
            const style = document.createElement('style');
            style.textContent = `
                @media (hover: none) and (pointer: coarse) {
                    button, a, [role="button"], input[type="button"], input[type="submit"], .btn {
                        min-height: 48px;
                        min-width: 48px;
                        padding: 12px 16px;
                    }

                    a[href], button {
                        position: relative;
                    }

                    /* Expand clickable area without changing visual size */
                    a[href]::before, button::before {
                        content: '';
                        position: absolute;
                        top: -12px;
                        left: -12px;
                        right: -12px;
                        bottom: -12px;
                        border-radius: inherit;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }

    /**
     * Setup fast click to remove 300ms delay on taps
     */
    setupFastClick() {
        document.addEventListener('touchend', (e) => {
            if (e.target.matches('button, a, [role="button"], input[type="button"]')) {
                e.target.click();
            }
        }, true);
    }

    /**
     * Setup visual feedback for touch interactions
     */
    setupTouchFeedback() {
        document.addEventListener('touchstart', (e) => {
            if (e.target.matches('button, a, [role="button"]')) {
                e.target.classList.add('touch-active');
            }
        }, true);

        document.addEventListener('touchend', (e) => {
            if (e.target.matches('button, a, [role="button"]')) {
                e.target.classList.remove('touch-active');
            }
        }, true);
    }
}

/**
 * Viewport Meta Tag Safety Check
 */
function setupViewportMeta() {
    let viewportMeta = document.querySelector('meta[name="viewport"]');

    if (!viewportMeta) {
        viewportMeta = document.createElement('meta');
        viewportMeta.name = 'viewport';
        viewportMeta.content = 'width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover';
        document.head.appendChild(viewportMeta);
    } else if (!viewportMeta.content.includes('maximum-scale')) {
        viewportMeta.content = 'width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes';
    }
}

/**
 * Initialize everything when DOM is ready
 */
function initializeResponsiveApp() {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeResponsiveApp);
        return;
    }

    setupViewportMeta();
    window.responsiveZoom = new ResponsiveZoomHandler();
    window.touchHandler = new TouchInteractionHandler();

    console.log('✅ Responsive App Initialized');
}

// Auto-initialize
if (document.readyState !== 'loading') {
    initializeResponsiveApp();
} else {
    document.addEventListener('DOMContentLoaded', initializeResponsiveApp);
}

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { ResponsiveZoomHandler, TouchInteractionHandler };
}
