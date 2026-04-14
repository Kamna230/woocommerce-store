/**
 * Kamna WooCommerce Store — store.js
 * Built with AI-assisted development (GitHub Copilot + ChatGPT)
 *
 * Features:
 *  - Sticky header that shrinks on scroll
 *  - Slide-in mini-cart panel (AJAX-powered via WooCommerce fragments)
 *  - Toast notification on add-to-cart success
 *  - Animated add-to-cart button state (loading → added)
 *  - Mobile nav toggle
 */

(function ($) {
    'use strict';

    // ============================================================
    // STICKY HEADER — shrinks after 80px scroll
    // ============================================================
    var header = document.querySelector('.site-header');

    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 80) {
                header.classList.add('header--shrink');
            } else {
                header.classList.remove('header--shrink');
            }
        }, { passive: true });
    }

    // ============================================================
    // MINI-CART SLIDE-IN PANEL
    // ============================================================
    var cartPanel    = document.getElementById('mini-cart-panel');
    var cartOverlay  = document.getElementById('mini-cart-overlay');
    var cartClose    = document.getElementById('mini-cart-close');
    var cartTrigger  = document.querySelector('.cart-link');

    function openCart() {
        if (!cartPanel) return;
        cartPanel.classList.add('is-open');
        if (cartOverlay) cartOverlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        cartPanel.setAttribute('aria-hidden', 'false');
    }

    function closeCart() {
        if (!cartPanel) return;
        cartPanel.classList.remove('is-open');
        if (cartOverlay) cartOverlay.classList.remove('is-open');
        document.body.style.overflow = '';
        cartPanel.setAttribute('aria-hidden', 'true');
    }

    if (cartTrigger) {
        cartTrigger.addEventListener('click', function (e) {
            e.preventDefault();
            openCart();
        });
    }
    if (cartClose)   cartClose.addEventListener('click',  closeCart);
    if (cartOverlay) cartOverlay.addEventListener('click', closeCart);

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeCart();
    });

    // Refresh mini-cart content when WooCommerce updates cart fragments
    $(document.body).on('wc_fragments_refreshed wc_fragments_loaded', function () {
        var cartBody = document.getElementById('mini-cart-body');
        if (!cartBody) return;

        // WooCommerce exposes cart fragments — grab the widget HTML if available
        var widgetFrag = document.querySelector('.woocommerce-mini-cart');
        if (widgetFrag) {
            cartBody.innerHTML = widgetFrag.outerHTML;
        }
    });

    // ============================================================
    // TOAST NOTIFICATION on add-to-cart
    // ============================================================
    function showToast(message, type) {
        type = type || 'success';
        var toast = document.createElement('div');
        toast.className = 'store-toast store-toast--' + type;
        toast.setAttribute('role', 'alert');
        toast.innerHTML =
            '<span class="store-toast__icon">' + (type === 'success' ? '✓' : '!') + '</span>' +
            '<span class="store-toast__msg">' + message + '</span>';

        document.body.appendChild(toast);

        // Trigger reflow to start animation
        requestAnimationFrame(function () {
            toast.classList.add('store-toast--visible');
        });

        // Auto-dismiss after 3s
        setTimeout(function () {
            toast.classList.remove('store-toast--visible');
            setTimeout(function () {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 400);
        }, 3000);
    }

    // Hook into WooCommerce add-to-cart AJAX success
    $(document.body).on('added_to_cart', function (event, fragments, cart_hash, $button) {
        var productName = $button && $button.closest('.product')
            ? $button.closest('.product').find('.woocommerce-loop-product__title').text().trim()
            : 'Item';

        showToast(productName + ' added to cart!', 'success');

        // Open mini-cart panel automatically
        setTimeout(openCart, 500);
    });

    // ============================================================
    // ADD-TO-CART BUTTON ANIMATION
    // Adds loading state → "Added!" text → reverts
    // ============================================================
    $(document.body).on('click', '.add_to_cart_button', function () {
        var $btn = $(this);
        if ($btn.hasClass('loading')) return;

        $btn.addClass('loading');
        $btn.data('original-text', $btn.text());
        $btn.text('Adding…');
    });

    $(document.body).on('added_to_cart', function (event, fragments, cart_hash, $button) {
        if (!$button) return;
        $button.removeClass('loading').addClass('added');
        $button.text('Added!');

        setTimeout(function () {
            $button.removeClass('added');
            $button.text($button.data('original-text') || 'Add to cart');
        }, 2000);
    });

    // ============================================================
    // MOBILE NAV TOGGLE (no jQuery needed)
    // ============================================================
    var navToggle = document.getElementById('nav-toggle');
    var mainNav   = document.querySelector('.main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var isOpen = mainNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // ============================================================
    // SCROLL REVEAL — simple fade-in for sections
    // ============================================================
    if ('IntersectionObserver' in window) {
        var revealEls = document.querySelectorAll('.category-tile, .section h2');
        revealEls.forEach(function (el) {
            el.style.opacity   = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        });

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity   = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealEls.forEach(function (el) { observer.observe(el); });
    }

})(jQuery);
