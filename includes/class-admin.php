<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Admin {

    /**
     * Register hooks.
     */
    public function __construct() {
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    /**
     * Enqueue admin assets only on product edit screens and plugin settings.
     *
     * @param string $hook_suffix Current screen hook.
     * @return void
     */
    public function enqueue_assets( $hook_suffix ) {
        $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

        $is_product_screen = $screen && 'product' === $screen->post_type && in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true );
        $is_settings_page = 'woocommerce_page_apla-settings' === $hook_suffix;

        if ( ! $is_product_screen && ! $is_settings_page ) {
            return;
        }

        wp_enqueue_style(
            'apla-admin',
            APLA_URL . 'assets/css/admin.css',
            array(),
            APLA_VERSION
        );

        if ( $is_product_screen ) {
            wp_enqueue_media();

            wp_enqueue_script(
                'apla-admin',
                APLA_URL . 'assets/js/admin.js',
                array( 'jquery' ),
                APLA_VERSION,
                true
            );

            wp_localize_script(
                'apla-admin',
                'aplaAdmin',
                array(
                    'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                    'nonce'   => wp_create_nonce( 'apla_admin_nonce' ),
                    'i18n'    => array(
                        'generating'        => __( 'Generating draft...', 'ai-listing-assistant' ),
                        'applying'          => __( 'Applying selected fields...', 'ai-listing-assistant' ),
                        'error'             => __( 'Something went wrong. Please try again.', 'ai-listing-assistant' ),
                        'saved'             => __( 'Draft fields filled into the editor. Save or update the product to keep them. Suggested price is stored as plugin meta only.', 'ai-listing-assistant' ),
                                                                        'selectImage'       => __( 'Select generation image', 'ai-listing-assistant' ),
                        'useImage'          => __( 'Use this image', 'ai-listing-assistant' ),
                        'removeImage'       => __( 'Remove image', 'ai-listing-assistant' ),
                        'missingImage'      => __( 'Set a product image or choose a custom generation image first.', 'ai-listing-assistant' ),
                        'selectField'       => __( 'Select at least one field to apply.', 'ai-listing-assistant' ),
                        'nothingToApply'    => __( 'Generate a draft before applying fields.', 'ai-listing-assistant' ),
                        'previewCleared'    => __( 'Preview cleared.', 'ai-listing-assistant' ),
                    ),
                )
            );
        }
    }
}
