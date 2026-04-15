<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap apla-settings-wrap">
    <div class="apla-settings-hero apla-settings-hero--banner">
        <div class="apla-settings-hero__copy">
            <h1><?php esc_html_e( 'A.I. Listing Assistant', 'ai-listing-assistant' ); ?></h1>
            <p class="apla-settings-lead"><?php esc_html_e( 'Set your OpenAI API key and default generation options for WooCommerce product drafts.', 'ai-listing-assistant' ); ?></p>
            <div class="apla-settings-badges">
                <span class="apla-badge"><?php esc_html_e( 'WooCommerce', 'ai-listing-assistant' ); ?></span>
                <span class="apla-badge"><?php esc_html_e( 'Admin-side only', 'ai-listing-assistant' ); ?></span>
                <span class="apla-badge"><?php esc_html_e( 'Free version', 'ai-listing-assistant' ); ?></span>
            </div>
        </div>
    </div>

    <?php settings_errors(); ?>

    <div class="apla-settings-grid">
        <div class="apla-settings-main">
            <form method="post" action="options.php" class="apla-settings-card">
                <div class="apla-settings-card__header">
                    <h2><?php esc_html_e( 'General Settings', 'ai-listing-assistant' ); ?></h2>
                    <p><?php esc_html_e( 'These settings control how draft generation works across your WooCommerce product editor.', 'ai-listing-assistant' ); ?></p>
                </div>

                <div class="apla-settings-card__body">
                    <?php settings_fields( 'apla_settings_group' ); ?>
                    <?php do_settings_sections( 'apla-settings' ); ?>
                </div>

                <div class="apla-settings-card__footer">
                    <?php submit_button( __( 'Save Settings', 'ai-listing-assistant' ), 'primary', 'submit', false ); ?>
                </div>
            </form>
        </div>

        <aside class="apla-settings-side">
            <div class="apla-settings-card">
                <div class="apla-settings-card__header">
                    <h2><?php esc_html_e( 'Free Version Includes', 'ai-listing-assistant' ); ?></h2>
                </div>
                <div class="apla-settings-card__body">
                    <ul class="apla-settings-list">
                        <li><?php esc_html_e( 'Custom generation image support', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Optional set-as-product-image toggle', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Title generation', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Short description generation', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Long description generation', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Suggested price range preview', 'ai-listing-assistant' ); ?></li>
                    </ul>
                </div>
            </div>



            <div class="apla-settings-card apla-settings-card--pro">
                <div class="apla-settings-card__header">
                    <h2><?php esc_html_e( 'Planned Pro Version', 'ai-listing-assistant' ); ?></h2>
                    <p><?php esc_html_e( 'These features are planned for a future Pro version and are not included in the current free release.', 'ai-listing-assistant' ); ?></p>
                </div>
                <div class="apla-settings-card__body">
                    <ul class="apla-settings-list">
                        <li><?php esc_html_e( 'Dokan support', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'WCFM Marketplace support', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'WC Vendors support', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Tags, attributes, and category suggestions', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'SEO meta descriptions and SKU ideas', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Bullet highlights and more advanced listing tools', 'ai-listing-assistant' ); ?></li>
                    </ul>
                </div>
            </div>

            <div class="apla-settings-card">
                <div class="apla-settings-card__header">
                    <h2><?php esc_html_e( 'Quick Notes', 'ai-listing-assistant' ); ?></h2>
                </div>
                <div class="apla-settings-card__body">
                    <ul class="apla-settings-list">
                        <li><?php esc_html_e( 'Your OpenAI API key is stored server-side only.', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'The plugin never auto-publishes products.', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Suggested price does not automatically change the WooCommerce product price.', 'ai-listing-assistant' ); ?></li>
                        <li><?php esc_html_e( 'Apply Draft fills the editor fields on the page. You still save or update the product normally.', 'ai-listing-assistant' ); ?></li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</div>
