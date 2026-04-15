<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Product_Applier {

    /**
     * Apply selected draft fields.
     *
     * @param int   $product_id Product ID.
     * @param array $draft Draft values.
     * @param array $fields Selected fields.
     * @return true|WP_Error
     */
    public static function apply_fields( $product_id, $draft, $fields ) {
        if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
            return new WP_Error( 'apla_invalid_product', __( 'Invalid product.', 'ai-listing-assistant' ) );
        }

        $post_update = array(
            'ID' => $product_id,
        );

        if ( in_array( 'title', $fields, true ) && ! empty( $draft['title'] ) ) {
            $post_update['post_title'] = $draft['title'];
        }

        if ( in_array( 'short_description', $fields, true ) ) {
            $post_update['post_excerpt'] = isset( $draft['short_description'] ) ? $draft['short_description'] : '';
        }

        if ( in_array( 'long_description', $fields, true ) ) {
            $post_update['post_content'] = isset( $draft['long_description'] ) ? $draft['long_description'] : '';
        }

        if ( count( $post_update ) > 1 ) {
            wp_update_post( wp_slash( $post_update ) );
        }

        if ( in_array( 'tags', $fields, true ) && ! empty( $draft['tags'] ) && is_array( $draft['tags'] ) ) {
            wp_set_object_terms( $product_id, $draft['tags'], 'product_tag', false );
        }

        return true;
    }
}
