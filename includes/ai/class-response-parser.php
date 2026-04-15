<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Response_Parser {

    /**
     * Parse the Responses API payload into normalized listing data.
     *
     * @param array $response Decoded API response.
     * @return array|WP_Error
     */
    public static function parse_listing_response( $response ) {
        $json_string = '';

        if ( ! empty( $response['output_text'] ) && is_string( $response['output_text'] ) ) {
            $json_string = $response['output_text'];
        }

        if ( empty( $json_string ) && ! empty( $response['output'] ) && is_array( $response['output'] ) ) {
            foreach ( $response['output'] as $output_item ) {
                if ( empty( $output_item['content'] ) || ! is_array( $output_item['content'] ) ) {
                    continue;
                }

                foreach ( $output_item['content'] as $content_item ) {
                    if ( isset( $content_item['type'], $content_item['text'] ) && 'output_text' === $content_item['type'] ) {
                        $json_string .= $content_item['text'];
                    }
                }
            }
        }

        if ( empty( $json_string ) ) {
            return new WP_Error( 'apla_empty_response', __( 'No usable text was returned by the API.', 'ai-listing-assistant' ) );
        }

        $decoded = json_decode( $json_string, true );

        if ( ! is_array( $decoded ) ) {
            return new WP_Error( 'apla_invalid_json', __( 'The AI response was not valid JSON.', 'ai-listing-assistant' ) );
        }

        $tags = array();

        if ( ! empty( $decoded['tags'] ) && is_array( $decoded['tags'] ) ) {
            foreach ( $decoded['tags'] as $tag ) {
                $clean_tag = sanitize_text_field( $tag );
                if ( '' !== $clean_tag ) {
                    $tags[] = $clean_tag;
                }
            }
        }

        $bullet_highlights = array();

        if ( ! empty( $decoded['bullet_highlights'] ) && is_array( $decoded['bullet_highlights'] ) ) {
            foreach ( $decoded['bullet_highlights'] as $highlight ) {
                $clean_highlight = sanitize_text_field( $highlight );
                if ( '' !== $clean_highlight ) {
                    $bullet_highlights[] = $clean_highlight;
                }
            }
        }

        $attributes = array();
        $sku_ideas  = array();

        if ( ! empty( $decoded['attributes'] ) && is_array( $decoded['attributes'] ) ) {
            foreach ( $decoded['attributes'] as $attribute ) {
                if ( empty( $attribute['name'] ) || empty( $attribute['options'] ) || ! is_array( $attribute['options'] ) ) {
                    continue;
                }

                $name = sanitize_text_field( $attribute['name'] );
                if ( '' === $name ) {
                    continue;
                }

                $options = array();

                foreach ( $attribute['options'] as $option ) {
                    $clean_option = sanitize_text_field( $option );
                    if ( '' !== $clean_option ) {
                        $options[] = $clean_option;
                    }
                }

                if ( empty( $options ) ) {
                    continue;
                }

                $attributes[] = array(
                    'name'    => $name,
                    'options' => array_values( array_unique( $options ) ),
                );
            }
        }

        $price = array(
            'low'       => '',
            'target'    => '',
            'high'      => '',
            'reasoning' => '',
        );

        if ( ! empty( $decoded['price_suggestion'] ) && is_array( $decoded['price_suggestion'] ) ) {
            $price['low']       = isset( $decoded['price_suggestion']['low'] ) ? sanitize_text_field( $decoded['price_suggestion']['low'] ) : '';
            $price['target']    = isset( $decoded['price_suggestion']['target'] ) ? sanitize_text_field( $decoded['price_suggestion']['target'] ) : '';
            $price['high']      = isset( $decoded['price_suggestion']['high'] ) ? sanitize_text_field( $decoded['price_suggestion']['high'] ) : '';
            $price['reasoning'] = isset( $decoded['price_suggestion']['reasoning'] ) ? sanitize_textarea_field( $decoded['price_suggestion']['reasoning'] ) : '';
        }

        if ( ! empty( $decoded['sku_ideas'] ) && is_array( $decoded['sku_ideas'] ) ) {
            foreach ( $decoded['sku_ideas'] as $sku_idea ) {
                $sku_idea = strtoupper( sanitize_text_field( $sku_idea ) );
                $sku_idea = preg_replace( '/[^A-Z0-9-]/', '', $sku_idea );

                if ( empty( $sku_idea ) ) {
                    continue;
                }

                $sku_ideas[] = $sku_idea;
            }

            $sku_ideas = array_values( array_unique( $sku_ideas ) );
        }

        return array(
            'title'               => isset( $decoded['title'] ) ? sanitize_text_field( $decoded['title'] ) : '',
            'short_description'   => isset( $decoded['short_description'] ) ? wp_kses_post( $decoded['short_description'] ) : '',
            'long_description'    => isset( $decoded['long_description'] ) ? wp_kses_post( $decoded['long_description'] ) : '',
            'bullet_highlights'   => $bullet_highlights,
            'tags'                => $tags,
            'attributes'          => $attributes,
            'category_suggestion'   => isset( $decoded['category_suggestion'] ) ? sanitize_text_field( $decoded['category_suggestion'] ) : '',
            'price_suggestion'    => $price,
            'seo_meta_description' => isset( $decoded['seo_meta_description'] ) ? sanitize_text_field( $decoded['seo_meta_description'] ) : '',
            'sku_ideas'           => $sku_ideas,
        );
    }
}
