/**
 * WP Preloader v2.1.0 – Frontend Script
 * Features: mobile detection, min time, exit animations,
 *           once per session, progress bar, logo/text, gradient bg
 */
(function () {
    'use strict';

    var cfg            = window.wppSettings || {};
    var minTime        = parseInt(cfg.minTime, 10)        || 500;
    var fadeDuration   = parseInt(cfg.fadeDuration, 10)   || 600;
    var bgValue        = cfg.bgValue                      || '#1a1a2e';
    var bgOpacity      = parseInt(cfg.bgOpacity, 10)      || 100;
    var spinnerColor   = cfg.spinnerColor                 || '#ffffff';
    var exitAnimation  = cfg.exitAnimation                || 'fade';
    var oncePerSession = cfg.oncePerSession               === 'yes';
    var disableMobile  = cfg.disableMobile                === 'yes';
    var showProgress   = cfg.showProgress                 === 'yes';
    var progressColor  = cfg.progressColor                || '#6366f1';
    var progressHeight = parseInt(cfg.progressHeight, 10) || 3;
    var textColor      = cfg.textColor                    || '#ffffff';
    var textSize       = parseInt(cfg.textSize, 10)       || 16;
    var imageWidth     = parseInt(cfg.imageWidth, 10)     || 80;

    var SESSION_KEY = 'wpp_seen';

    // ── Mobile detection ──
    function isMobile() {
        return /Mobi|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
            || window.innerWidth < 768;
    }

    // ── Session storage helpers ──
    function hasSeenThisSession() {
        try { return sessionStorage.getItem(SESSION_KEY) === '1'; } catch(e) { return false; }
    }
    function markSeenThisSession() {
        try { sessionStorage.setItem(SESSION_KEY, '1'); } catch(e) {}
    }

    // ── Convert hex + opacity to rgba ──
    function applyBg(el) {
        if (bgValue.indexOf('gradient') !== -1) {
            // Gradient — apply opacity via wrapper
            el.style.background = bgValue;
            if (bgOpacity < 100) {
                el.style.opacity = bgOpacity / 100;
            }
        } else {
            // Solid color with opacity
            var hex = bgValue.replace('#','');
            var r = parseInt(hex.substring(0,2),16);
            var g = parseInt(hex.substring(2,4),16);
            var b = parseInt(hex.substring(4,6),16);
            el.style.backgroundColor = 'rgba('+r+','+g+','+b+','+(bgOpacity/100)+')';
        }
    }

    // ── Apply CSS variables ──
    function applyStyles(el) {
        applyBg(el);
        el.style.setProperty('--wpp-fade-duration', fadeDuration + 'ms');

        // Spinner color
        var spinner = el.querySelector('.wpp-spinner');
        if (spinner) {
            spinner.style.setProperty('--wpp-spinner-color', spinnerColor);
        }

        // Custom image size
        var img = el.querySelector('#wpp-custom-image');
        if (img) img.style.width = imageWidth + 'px';

        // Loading text
        var txt = el.querySelector('#wpp-loading-text');
        if (txt) {
            el.style.setProperty('--wpp-text-color', textColor);
            el.style.setProperty('--wpp-text-size', textSize + 'px');
        }

        // Progress bar
        if (showProgress) {
            el.style.setProperty('--wpp-progress-color', progressColor);
            el.style.setProperty('--wpp-progress-height', progressHeight + 'px');
        }
    }

    // ── Dismiss with exit animation ──
    function dismissPreloader(el) {
        el.setAttribute('aria-hidden', 'true');
        el.style.transition =
            'opacity ' + fadeDuration + 'ms ease, ' +
            'visibility ' + fadeDuration + 'ms ease, ' +
            'transform ' + fadeDuration + 'ms ease';
        el.classList.add('wpp-hidden');

        setTimeout(function () {
            if (el && el.parentNode) el.parentNode.removeChild(el);
        }, fadeDuration + 100);
    }

    // ── Main init ──
    function init() {
        var el = document.getElementById('wpp-preloader');
        if (!el) return;

        // Skip on mobile if disabled
        if (disableMobile && isMobile()) {
            if (el.parentNode) el.parentNode.removeChild(el);
            return;
        }

        // Once per session — skip if already seen
        if (oncePerSession && hasSeenThisSession()) {
            if (el.parentNode) el.parentNode.removeChild(el);
            return;
        }

        // Mark as seen for this session
        if (oncePerSession) markSeenThisSession();

        // Apply exit animation class
        el.classList.add('wpp-exit-' + exitAnimation);

        // Apply styles
        applyStyles(el);

        var shownAt = Date.now();

        function maybeHide() {
            var elapsed   = Date.now() - shownAt;
            var remaining = minTime - elapsed;
            if (remaining > 0) {
                setTimeout(function () { dismissPreloader(el); }, remaining);
            } else {
                dismissPreloader(el);
            }
        }

        // Listen for page load
        if (document.readyState === 'complete') {
            maybeHide();
        } else {
            window.addEventListener('load', maybeHide);
        }

        // 8-second failsafe
        setTimeout(function () {
            var still = document.getElementById('wpp-preloader');
            if (still) dismissPreloader(still);
        }, 8000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
