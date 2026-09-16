<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-header-banner">
    <div class="boostcart-logo-area">
        <h1>🛒 RS Cart Drawer <span>v<?php echo esc_html(BOOSTCART_VERSION); ?></span></h1>
        <p><?php esc_html_e('Interactive slide-in cart drawer with free shipping rewards and product upsells for WooCommerce.', 'rs-cart-drawer-for-woocommerce'); ?></p>
    </div>
    <div class="boostcart-header-actions">
        <span class="boostcart-badge-hpos">✓ HPOS Ready</span>
        <span class="boostcart-badge-blocks">✓ Blocks Ready</span>
    </div>
</div>

<!-- Onboarding 3-Step Setup Checklist -->
<?php include BOOSTCART_PATH . 'includes/admin/views/checklist.php'; ?>

<h2 class="nav-tab-wrapper boostcart-tabs">
    <a href="?page=boostcart-settings&tab=general" class="nav-tab <?php echo $active_tab === 'general' ? 'nav-tab-active' : ''; ?>">⚙️ <?php esc_html_e('General', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=design" class="nav-tab <?php echo $active_tab === 'design' ? 'nav-tab-active' : ''; ?>">🎨 <?php esc_html_e('Design', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=rewards" class="nav-tab <?php echo $active_tab === 'rewards' ? 'nav-tab-active' : ''; ?>">🏆 <?php esc_html_e('Rewards Bar', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=addons" class="nav-tab <?php echo $active_tab === 'addons' ? 'nav-tab-active' : ''; ?>">🛡️ <?php esc_html_e('Micro Add-Ons', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=upsells" class="nav-tab <?php echo $active_tab === 'upsells' ? 'nav-tab-active' : ''; ?>">🛍️ <?php esc_html_e('In-Cart Upsells', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=bump" class="nav-tab <?php echo $active_tab === 'bump' ? 'nav-tab-active' : ''; ?>">⚡ <?php esc_html_e('Checkout Bump', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=abandonment" class="nav-tab <?php echo $active_tab === 'abandonment' ? 'nav-tab-active' : ''; ?>">🚀 <?php esc_html_e('Abandonment & Leads', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=integrations" class="nav-tab <?php echo $active_tab === 'integrations' ? 'nav-tab-active' : ''; ?>">🔌 <?php esc_html_e('Integrations', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=timer" class="nav-tab <?php echo $active_tab === 'timer' ? 'nav-tab-active' : ''; ?>">⏳ <?php esc_html_e('Urgency Timer', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=analytics" class="nav-tab <?php echo $active_tab === 'analytics' ? 'nav-tab-active' : ''; ?>">📈 <?php esc_html_e('ROI Analytics', 'rs-cart-drawer-for-woocommerce'); ?></a>
    <a href="?page=boostcart-settings&tab=pro" class="nav-tab <?php echo $active_tab === 'pro' ? 'nav-tab-active' : ''; ?>">💎 <?php esc_html_e('Pro Features', 'rs-cart-drawer-for-woocommerce'); ?></a>
</h2>
