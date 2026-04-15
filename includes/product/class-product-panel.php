<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Product_Panel {

    /**
     * Register hooks.
     */
    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
        add_action( 'save_post_product', array( $this, 'save_product_meta' ), 10, 2 );
    }

    /**
     * Add metabox to product edit screen.
     *
     * @return void
     */
    public function add_meta_box() {
        if ( ! current_user_can( 'edit_products' ) ) {
            return;
        }

        add_meta_box(
            'apla_ai_listing_assistant',
            __( 'A.I. Listing Assistant', 'ai-listing-assistant' ),
            array( $this, 'render_meta_box' ),
            'product',
            'side',
            'high'
        );
    }

    /**
     * Render metabox markup.
     *
     * @param WP_Post $post Product post object.
     * @return void
     */
    public function render_meta_box( $post ) {
        $settings              = APLA_Settings::get_settings();
        $preview               = array();
        $saved_category        = get_post_meta( $post->ID, '_apla_category_suggestion', true );
        $saved_price           = get_post_meta( $post->ID, '_apla_price_suggestion', true );
        $saved_price           = is_array( $saved_price ) ? $saved_price : array();
        $saved_price_low       = isset( $saved_price['low'] ) ? $saved_price['low'] : '';
        $saved_price_target    = isset( $saved_price['target'] ) ? $saved_price['target'] : '';
        $saved_price_high      = isset( $saved_price['high'] ) ? $saved_price['high'] : '';
        $saved_price_reason    = isset( $saved_price['reasoning'] ) ? $saved_price['reasoning'] : '';
        $saved_bullets         = get_post_meta( $post->ID, '_apla_bullet_highlights', true );
        $saved_bullets         = is_array( $saved_bullets ) ? $saved_bullets : array();
        $saved_bullets_text    = ! empty( $saved_bullets ) ? implode( "\n", array_map( 'sanitize_text_field', $saved_bullets ) ) : '';
        $saved_attributes      = get_post_meta( $post->ID, '_apla_attribute_suggestions', true );
        $saved_attributes      = is_array( $saved_attributes ) ? $saved_attributes : array();
        $saved_attributes_json = ! empty( $saved_attributes ) ? wp_json_encode( $saved_attributes ) : '';
        $saved_seo_meta        = get_post_meta( $post->ID, '_apla_seo_meta_description', true );
        $saved_sku_ideas       = get_post_meta( $post->ID, '_apla_sku_ideas', true );
        $saved_sku_ideas       = is_array( $saved_sku_ideas ) ? $saved_sku_ideas : array();
        $saved_sku_ideas_text  = ! empty( $saved_sku_ideas ) ? implode( "\n", array_map( 'sanitize_text_field', $saved_sku_ideas ) ) : '';
        $attribute_lines       = array();

        foreach ( $saved_attributes as $saved_attribute ) {
            if ( empty( $saved_attribute['name'] ) || empty( $saved_attribute['options'] ) || ! is_array( $saved_attribute['options'] ) ) {
                continue;
            }

            $attribute_lines[] = sanitize_text_field( $saved_attribute['name'] ) . ': ' . implode( ' | ', array_map( 'sanitize_text_field', $saved_attribute['options'] ) );
        }

        wp_nonce_field( 'apla_save_meta', 'apla_meta_nonce' );
        ?>
        <div class="apla-panel" data-product-id="<?php echo esc_attr( $post->ID ); ?>">
            <input type="hidden" class="apla-category-suggestion-hidden" name="apla_category_suggestion" value="<?php echo esc_attr( $saved_category ); ?>" />
            <input type="hidden" class="apla-price-low-hidden" name="apla_price_suggestion_low" value="<?php echo esc_attr( $saved_price_low ); ?>" />
            <input type="hidden" class="apla-price-target-hidden" name="apla_price_suggestion_target" value="<?php echo esc_attr( $saved_price_target ); ?>" />
            <input type="hidden" class="apla-price-high-hidden" name="apla_price_suggestion_high" value="<?php echo esc_attr( $saved_price_high ); ?>" />
            <input type="hidden" class="apla-price-reasoning-hidden" name="apla_price_suggestion_reasoning" value="<?php echo esc_attr( $saved_price_reason ); ?>" />
            <input type="hidden" class="apla-bullet-highlights-hidden" name="apla_bullet_highlights" value="<?php echo esc_attr( $saved_bullets_text ); ?>" />
            <input type="hidden" class="apla-attribute-suggestions-hidden" name="apla_attribute_suggestions" value="<?php echo esc_attr( $saved_attributes_json ); ?>" />
            <input type="hidden" class="apla-seo-meta-hidden" name="apla_seo_meta_description" value="<?php echo esc_attr( $saved_seo_meta ); ?>" />
            <input type="hidden" class="apla-sku-ideas-hidden" name="apla_sku_ideas" value="<?php echo esc_attr( $saved_sku_ideas_text ); ?>" />

            <p class="description apla-description-tight">
                <?php esc_html_e( 'Generate a reviewable draft from the product image(s) and optional notes. Apply Draft fills the editor fields on this page only. Save the product normally when you are ready.', 'ai-listing-assistant' ); ?>
            </p>

            <div class="apla-field apla-image-source">
                <label><strong><?php esc_html_e( 'Generation Image', 'ai-listing-assistant' ); ?></strong></label>
                <p class="description apla-description-tight">
                    <?php esc_html_e( 'On a brand-new product, choose a custom image here so you can generate before the product is fully saved.', 'ai-listing-assistant' ); ?>
                </p>

                <input type="hidden" id="apla-custom-image-id" value="" />
                <input type="hidden" id="apla-custom-image-url" value="" />

                <div class="apla-custom-image-preview apla-hidden">
                    <img src="" alt="" />
                </div>

                <p class="apla-image-buttons">
                    <button type="button" class="button button-secondary apla-select-image-button"><?php esc_html_e( 'Choose Custom Image', 'ai-listing-assistant' ); ?></button>
                    <button type="button" class="button-link-delete apla-remove-image-button apla-hidden"><?php esc_html_e( 'Remove', 'ai-listing-assistant' ); ?></button>
                </p>

                <p class="description">
                    <?php esc_html_e( 'If no custom image is selected, the plugin will use the product featured image and gallery when available.', 'ai-listing-assistant' ); ?>
                </p>

                <label class="apla-check-row apla-inline-option">
                    <input type="checkbox" class="apla-apply-custom-image" checked />
                    <span><?php esc_html_e( 'Also set the chosen custom image as the product image when applying', 'ai-listing-assistant' ); ?></span>
                </label>
            </div>

            <div class="apla-field">
                <label for="apla-notes"><strong><?php esc_html_e( 'Notes', 'ai-listing-assistant' ); ?></strong></label>
                <textarea id="apla-notes" class="widefat" rows="4" placeholder="<?php echo esc_attr__( 'Brand, condition, size, material, flaws, cost, tone, or anything important...', 'ai-listing-assistant' ); ?>"></textarea>
            </div>

            <div class="apla-two-col">
                <div class="apla-field">
                    <label for="apla-brand"><strong><?php esc_html_e( 'Brand', 'ai-listing-assistant' ); ?></strong></label>
                    <input type="text" id="apla-brand" class="widefat" />
                </div>
                <div class="apla-field">
                    <label for="apla-size"><strong><?php esc_html_e( 'Size', 'ai-listing-assistant' ); ?></strong></label>
                    <input type="text" id="apla-size" class="widefat" />
                </div>
            </div>

            <div class="apla-two-col">
                <div class="apla-field">
                    <label for="apla-condition"><strong><?php esc_html_e( 'Condition', 'ai-listing-assistant' ); ?></strong></label>
                    <select id="apla-condition" class="widefat">
                        <option value=""><?php esc_html_e( 'Select', 'ai-listing-assistant' ); ?></option>
                        <option value="new"><?php esc_html_e( 'New', 'ai-listing-assistant' ); ?></option>
                        <option value="like new"><?php esc_html_e( 'Like New', 'ai-listing-assistant' ); ?></option>
                        <option value="used good"><?php esc_html_e( 'Used - Good', 'ai-listing-assistant' ); ?></option>
                        <option value="used fair"><?php esc_html_e( 'Used - Fair', 'ai-listing-assistant' ); ?></option>
                        <option value="for parts or repair"><?php esc_html_e( 'For Parts / Repair', 'ai-listing-assistant' ); ?></option>
                    </select>
                </div>
                <div class="apla-field">
                    <label for="apla-tone"><strong><?php esc_html_e( 'Tone', 'ai-listing-assistant' ); ?></strong></label>
                    <select id="apla-tone" class="widefat">
                        <option value="professional" <?php selected( $settings['default_tone'], 'professional' ); ?>><?php esc_html_e( 'Professional', 'ai-listing-assistant' ); ?></option>
                        <option value="casual" <?php selected( $settings['default_tone'], 'casual' ); ?>><?php esc_html_e( 'Casual', 'ai-listing-assistant' ); ?></option>
                        <option value="luxury" <?php selected( $settings['default_tone'], 'luxury' ); ?>><?php esc_html_e( 'Luxury', 'ai-listing-assistant' ); ?></option>
                        <option value="vintage" <?php selected( $settings['default_tone'], 'vintage' ); ?>><?php esc_html_e( 'Vintage', 'ai-listing-assistant' ); ?></option>
                    </select>
                </div>
            </div>

            <div class="apla-field">
                <label for="apla-cost"><strong><?php esc_html_e( 'Cost (optional)', 'ai-listing-assistant' ); ?></strong></label>
                <input type="text" id="apla-cost" class="widefat" placeholder="<?php echo esc_attr__( 'Example: 12.00 or bought for $12', 'ai-listing-assistant' ); ?>" />
            </div>

            <p>
                <button type="button" class="button button-primary button-large apla-generate-button"><?php esc_html_e( 'Generate Draft', 'ai-listing-assistant' ); ?></button>
            </p>

            <div class="apla-status" aria-live="polite"></div>

            <div class="apla-preview <?php echo empty( $preview ) ? 'apla-hidden' : ''; ?>">
                <div class="apla-preview-header">
                    <h4><?php esc_html_e( 'Draft Preview', 'ai-listing-assistant' ); ?></h4>
                    <p class="description apla-description-tight"><?php esc_html_e( 'Review and edit the generated core listing fields before applying them to the editor.', 'ai-listing-assistant' ); ?></p>
                </div>

                <div class="apla-preview-field">
                    <label class="apla-check-row"><input type="checkbox" class="apla-apply-field" data-field="title" checked /> <span><?php esc_html_e( 'Title', 'ai-listing-assistant' ); ?></span></label>
                    <input type="text" class="widefat apla-preview-title" value="<?php echo isset( $preview['title'] ) ? esc_attr( $preview['title'] ) : ''; ?>" />
                </div>

                <div class="apla-preview-field">
                    <label class="apla-check-row"><input type="checkbox" class="apla-apply-field" data-field="short_description" checked /> <span><?php esc_html_e( 'Short Description', 'ai-listing-assistant' ); ?></span></label>
                    <textarea class="widefat apla-preview-short" rows="4"><?php echo isset( $preview['short_description'] ) ? esc_textarea( $preview['short_description'] ) : ''; ?></textarea>
                </div>

                <div class="apla-preview-field">
                    <label class="apla-check-row"><input type="checkbox" class="apla-apply-field" data-field="long_description" checked /> <span><?php esc_html_e( 'Long Description', 'ai-listing-assistant' ); ?></span></label>
                    <textarea class="widefat apla-preview-long" rows="7"><?php echo isset( $preview['long_description'] ) ? esc_textarea( $preview['long_description'] ) : ''; ?></textarea>
                </div>

                <div class="apla-preview-field apla-preview-price-wrap">
                    <label><strong><?php esc_html_e( 'Suggested Price Range', 'ai-listing-assistant' ); ?></strong></label>
                    <div class="apla-three-col">
                        <div>
                            <label for="apla-preview-price-low" class="screen-reader-text"><?php esc_html_e( 'Low price', 'ai-listing-assistant' ); ?></label>
                            <input type="text" id="apla-preview-price-low" class="widefat apla-preview-price-low" placeholder="<?php echo esc_attr__( 'Low', 'ai-listing-assistant' ); ?>" value="<?php echo esc_attr( $saved_price_low ); ?>" />
                        </div>
                        <div>
                            <label for="apla-preview-price-target" class="screen-reader-text"><?php esc_html_e( 'Target price', 'ai-listing-assistant' ); ?></label>
                            <input type="text" id="apla-preview-price-target" class="widefat apla-preview-price-target" placeholder="<?php echo esc_attr__( 'Target', 'ai-listing-assistant' ); ?>" value="<?php echo esc_attr( $saved_price_target ); ?>" />
                        </div>
                        <div>
                            <label for="apla-preview-price-high" class="screen-reader-text"><?php esc_html_e( 'High price', 'ai-listing-assistant' ); ?></label>
                            <input type="text" id="apla-preview-price-high" class="widefat apla-preview-price-high" placeholder="<?php echo esc_attr__( 'High', 'ai-listing-assistant' ); ?>" value="<?php echo esc_attr( $saved_price_high ); ?>" />
                        </div>
                    </div>
                    <textarea class="widefat apla-preview-price-reasoning" rows="3" placeholder="<?php echo esc_attr__( 'Brief pricing reasoning', 'ai-listing-assistant' ); ?>"><?php echo esc_textarea( $saved_price_reason ); ?></textarea>
                    <p class="description apla-description-tight"><?php esc_html_e( 'This does not change the live WooCommerce price fields. The suggestion is saved as plugin meta when you save or update the product.', 'ai-listing-assistant' ); ?></p>
                </div>




                <div class="apla-preview-actions">
                    <button type="button" class="button button-secondary apla-apply-button"><?php esc_html_e( 'Apply Selected Fields', 'ai-listing-assistant' ); ?></button>
                    <button type="button" class="button-link apla-clear-preview-button"><?php esc_html_e( 'Clear Preview', 'ai-listing-assistant' ); ?></button>
                </div>

                <p class="description apla-preview-footnote"><?php esc_html_e( 'Applying fills the editor fields on this page only. Save or update the product to keep the changes.', 'ai-listing-assistant' ); ?></p>
            </div>
        </div>
        <?php
    }

    /**
     * Save plugin-owned product meta on product save.
     *
     * @param int     $post_id Product ID.
     * @param WP_Post $post Post object.
     * @return void
     */
    public function save_product_meta( $post_id, $post ) {
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! $post instanceof WP_Post || 'product' !== $post->post_type ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $nonce = isset( $_POST['apla_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['apla_meta_nonce'] ) ) : '';
        if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'apla_save_meta' ) ) {
            return;
        }

        $category_suggestion = isset( $_POST['apla_category_suggestion'] ) ? sanitize_text_field( wp_unslash( $_POST['apla_category_suggestion'] ) ) : '';
        if ( '' !== $category_suggestion ) {
            update_post_meta( $post_id, '_apla_category_suggestion', $category_suggestion );
        } else {
            delete_post_meta( $post_id, '_apla_category_suggestion' );
        }

        $price_low       = isset( $_POST['apla_price_suggestion_low'] ) ? sanitize_text_field( wp_unslash( $_POST['apla_price_suggestion_low'] ) ) : '';
        $price_target    = isset( $_POST['apla_price_suggestion_target'] ) ? sanitize_text_field( wp_unslash( $_POST['apla_price_suggestion_target'] ) ) : '';
        $price_high      = isset( $_POST['apla_price_suggestion_high'] ) ? sanitize_text_field( wp_unslash( $_POST['apla_price_suggestion_high'] ) ) : '';
        $price_reasoning = isset( $_POST['apla_price_suggestion_reasoning'] ) ? sanitize_textarea_field( wp_unslash( $_POST['apla_price_suggestion_reasoning'] ) ) : '';
        $bullet_text     = isset( $_POST['apla_bullet_highlights'] ) ? sanitize_textarea_field( wp_unslash( $_POST['apla_bullet_highlights'] ) ) : '';
        $attribute_raw   = isset( $_POST['apla_attribute_suggestions'] ) ? sanitize_textarea_field( wp_unslash( $_POST['apla_attribute_suggestions'] ) ) : '';
        $seo_meta        = isset( $_POST['apla_seo_meta_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['apla_seo_meta_description'] ) ) : '';
        $sku_ideas_raw   = isset( $_POST['apla_sku_ideas'] ) ? sanitize_textarea_field( wp_unslash( $_POST['apla_sku_ideas'] ) ) : '';

        if ( '' !== $price_low || '' !== $price_target || '' !== $price_high || '' !== $price_reasoning ) {
            update_post_meta(
                $post_id,
                '_apla_price_suggestion',
                array(
                    'low'       => $price_low,
                    'target'    => $price_target,
                    'high'      => $price_high,
                    'reasoning' => $price_reasoning,
                )
            );
        } else {
            delete_post_meta( $post_id, '_apla_price_suggestion' );
        }

        if ( '' !== $bullet_text ) {
            $bullet_lines = preg_split( '/\r\n|\r|\n/', $bullet_text );
            $bullet_lines = array_values( array_filter( array_map( 'sanitize_text_field', $bullet_lines ) ) );
            update_post_meta( $post_id, '_apla_bullet_highlights', $bullet_lines );
        } else {
            delete_post_meta( $post_id, '_apla_bullet_highlights' );
        }

        if ( '' !== $seo_meta ) {
            update_post_meta( $post_id, '_apla_seo_meta_description', $seo_meta );
        } else {
            delete_post_meta( $post_id, '_apla_seo_meta_description' );
        }

        $sku_ideas = $this->sanitize_sku_ideas( $sku_ideas_raw );

        if ( ! empty( $sku_ideas ) ) {
            update_post_meta( $post_id, '_apla_sku_ideas', $sku_ideas );
        } else {
            delete_post_meta( $post_id, '_apla_sku_ideas' );
        }

        $attribute_suggestions = $this->sanitize_attribute_suggestions( $attribute_raw );

        if ( ! empty( $attribute_suggestions ) ) {
            update_post_meta( $post_id, '_apla_attribute_suggestions', $attribute_suggestions );
            $this->apply_custom_attributes_to_product( $post_id, $attribute_suggestions );
        } else {
            delete_post_meta( $post_id, '_apla_attribute_suggestions' );
        }
    }

    /**
     * Sanitize SKU ideas from textarea input.
     *
     * @param string $raw Raw textarea value.
     * @return array
     */
    private function sanitize_sku_ideas( $raw ) {
        if ( ! is_string( $raw ) || '' === $raw ) {
            return array();
        }

        $lines = preg_split( '/\r\n|\r|\n/', $raw );
        $lines = is_array( $lines ) ? $lines : array();
        $ideas = array();

        foreach ( $lines as $line ) {
            $line = strtoupper( sanitize_text_field( $line ) );
            $line = preg_replace( '/[^A-Z0-9-]/', '', $line );

            if ( empty( $line ) ) {
                continue;
            }

            $ideas[] = $line;
        }

        return array_values( array_unique( $ideas ) );
    }

    /**
     * Sanitize attribute suggestions from a JSON string.
     *
     * @param string $raw JSON string.
     * @return array
     */
    private function sanitize_attribute_suggestions( $raw ) {
        if ( ! is_string( $raw ) || '' === $raw ) {
            return array();
        }

        $decoded = json_decode( $raw, true );
        if ( ! is_array( $decoded ) ) {
            return array();
        }

        $attributes = array();

        foreach ( $decoded as $attribute ) {
            if ( empty( $attribute['name'] ) || empty( $attribute['options'] ) || ! is_array( $attribute['options'] ) ) {
                continue;
            }

            $name = sanitize_text_field( $attribute['name'] );
            if ( '' === $name ) {
                continue;
            }

            $options = array_values( array_filter( array_map( 'sanitize_text_field', $attribute['options'] ) ) );
            if ( empty( $options ) ) {
                continue;
            }

            $attributes[] = array(
                'name'    => $name,
                'options' => array_values( array_unique( $options ) ),
            );
        }

        return $attributes;
    }

    /**
     * Merge applied custom attribute suggestions into WooCommerce product attributes.
     *
     * @param int   $post_id Product ID.
     * @param array $attribute_suggestions Suggested attributes.
     * @return void
     */
    private function apply_custom_attributes_to_product( $post_id, $attribute_suggestions ) {
        $existing_attributes = get_post_meta( $post_id, '_product_attributes', true );
        $existing_attributes = is_array( $existing_attributes ) ? $existing_attributes : array();
        $position            = count( $existing_attributes );

        foreach ( $attribute_suggestions as $attribute ) {
            if ( empty( $attribute['name'] ) || empty( $attribute['options'] ) || ! is_array( $attribute['options'] ) ) {
                continue;
            }

            $key     = sanitize_title( $attribute['name'] );
            $options = array_values( array_unique( array_filter( array_map( 'sanitize_text_field', $attribute['options'] ) ) ) );

            if ( '' === $key || empty( $options ) ) {
                continue;
            }

            $existing_attributes[ $key ] = array(
                'name'         => sanitize_text_field( $attribute['name'] ),
                'value'        => implode( ' | ', $options ),
                'position'     => $position,
                'is_visible'   => 1,
                'is_variation' => 0,
                'is_taxonomy'  => 0,
            );

            $position++;
        }

        update_post_meta( $post_id, '_product_attributes', $existing_attributes );
    }
}
