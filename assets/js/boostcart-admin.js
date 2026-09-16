/**
 * BoostCart Admin Scripts
 */

jQuery(document).ready(function($) {
    'use strict';

    // 1. Dismiss Onboarding Checklist
    $('#boostcart-dismiss-checklist').on('click', function(e) {
        e.preventDefault();
        $('#boostcart-checklist-box').slideUp(250);

        if (typeof boostcart_admin !== 'undefined') {
            $.post(boostcart_admin.ajax_url, {
                action: 'boostcart_dismiss_checklist',
                nonce: boostcart_admin.nonce
            });
        }
    });

    // 2. Dynamic color picker preview & simulator update
    function updateSimulatorStyles() {
        var primaryColor = $('#primary_color').val() || '#2563eb';
        var progressColor = $('#progress_bar_color').val() || '#10b981';
        var btnBg = $('#checkout_btn_bg').val() || '#2563eb';
        var btnText = $('#checkout_btn_text').val() || '#ffffff';
        var radius = $('#border_radius').val() || 8;

        $('#boostcart-preview-bar-fill').css('background-color', progressColor);
        $('#boostcart-preview-btn-checkout').css({
            'background-color': btnBg,
            'color': btnText,
            'border-radius': radius + 'px'
        });
        $('#boostcart-preview-box').css('border-radius', radius + 'px');
    }

    $('input[type="color"], input[name="border_radius"]').on('input change', function() {
        updateSimulatorStyles();
    });

    // 3. Test Open Drawer Simulator Button in Admin
    $('#boostcart-trigger-preview').on('click', function(e) {
        e.preventDefault();
        updateSimulatorStyles();
        $('#boostcart-preview-modal').fadeIn(200);
    });

    $('#boostcart-preview-close, #boostcart-preview-done').on('click', function(e) {
        e.preventDefault();
        $('#boostcart-preview-modal').fadeOut(200);
    });

    // 4. Deactivation Feedback Modal on plugins.php
    var deactivateLink = $('tr[data-slug="rs-cart-drawer-for-woocommerce"] .deactivate a, tr[data-plugin="rs-cart-drawer-for-woocommerce/rs-cart-drawer-for-woocommerce.php"] .deactivate a');
    var modal = $('#boostcart-deactivate-modal');
    var targetHref = '';

    if (deactivateLink.length && modal.length) {
        deactivateLink.on('click', function(e) {
            e.preventDefault();
            targetHref = $(this).attr('href');
            modal.fadeIn(200);
        });

        // Close modal button
        $('#boostcart-modal-close-btn').on('click', function() {
            modal.fadeOut(200);
        });

        // Reason Radio Change
        $('input[name="boostcart_reason"]').on('change', function() {
            var val = $(this).val();
            if (val === 'theme_conflict') {
                $('#boostcart-support-box').slideDown(150);
                $('#boostcart-feature-box').slideUp(150);
            } else if (val === 'missing_feature') {
                $('#boostcart-feature-box').slideDown(150);
                $('#boostcart-support-box').slideUp(150);
            } else {
                $('#boostcart-support-box').slideUp(150);
                $('#boostcart-feature-box').slideUp(150);
            }
        });

        // Skip & Deactivate
        $('#boostcart-skip-deactivate').on('click', function() {
            if (targetHref) {
                window.location.href = targetHref;
            }
        });

        // Submit & Deactivate
        $('#boostcart-submit-deactivate').on('click', function() {
            var reason = $('input[name="boostcart_reason"]:checked').val() || 'not_specified';
            var details = $('#boostcart-feature-text').val() || '';

            $(this).prop('disabled', true).text('Deactivating...');

            if (typeof boostcart_admin !== 'undefined') {
                $.post(boostcart_admin.ajax_url, {
                    action: 'boostcart_deactivation_feedback',
                    nonce: boostcart_admin.nonce,
                    reason: reason,
                    details: details
                }).always(function() {
                    if (targetHref) {
                        window.location.href = targetHref;
                    }
                });
            } else if (targetHref) {
                window.location.href = targetHref;
            }
        });
    }
});
