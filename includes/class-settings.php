<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class APLA_Settings {

    const OPTION_KEY = 'apla_settings';

    /**
     * Register hooks.
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ), 20 );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    /**
     * Add submenu page under WooCommerce.
     *
     * @return void
     */
    public function add_menu() {
        add_submenu_page(
            'woocommerce',
            __( 'A.I. Listing Assistant', 'ai-listing-assistant' ),
            __( 'A.I. Listing Assistant', 'ai-listing-assistant' ),
            'manage_woocommerce',
            'apla-settings',
            array( $this, 'render_page' )
        );
    }

    /**
     * Register settings.
     *
     * @return void
     */
    public function register_settings() {
        register_setting(
            'apla_settings_group',
            self::OPTION_KEY,
            array( $this, 'sanitize_settings' )
        );

        add_settings_section(
            'apla_general_section',
            __( 'General Settings', 'ai-listing-assistant' ),
            '__return_false',
            'apla-settings'
        );

        $fields = array(
            'api_key' => __( 'OpenAI API Key', 'ai-listing-assistant' ),
            'model' => __( 'Model', 'ai-listing-assistant' ),
            'default_tone' => __( 'Default Tone', 'ai-listing-assistant' ),
            'max_images' => __( 'Max Images Per Request', 'ai-listing-assistant' ),
            'enable_logging' => __( 'Enable Error Logging', 'ai-listing-assistant' ),
        );

        foreach ( $fields as $field_key => $label ) {
            add_settings_field(
                'apla_' . $field_key,
                $label,
                array( $this, 'render_field' ),
                'apla-settings',
                'apla_general_section',
                array(
                    'key' => $field_key,
                )
            );
        }
    }

    /**
     * Sanitize settings.
     *
     * @param array $input Raw input.
     * @return array
     */
    public function sanitize_settings( $input ) {
        $output = array();

        $output['api_key']        = isset( $input['api_key'] ) ? sanitize_text_field( $input['api_key'] ) : '';
        $output['model']          = isset( $input['model'] ) ? sanitize_text_field( $input['model'] ) : 'gpt-4.1-mini';
        $output['default_tone']   = isset( $input['default_tone'] ) ? sanitize_text_field( $input['default_tone'] ) : 'professional';
        $output['max_images']     = isset( $input['max_images'] ) ? max( 1, min( 5, absint( $input['max_images'] ) ) ) : 3;
        $output['enable_logging'] = ! empty( $input['enable_logging'] ) ? 1 : 0;

        return $output;
    }

    /**
     * Get saved settings merged with defaults.
     *
     * @return array
     */
    public static function get_settings() {
        $saved = get_option( self::OPTION_KEY, array() );

        return wp_parse_args(
            is_array( $saved ) ? $saved : array(),
            array(
                'api_key'        => '',
                'model'          => 'gpt-4.1-mini',
                'default_tone'   => 'professional',
                'max_images'     => 3,
                'enable_logging' => 0,
            )
        );
    }

    /**
     * Render individual setting fields.
     *
     * @param array $args Field args.
     * @return void
     */
    public function render_field( $args ) {
        $settings = self::get_settings();
        $key      = $args['key'];
        $value    = isset( $settings[ $key ] ) ? $settings[ $key ] : '';

        switch ( $key ) {
            case 'api_key':
                printf(
                    '<input type="password" class="regular-text" name="%1$s[%2$s]" value="%3$s" autocomplete="off" />',
                    esc_attr( self::OPTION_KEY ),
                    esc_attr( $key ),
                    esc_attr( $value )
                );
                echo '<p class="description">' . esc_html__( 'Stored server-side only. Never exposed in frontend JavaScript.', 'ai-listing-assistant' ) . '</p>';
                break;

            case 'model':
                $models = array(
                    'gpt-4.1-mini' => 'gpt-4.1-mini',
                    'gpt-4.1'      => 'gpt-4.1',
                );
                echo '<select name="' . esc_attr( self::OPTION_KEY ) . '[' . esc_attr( $key ) . ']">';
                foreach ( $models as $model_value => $model_label ) {
                    echo '<option value="' . esc_attr( $model_value ) . '" ' . selected( $value, $model_value, false ) . '>' . esc_html( $model_label ) . '</option>';
                }
                echo '</select>';
                break;

            case 'default_tone':
                $tones = array(
                    'professional' => __( 'Professional', 'ai-listing-assistant' ),
                    'casual'       => __( 'Casual', 'ai-listing-assistant' ),
                    'luxury'       => __( 'Luxury', 'ai-listing-assistant' ),
                    'vintage'      => __( 'Vintage', 'ai-listing-assistant' ),
                );
                echo '<select name="' . esc_attr( self::OPTION_KEY ) . '[' . esc_attr( $key ) . ']">';
                foreach ( $tones as $tone_value => $tone_label ) {
                    echo '<option value="' . esc_attr( $tone_value ) . '" ' . selected( $value, $tone_value, false ) . '>' . esc_html( $tone_label ) . '</option>';
                }
                echo '</select>';
                break;

            case 'max_images':
                printf(
                    '<input type="number" min="1" max="5" class="small-text" name="%1$s[%2$s]" value="%3$s" />',
                    esc_attr( self::OPTION_KEY ),
                    esc_attr( $key ),
                    esc_attr( $value )
                );
                break;

            case 'enable_logging':
                printf(
                    '<label><input type="checkbox" name="%1$s[%2$s]" value="1" %3$s /> %4$s</label>',
                    esc_attr( self::OPTION_KEY ),
                    esc_attr( $key ),
                    checked( ! empty( $value ), true, false ),
                    esc_html__( 'Enabled', 'ai-listing-assistant' )
                );
                break;
        }
    }

    /**
     * Render settings page.
     *
     * @return void
     */
    public function render_page() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            return;
        }

        include APLA_PATH . 'templates/admin/settings-page.php';
    }
}
