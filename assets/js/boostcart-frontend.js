/**
 * BoostCart for WooCommerce - Frontend Cart Drawer Engine
 * High-performance Vanilla JavaScript
 */

(function() {
    'use strict';

    var BoostCart = {
        root: null,
        drawer: null,
        overlay: null,
        closeBtn: null,
        floatingLauncher: null,
        timerInterval: null,
        isUpdating: false,
        debounceTimer: null,
        exitIntentFired: false,
        idleTimer: null,

        init: function() {
            var self = this;
            document.addEventListener('DOMContentLoaded', function() {
                self.cacheElements();
                self.bindEvents();
                self.initTimer();
                self.initExitIntent();
                if (window.location.search.indexOf('open_cart=1') !== -1) {
                    setTimeout(function() { self.open(); }, 200);
                }
            });
        },

        cacheElements: function() {
            this.root = document.getElementById('boostcart-drawer-root');
            this.drawer = document.getElementById('boostcart-drawer');
            this.overlay = document.getElementById('boostcart-overlay');
            this.closeBtn = document.getElementById('boostcart-close-drawer');
            this.floatingLauncher = document.getElementById('boostcart-floating-launcher');
        },

        bindEvents: function() {
            var self = this;

            // Open/Close triggers
            if (this.closeBtn) {
                this.closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    self.close();
                });
            }

            if (this.overlay) {
                this.overlay.addEventListener('click', function(e) {
                    e.preventDefault();
                    self.close();
                });
            }

            if (this.floatingLauncher) {
                this.floatingLauncher.addEventListener('click', function(e) {
                    e.preventDefault();
                    self.open();
                });
            }

            // Keyboard ESC to close & Tab Focus Trap
            document.addEventListener('keydown', function(e) {
                self.handleKeyDown(e);
            });

            // Delegate open clicks on custom theme cart buttons
            document.addEventListener('click', function(e) {
                var trigger = e.target.closest('.boostcart-open-cart, a[href*="cart"]:not(.boostcart-viewcart-btn):not(.boostcart-checkout-btn)');
                if (trigger && !trigger.closest('#boostcart-drawer-root')) {
                    if (!e.ctrlKey && !e.metaKey && !e.shiftKey) {
                        e.preventDefault();
                        self.open();
                    }
                }
            });

            // Intercept WooCommerce standard AJAX add to cart
            if (typeof jQuery !== 'undefined') {
                jQuery(document.body).on('added_to_cart', function(event, fragments, cart_hash, $button) {
                    self.refreshCart(true);
                });
            }

            // Checkout Order Bump Toggle
            document.addEventListener('change', function(e) {
                if (e.target && e.target.id === 'boostcart-order-bump-checkbox') {
                    var box = e.target;
                    var body = new FormData();
                    body.append('action', 'boostcart_toggle_bump');
                    body.append('nonce', typeof boostcart_params !== 'undefined' ? boostcart_params.nonce : '');
                    body.append('is_active', box.checked ? 'true' : 'false');
                    var ajaxUrl = typeof boostcart_params !== 'undefined' ? boostcart_params.ajax_url : '/wp-admin/admin-ajax.php';
                    fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
                        .then(function(r) { return r.json(); })
                        .then(function(res) {
                            if (res.success && typeof jQuery !== 'undefined') {
                                jQuery(document.body).trigger('update_checkout');
                            } else if (res.success && document.querySelector('.wc-block-components-checkout-place-order-button')) {
                                location.reload();
                            }
                        });
                }
            });

            // Delegate Quantity Plus / Minus & Remove & Addons inside Drawer
            document.addEventListener('click', function(e) {
                var target = e.target;

                // Plus button
                var plusBtn = target.closest('.boostcart-qty-plus');
                if (plusBtn) {
                    e.preventDefault();
                    self.adjustQty(plusBtn.dataset.key, 1);
                    return;
                }

                // Minus button
                var minusBtn = target.closest('.boostcart-qty-minus');
                if (minusBtn) {
                    e.preventDefault();
                    self.adjustQty(minusBtn.dataset.key, -1);
                    return;
                }

                // Remove item button
                var removeBtn = target.closest('.boostcart-remove-item-btn');
                if (removeBtn) {
                    e.preventDefault();
                    self.removeItem(removeBtn.dataset.key);
                    return;
                }

                // Exit Intent banner close
                var exitClose = target.closest('#boostcart-exit-flash-close');
                if (exitClose) {
                    e.preventDefault();
                    var banner = document.getElementById('boostcart-exit-flash');
                    if (banner) banner.style.display = 'none';
                    sessionStorage.setItem('boostcart_exit_dismissed', 'yes');
                    return;
                }

                // Coupon Toggle
                var couponToggle = target.closest('#boostcart-coupon-toggle');
                if (couponToggle) {
                    e.preventDefault();
                    var wrap = document.getElementById('boostcart-coupon-wrap');
                    if (wrap) {
                        wrap.style.display = (wrap.style.display === 'none' || !wrap.style.display) ? 'block' : 'none';
                    }
                    return;
                }

                // Apply Coupon Button
                var applyCouponBtn = target.closest('#boostcart-apply-coupon-btn');
                if (applyCouponBtn) {
                    e.preventDefault();
                    self.applyCoupon();
                    return;
                }

                // Remove Coupon Chip Button
                var removeCouponBtn = target.closest('.boostcart-remove-coupon-btn');
                if (removeCouponBtn) {
                    e.preventDefault();
                    self.removeCoupon(removeCouponBtn.dataset.coupon);
                    return;
                }

                // Notes Toggle
                var notesToggle = target.closest('#boostcart-notes-toggle');
                if (notesToggle) {
                    e.preventDefault();
                    var notesWrap = document.getElementById('boostcart-notes-wrap');
                    if (notesWrap) {
                        notesWrap.style.display = (notesWrap.style.display === 'none' || !notesWrap.style.display) ? 'block' : 'none';
                    }
                    return;
                }

                // In-Cart Upsell Add Button
                var addUpsellBtn = target.closest('.boostcart-add-upsell-btn');
                if (addUpsellBtn && addUpsellBtn.dataset.productId) {
                    e.preventDefault();
                    self.addUpsell(addUpsellBtn.dataset.productId, addUpsellBtn);
                    return;
                }
            });

            // Delegate Change for inputs & checkboxes
            document.addEventListener('change', function(e) {
                var target = e.target;

                // Micro Addon Toggle Checkbox
                var addonCheckbox = target.closest('.boostcart-addon-checkbox');
                if (addonCheckbox) {
                    self.toggleAddon(addonCheckbox.dataset.addonId, addonCheckbox.checked);
                    return;
                }

                // Quantity Input Manual Change
                var qtyInput = target.closest('.boostcart-qty-input');
                if (qtyInput) {
                    var val = parseInt(qtyInput.value, 10);
                    if (!isNaN(val) && val >= 0) {
                        self.updateQuantityAjax(qtyInput.dataset.key, val);
                    }
                    return;
                }

                // Order notes auto-save
                var notesInput = target.closest('#boostcart-order-notes-input');
                if (notesInput) {
                    self.saveOrderNotes(notesInput.value);
                    return;
                }
            });
        },

        lastActiveElement: null,

        isOpen: function() {
            return this.root && this.root.classList.contains('is-open');
        },

        open: function() {
            if (this.root) {
                this.lastActiveElement = document.activeElement;
                this.root.classList.add('is-open');
                this.root.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                if (this.closeBtn) {
                    this.closeBtn.focus();
                }
                this.announce(boostcart_params.i18n.drawer_opened || 'Cart drawer opened.');
                if (typeof jQuery !== 'undefined') {
                    jQuery(document.body).trigger('boostcart_drawer_opened');
                }
            }
        },

        close: function() {
            if (this.root) {
                this.root.classList.remove('is-open');
                this.root.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                if (this.lastActiveElement && typeof this.lastActiveElement.focus === 'function') {
                    this.lastActiveElement.focus();
                }
                if (typeof jQuery !== 'undefined') {
                    jQuery(document.body).trigger('boostcart_drawer_closed');
                }
            }
        },

        announce: function(message) {
            var liveRegion = document.getElementById('boostcart-live-region');
            if (liveRegion && message) {
                liveRegion.textContent = '';
                setTimeout(function() {
                    liveRegion.textContent = message;
                }, 50);
            }
        },

        handleKeyDown: function(e) {
            if (!this.isOpen()) return;

            if (e.key === 'Escape') {
                this.close();
                return;
            }

            // Focus trap for WCAG 2.1 AA accessibility
            if (e.key === 'Tab' && this.drawer) {
                var focusables = this.drawer.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])');
                if (focusables.length === 0) return;

                var firstFocusable = focusables[0];
                var lastFocusable = focusables[focusables.length - 1];

                if (e.shiftKey) {
                    if (document.activeElement === firstFocusable) {
                        e.preventDefault();
                        lastFocusable.focus();
                    }
                } else {
                    if (document.activeElement === lastFocusable) {
                        e.preventDefault();
                        firstFocusable.focus();
                    }
                }
            }
        },

        adjustQty: function(cartItemKey, delta) {
            var input = document.querySelector('.boostcart-qty-input[data-key="' + cartItemKey + '"]');
            if (!input) return;

            var currentVal = parseInt(input.value, 10) || 1;
            var newVal = Math.max(0, currentVal + delta);
            input.value = newVal;

            clearTimeout(this.debounceTimer);
            var self = this;
            this.debounceTimer = setTimeout(function() {
                self.updateQuantityAjax(cartItemKey, newVal);
            }, 250);
        },

        updateQuantityAjax: function(cartItemKey, quantity) {
            if (this.isUpdating) return;
            this.setLoading(true);

            var self = this;
            var formData = new FormData();
            formData.append('action', 'boostcart_update_quantity');
            formData.append('nonce', boostcart_params.nonce);
            formData.append('cart_item_key', cartItemKey);
            formData.append('quantity', quantity);

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(res) {
                self.setLoading(false);
                if (res.success && res.data) {
                    self.hydrateDrawer(res.data);
                }
            })
            .catch(function() {
                self.setLoading(false);
            });
        },

        removeItem: function(cartItemKey) {
            var row = document.querySelector('.boostcart-item-row[data-key="' + cartItemKey + '"]');
            if (row) {
                row.style.opacity = '0.4';
                row.style.transform = 'scale(0.96)';
            }

            var self = this;
            var formData = new FormData();
            formData.append('action', 'boostcart_remove_item');
            formData.append('nonce', boostcart_params.nonce);
            formData.append('cart_item_key', cartItemKey);

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(res) {
                if (res.success && res.data) {
                    self.hydrateDrawer(res.data);
                }
            });
        },

        toggleAddon: function(addonId, isActive) {
            if (this.isUpdating) return;
            this.setLoading(true);

            var self = this;
            var formData = new FormData();
            formData.append('action', 'boostcart_toggle_addon');
            formData.append('nonce', boostcart_params.nonce);
            formData.append('addon_id', addonId);
            formData.append('is_active', isActive ? 'true' : 'false');

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(res) {
                self.setLoading(false);
                if (res.success && res.data) {
                    self.hydrateDrawer(res.data);
                }
            })
            .catch(function() {
                self.setLoading(false);
            });
        },

        applyCoupon: function() {
            var input = document.getElementById('boostcart-coupon-code');
            var msgBox = document.getElementById('boostcart-coupon-message');
            var btn = document.getElementById('boostcart-apply-coupon-btn');
            if (!input || !input.value.trim()) return;

            var code = input.value.trim();
            if (btn) {
                btn.disabled = true;
                btn.textContent = boostcart_params.i18n.applying || 'Applying...';
            }

            var self = this;
            var formData = new FormData();
            formData.append('action', 'boostcart_apply_coupon');
            formData.append('nonce', boostcart_params.nonce);
            formData.append('coupon_code', code);

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(res) {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = boostcart_params.i18n.apply_coupon || 'Apply';
                }
                if (res.success) {
                    if (msgBox) {
                        msgBox.textContent = res.data.message || boostcart_params.i18n.coupon_success;
                        msgBox.style.color = '#16a34a';
                    }
                    self.hydrateDrawer(res.data);
                } else {
                    if (msgBox) {
                        msgBox.textContent = (res.data && res.data.message) || boostcart_params.i18n.coupon_error;
                        msgBox.style.color = '#dc2626';
                    }
                }
            })
            .catch(function() {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = boostcart_params.i18n.apply_coupon || 'Apply';
                }
            });
        },

        removeCoupon: function(couponCode) {
            var self = this;
            var formData = new FormData();
            formData.append('action', 'boostcart_remove_coupon');
            formData.append('nonce', boostcart_params.nonce);
            formData.append('coupon_code', couponCode);

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(res) {
                if (res.success && res.data) {
                    self.hydrateDrawer(res.data);
                }
            });
        },

        addUpsell: function(productId, btn) {
            if (btn) {
                btn.disabled = true;
                btn.textContent = boostcart_params.i18n.adding || 'Adding...';
            }

            var self = this;
            var formData = new FormData();
            formData.append('action', 'boostcart_add_upsell');
            formData.append('nonce', boostcart_params.nonce);
            formData.append('product_id', productId);

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(res) {
                if (btn) {
                    btn.disabled = false;
                }
                if (res.success && res.data) {
                    self.hydrateDrawer(res.data);
                }
            })
            .catch(function() {
                if (btn) {
                    btn.disabled = false;
                }
            });
        },

        saveOrderNotes: function(notes) {
            var formData = new FormData();
            formData.append('action', 'boostcart_save_notes');
            formData.append('nonce', boostcart_params.nonce);
            formData.append('notes', notes);

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            });
        },

        refreshCart: function(autoOpen) {
            var self = this;
            var formData = new FormData();
            formData.append('action', 'boostcart_get_cart');
            formData.append('nonce', boostcart_params.nonce);

            fetch(boostcart_params.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(res) {
                if (res.success && res.data) {
                    self.hydrateDrawer(res.data);
                    if (autoOpen && boostcart_params.options.auto_open_on_add === 'yes') {
                        self.open();
                    }
                }
            });
        },

        hydrateDrawer: function(data) {
            if (!this.drawer) return;

            // Update Drawer HTML
            if (data.drawer_html) {
                this.drawer.innerHTML = data.drawer_html;
            }

            // Update Header & Launcher counts
            var count = typeof data.count !== 'undefined' ? data.count : 0;
            var headerCount = document.getElementById('boostcart-header-count');
            if (headerCount) {
                headerCount.textContent = '(' + count + ')';
            }

            var launcherBadge = document.getElementById('boostcart-launcher-count');
            if (launcherBadge) {
                launcherBadge.textContent = count;
                if (count === 0) {
                    launcherBadge.classList.add('is-empty');
                } else {
                    launcherBadge.classList.remove('is-empty');
                }
            }

            // Re-bind close button
            this.closeBtn = document.getElementById('boostcart-close-drawer');
            if (this.closeBtn) {
                var self = this;
                this.closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    self.close();
                });
            }

            // Re-init Timer if active
            this.initTimer();

            // Announce to screen readers
            this.announce(count + ' ' + (count === 1 ? 'item' : 'items') + ' in cart.');

            // Trigger standard WooCommerce fragment and cart refresh events
            if (typeof jQuery !== 'undefined') {
                jQuery(document.body).trigger('wc_fragment_refresh');
                jQuery(document.body).trigger('wc_fragments_refreshed');
            }
        },

        initTimer: function() {
            var clockEl = document.querySelector('.boostcart-timer-clock');
            if (!clockEl) {
                clearInterval(this.timerInterval);
                return;
            }

            // Server-anchored countdown: expiry comes from the WC session, so a
            // page refresh or sessionStorage edit cannot extend the reservation.
            var expiresAt = parseInt(clockEl.dataset.expires, 10) || 0;
            var serverNow = parseInt(clockEl.dataset.serverNow, 10) || Math.floor(Date.now() / 1000);
            var skew = serverNow - Math.floor(Date.now() / 1000);

            clearInterval(this.timerInterval);

            var self = this;
            var updateClock = function() {
                var currentNow = Math.floor(Date.now() / 1000) + skew;
                var remaining = Math.max(0, expiresAt - currentNow);
                var mins = Math.floor(remaining / 60);
                var secs = remaining % 60;
                clockEl.textContent = (mins < 10 ? '0' : '') + mins + ':' + (secs < 10 ? '0' : '') + secs;

                if (remaining <= 0) {
                    clearInterval(self.timerInterval);
                    // Reservation window is over — remove urgency messaging honestly.
                    var banner = document.getElementById('boostcart-timer-banner');
                    if (banner) {
                        banner.style.display = 'none';
                    }
                }
            };

            updateClock();
            this.timerInterval = setInterval(updateClock, 1000);
        },

        initExitIntent: function() {
            var cfg = boostcart_params.abandonment;
            if (!cfg || !cfg.enabled) return;

            var self = this;
            var triggerExit = function() {
                if (self.exitIntentFired || sessionStorage.getItem('boostcart_exit_dismissed') === 'yes') return;

                // Check if cart has items
                var countBadge = document.getElementById('boostcart-launcher-count');
                var count = countBadge ? parseInt(countBadge.textContent, 10) : 0;
                if (count <= 0) return;

                self.exitIntentFired = true;
                var banner = document.getElementById('boostcart-exit-flash');
                if (banner) {
                    banner.style.display = 'flex';
                }
                self.open();

                // Auto-apply promo coupon if configured
                if (cfg.auto_apply && cfg.coupon_code) {
                    var input = document.getElementById('boostcart-coupon-code');
                    if (input) {
                        input.value = cfg.coupon_code;
                        self.applyCoupon();
                    }
                }
            };

            // Desktop: Mouse leaving viewport towards top
            document.documentElement.addEventListener('mouseleave', function(e) {
                if (e.clientY <= 15) {
                    triggerExit();
                }
            });

            // Idle timer fallback for mobile/tablet
            var resetIdle = function() {
                clearTimeout(self.idleTimer);
                self.idleTimer = setTimeout(triggerExit, (cfg.idle_seconds || 45) * 1000);
            };

            window.addEventListener('mousemove', resetIdle, { passive: true });
            window.addEventListener('scroll', resetIdle, { passive: true });
            window.addEventListener('touchstart', resetIdle, { passive: true });
            resetIdle();
        },

        setLoading: function(loading) {
            this.isUpdating = loading;
            if (this.drawer) {
                if (loading) {
                    this.drawer.classList.add('is-loading');
                } else {
                    this.drawer.classList.remove('is-loading');
                }
            }
        }
    };

    BoostCart.init();
    window.BoostCart = BoostCart;
})();
