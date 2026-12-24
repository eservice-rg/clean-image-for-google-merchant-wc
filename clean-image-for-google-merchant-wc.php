<?php
/**
 * Plugin Name: Clean Image for Google Merchant
 * Description: Separate WooCommerce catalog images for Google Merchant Center feeds without changing storefront images.
 * Version: 2.0.2
 * Author: Davide Puzzo
 * Author URI: https://www.e-service-online.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: clean-image-for-google-merchant-wc
 * Requires PHP: 7.4
 * Requires at least: 6.2
 * Requires Plugins: woocommerce
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** WordPress < 6.5 does not enforce the Requires Plugins header. */
register_activation_hook( __FILE__, static function () {
    if ( class_exists( 'WooCommerce' ) ) {
        return;
    }
    $message = wcmai_t(
        'Clean Image requires WooCommerce to be installed and active. Activate WooCommerce first.',
        'Clean Image richiede WooCommerce installato e attivo. Attiva prima WooCommerce.'
    );
    wp_die( esc_html( $message ), esc_html( wcmai_t( 'WooCommerce required', 'WooCommerce necessario' ) ), array( 'back_link' => true ) );
} );
if ( defined( 'WCMAI_FILE' ) ) {
    add_action('admin_notices', static function(){ echo '<div class="notice notice-warning"><p>Clean Image: activate only one edition / attiva una sola edizione.</p></div>'; });
    return;
}
define( 'WCMAI_VERSION', '2.0.2' );
define( 'WCMAI_FILE', __FILE__ );
if ( !function_exists( 'wmcaim_fs' ) ) {
    // Create a helper function for easy SDK access.
    function wmcaim_fs() {
        global $wmcaim_fs;
        if ( !isset( $wmcaim_fs ) ) {
            // Include Freemius SDK.
            require_once dirname( __FILE__ ) . '/vendor/freemius/start.php';
            $wmcaim_fs = fs_dynamic_init( array(
                'id'             => '22267',
                'slug'           => 'wc-multi-channel-ai-image-manager',
                'type'           => 'plugin',
                'public_key'     => 'pk_daac808a9da0da9742e90a4a9495b',
                'is_premium'     => false,
                'premium_suffix' => 'Pro',
                'has_addons'     => false,
                'has_paid_plans' => true,
                'menu'           => array(
                    'slug' => 'wcmai-dashboard',
                    'first-path' => 'admin.php?page=wcmai-dashboard',
                    'support' => false,
                ),
                'is_live'        => true,
            ) );
        }
        return $wmcaim_fs;
    }

    // Init Freemius.
    wmcaim_fs();
	// Signal that SDK was initiated.
	do_action( 'wmcaim_fs_loaded' );

}


require_once __DIR__ . '/includes/class-wcmai-images.php';
require_once __DIR__ . '/includes/class-wcmai-admin.php';
add_action( 'plugins_loaded', static function () {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', static function () {
            if ( ! current_user_can( 'activate_plugins' ) ) {
                return;
            }
            echo '<div class="notice notice-error"><p>' . esc_html( wcmai_t( 'Clean Image is inactive until WooCommerce is enabled. Your saved images have been preserved.', 'Clean Image è inattivo finché WooCommerce non viene attivato. Le immagini salvate sono state conservate.' ) ) . '</p></div>';
        } );
        return;
    }
    new WCMAI_Admin();
}, 20 );
