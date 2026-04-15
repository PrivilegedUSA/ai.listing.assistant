<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_OpenAI_Client {

    /**
     * Create a listing draft from prompt and images.
     *
     * @param string $prompt Prompt text.
     * @param array  $image_urls Image URLs.
     * @return array|WP_Error
     */
    public function generate_listing_draft( $prompt, $image_urls = array() ) {
        $settings = APLA_Settings::get_settings();
        $api_key  = trim( $settings['api_key'] );
        $model    = trim( $settings['model'] );

        if ( empty( $api_key ) ) {
            return new WP_Error( 'apla_missing_api_key', __( 'OpenAI API key is missing. Add it in WooCommerce → AI Listing Assistant.', 'ai-listing-assistant' ) );
        }

        $content = array(
            array(
                'type' => 'input_text',
                'text' => $prompt,
            ),
        );

        foreach ( $image_urls as $image_url ) {
            $content[] = array(
                'type'      => 'input_image',
                'image_url' => esc_url_raw( $image_url ),
            );
        }

        $body = array(
            'model'      => $model,
            'input'      => array(
                array(
                    'role'    => 'user',
                    'content' => $content,
                ),
            ),
            'text'       => array(
                'format' => array(
                    'type' => 'json_object',
                ),
            ),
            'max_output_tokens' => 1200,
        );

        $response = wp_remote_post(
            'https://api.openai.com/v1/responses',
            array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . $api_key,
                    'Content-Type'  => 'application/json',
                ),
                'body'    => wp_json_encode( $body ),
                'timeout' => 60,
            )
        );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        $status_code = wp_remote_retrieve_response_code( $response );
        $raw_body    = wp_remote_retrieve_body( $response );
        $decoded     = json_decode( $raw_body, true );

        if ( 200 > $status_code || 300 <= $status_code ) {
            $message = __( 'The OpenAI request failed.', 'ai-listing-assistant' );

            if ( ! empty( $decoded['error']['message'] ) ) {
                $message = sanitize_text_field( $decoded['error']['message'] );
            }

            return new WP_Error( 'apla_api_error', $message, array( 'status' => $status_code ) );
        }

        return is_array( $decoded ) ? $decoded : array();
    }
}
