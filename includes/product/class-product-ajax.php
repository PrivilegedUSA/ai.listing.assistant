<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Product_Ajax {

    /**
     * Register hooks.
     */
    public function __construct() {
        add_action( 'wp_ajax_apla_generate_draft', array( $this, 'generate_draft' ) );
        add_action( 'wp_ajax_apla_apply_draft', array( $this, 'apply_draft' ) );
    }

    /**
     * Generate an AI listing draft.
     *
     * @return void
     */
    public function generate_draft() {
        check_ajax_referer( 'apla_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'edit_products' ) ) {
            wp_send_json_error( array( 'message' => __( 'You do not have permission to do that.', 'ai-listing-assistant' ) ), 403 );
        }

        $product_id        = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
        $custom_image_id   = isset( $_POST['custom_image_id'] ) ? absint( $_POST['custom_image_id'] ) : 0;
        $custom_image_url  = isset( $_POST['custom_image_url'] ) ? esc_url_raw( wp_unslash( $_POST['custom_image_url'] ) ) : '';
        $has_valid_product = $product_id && 'product' === get_post_type( $product_id );

        if ( ! $has_valid_product && ! $custom_image_id && empty( $custom_image_url ) ) {
            wp_send_json_error( array( 'message' => __( 'Invalid product.', 'ai-listing-assistant' ) ), 400 );
        }

        $image_urls = $this->get_generation_image_urls( $product_id, $custom_image_id, $custom_image_url );

        if ( empty( $image_urls ) ) {
            wp_send_json_error( array( 'message' => __( 'Choose a custom generation image or set a featured image before generating a draft.', 'ai-listing-assistant' ) ), 400 );
        }

        $context = array(
            'notes'               => isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '',
            'brand'               => isset( $_POST['brand'] ) ? sanitize_text_field( wp_unslash( $_POST['brand'] ) ) : '',
            'condition'           => isset( $_POST['condition'] ) ? sanitize_text_field( wp_unslash( $_POST['condition'] ) ) : '',
            'size'                => isset( $_POST['size'] ) ? sanitize_text_field( wp_unslash( $_POST['size'] ) ) : '',
            'tone'                => isset( $_POST['tone'] ) ? sanitize_text_field( wp_unslash( $_POST['tone'] ) ) : '',
            'cost'                => isset( $_POST['cost'] ) ? sanitize_text_field( wp_unslash( $_POST['cost'] ) ) : '',
            'existing_categories' => $this->get_existing_category_names(),
        );

        $prompt = APLA_Prompt_Builder::build_listing_prompt( $context );
        $client = new APLA_OpenAI_Client();
        $raw    = $client->generate_listing_draft( $prompt, $image_urls );

        if ( is_wp_error( $raw ) ) {
            wp_send_json_error( array( 'message' => $raw->get_error_message() ), 400 );
        }

        $parsed = APLA_Response_Parser::parse_listing_response( $raw );

        if ( is_wp_error( $parsed ) ) {
            wp_send_json_error( array( 'message' => $parsed->get_error_message() ), 400 );
        }

        wp_send_json_success( array( 'preview' => $parsed ) );
    }

    /**
     * Apply selected preview fields to the editor screen only.
     *
     * @return void
     */
    public function apply_draft() {
        check_ajax_referer( 'apla_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'edit_products' ) ) {
            wp_send_json_error( array( 'message' => __( 'You do not have permission to do that.', 'ai-listing-assistant' ) ), 403 );
        }

        wp_send_json_success( array( 'message' => __( 'Draft fields prepared in the editor. Save or update the product to keep them.', 'ai-listing-assistant' ) ) );
    }

    /**
     * Get generation image URLs from either a custom selected image or product images.
     *
     * @param int    $product_id Product ID.
     * @param int    $custom_image_id Custom image attachment ID.
     * @param string $custom_image_url Custom image URL.
     * @return array
     */
    private function get_generation_image_urls( $product_id, $custom_image_id = 0, $custom_image_url = '' ) {
        $image_urls = array();

        if ( $custom_image_id ) {
            $custom_attachment_url = wp_get_attachment_image_url( $custom_image_id, 'large' );
            if ( $custom_attachment_url ) {
                $image_urls[] = $custom_attachment_url;
            }
        }

        if ( empty( $image_urls ) && ! empty( $custom_image_url ) ) {
            $image_urls[] = esc_url_raw( $custom_image_url );
        }

        if ( ! empty( $image_urls ) ) {
            return array_values( array_unique( array_filter( $image_urls ) ) );
        }

        if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
            return array();
        }

        $settings   = APLA_Settings::get_settings();
        $max_images = max( 1, absint( $settings['max_images'] ) );

        $featured_id = get_post_thumbnail_id( $product_id );
        if ( $featured_id ) {
            $featured_url = wp_get_attachment_image_url( $featured_id, 'large' );
            if ( $featured_url ) {
                $image_urls[] = $featured_url;
            }
        }

        $gallery_ids = get_post_meta( $product_id, '_product_image_gallery', true );
        if ( ! empty( $gallery_ids ) ) {
            $gallery_ids = array_filter( array_map( 'absint', explode( ',', $gallery_ids ) ) );
            foreach ( $gallery_ids as $gallery_id ) {
                if ( count( $image_urls ) >= $max_images ) {
                    break;
                }

                $gallery_url = wp_get_attachment_image_url( $gallery_id, 'large' );
                if ( $gallery_url ) {
                    $image_urls[] = $gallery_url;
                }
            }
        }

        return array_values( array_unique( array_filter( $image_urls ) ) );
    }

    /**
     * Get existing product category names to guide the model toward real terms.
     *
     * @return array
     */
    private function get_existing_category_names() {
        $terms = get_terms(
            array(
                'taxonomy'   => 'product_cat',
                'hide_empty' => false,
                'fields'     => 'names',
                'number'     => 100,
            )
        );

        if ( is_wp_error( $terms ) || empty( $terms ) || ! is_array( $terms ) ) {
            return array();
        }

        $terms = array_map( 'sanitize_text_field', $terms );
        $terms = array_filter( $terms );
        sort( $terms );

        return array_values( array_unique( $terms ) );
    }
}
