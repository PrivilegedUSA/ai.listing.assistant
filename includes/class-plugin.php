<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Plugin {

    /**
     * Boot the plugin.
     *
     * @return void
     */
    public function run() {
        $this->load_dependencies();


        if ( is_admin() ) {
            new APLA_Admin();
            new APLA_Settings();
            new APLA_Product_Panel();
            new APLA_Product_Ajax();
        }

        new APLA_WooCommerce();
    }

    /**
     * Load class dependencies.
     *
     * @return void
     */
    private function load_dependencies() {
        require_once APLA_PATH . 'includes/class-admin.php';
        require_once APLA_PATH . 'includes/class-settings.php';
        require_once APLA_PATH . 'includes/ai/class-openai-client.php';
        require_once APLA_PATH . 'includes/ai/class-prompt-builder.php';
        require_once APLA_PATH . 'includes/ai/class-response-parser.php';
        require_once APLA_PATH . 'includes/product/class-product-panel.php';
        require_once APLA_PATH . 'includes/product/class-product-ajax.php';
        require_once APLA_PATH . 'includes/product/class-product-applier.php';
        require_once APLA_PATH . 'includes/integrations/class-woocommerce.php';
    }
}
