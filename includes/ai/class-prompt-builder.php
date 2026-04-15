<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Prompt_Builder {

    /**
     * Build the listing prompt.
     *
     * @param array $context Generation context.
     * @return string
     */
    public static function build_listing_prompt( $context ) {
        $tone                = isset( $context['tone'] ) ? sanitize_text_field( $context['tone'] ) : 'professional';
        $notes               = isset( $context['notes'] ) ? sanitize_textarea_field( $context['notes'] ) : '';
        $brand               = isset( $context['brand'] ) ? sanitize_text_field( $context['brand'] ) : '';
        $condition           = isset( $context['condition'] ) ? sanitize_text_field( $context['condition'] ) : '';
        $size                = isset( $context['size'] ) ? sanitize_text_field( $context['size'] ) : '';
        $cost                = isset( $context['cost'] ) ? sanitize_text_field( $context['cost'] ) : '';
        $existing_categories = isset( $context['existing_categories'] ) && is_array( $context['existing_categories'] ) ? $context['existing_categories'] : array();

        $is_pro = defined( 'APLA_IS_PRO' ) && APLA_IS_PRO;

        if ( $is_pro ) {
            $instructions = array(
                'You are generating a WooCommerce product listing draft from product image(s) and seller notes.',
                'Do not invent a brand, model number, dimensions, materials, or certifications if you are not reasonably confident.',
                'If something is unclear, stay generic and avoid false specifics.',
                'Write clean, natural sales copy that is easy to review and edit.',
                'Return valid JSON only. Do not include markdown fences or commentary.',
                'Use this exact JSON shape: {"title":"","short_description":"","long_description":"","bullet_highlights":[],"tags":[],"attributes":[{"name":"","options":[]}],"category_suggestion":"","price_suggestion":{"low":"","target":"","high":"","reasoning":""},"seo_meta_description":"","sku_ideas":[]}',
                'Keep the title concise and readable.',
                'Keep the short_description to 1 short paragraph.',
                'Keep the long_description to 2 to 4 short paragraphs or a paragraph plus a compact bullet-style section expressed as plain text.',
                'bullet_highlights must be a JSON array of 3 to 6 short selling points, each concise and specific when possible.',
                'tags must be a JSON array of short keyword phrases with no # symbols.',
                'attributes must be a JSON array of objects. Each object must have a short attribute name and an options array. Use likely buyer-useful attributes such as Brand, Color, Material, Size, or Type when supported by the image or seller notes. Do not invent exact facts when uncertain.',
                'category_suggestion must be one best-fit WooCommerce category name from the allowed category list when possible. If none fit well, return an empty string.',
                'price_suggestion.low, target, and high should be realistic estimate strings such as "$24.99". They are suggestions only, not guaranteed market prices.',
                'price_suggestion.reasoning should be brief and mention that the estimate is based on the image and seller notes only.',
                'seo_meta_description should be a concise, click-friendly meta description around 120 to 155 characters.',
                'sku_ideas must be a JSON array of 3 to 5 concise SKU ideas using only letters, numbers, and hyphens.',
                'Tone: ' . $tone . '.',
            );
        } else {
            $instructions = array(
                'You are generating a WooCommerce product listing draft from product image(s) and seller notes.',
                'Do not invent a brand, model number, dimensions, materials, or certifications if you are not reasonably confident.',
                'If something is unclear, stay generic and avoid false specifics.',
                'Write clean, natural sales copy that is easy to review and edit.',
                'Return valid JSON only. Do not include markdown fences or commentary.',
                'Use this exact JSON shape: {"title":"","short_description":"","long_description":"","price_suggestion":{"low":"","target":"","high":"","reasoning":""}}',
                'Keep the title concise and readable.',
                'Keep the short_description to 1 short paragraph.',
                'Keep the long_description to 2 to 4 short paragraphs.',
                'price_suggestion.low, target, and high should be realistic estimate strings such as "$24.99". They are suggestions only, not guaranteed market prices.',
                'price_suggestion.reasoning should be brief and mention that the estimate is based on the image and seller notes only.',
                'Do not include tags, attributes, category suggestions, SEO meta descriptions, or SKU ideas in the JSON.',
                'Tone: ' . $tone . '.',
            );
        }

        if ( $is_pro && ! empty( $existing_categories ) ) {
            $instructions[] = 'Allowed category names for category_suggestion: ' . implode( ', ', array_map( 'sanitize_text_field', $existing_categories ) ) . '.';
        }

        if ( ! empty( $brand ) ) {
            $instructions[] = 'Brand provided by seller: ' . $brand . '.';
        }

        if ( ! empty( $condition ) ) {
            $instructions[] = 'Condition provided by seller: ' . $condition . '.';
        }

        if ( ! empty( $size ) ) {
            $instructions[] = 'Size or dimensions provided by seller: ' . $size . '.';
        }

        if ( '' !== $cost ) {
            $instructions[] = 'Seller cost reference: ' . $cost . '. Use it only as a soft hint for the suggested price range.';
        }

        if ( ! empty( $notes ) ) {
            $instructions[] = 'Seller notes: ' . $notes;
        }

        return implode( "\n", $instructions );
    }
}
