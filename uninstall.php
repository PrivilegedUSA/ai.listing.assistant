<?php
/**
 * Uninstall cleanup for A.I. Listing Assistant.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

delete_option( 'apla_settings' );

$apla_meta_keys_list = array(
    '_apla_category_suggestion',
    '_apla_price_suggestion',
    '_apla_bullet_highlights',
    '_apla_attribute_suggestions',
    '_apla_seo_meta_description',
    '_apla_sku_ideas',
);

foreach ( $apla_meta_keys_list as $apla_meta_key ) {
    delete_post_meta_by_key( $apla_meta_key );
}
