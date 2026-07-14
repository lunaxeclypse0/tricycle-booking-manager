<?php
/**
 * Plugin Name: Tricycle Booking Manager
 * Description: Custom plugin for managing tricycle ride bookings, drivers, and riders.
 * Version: 1.0.0
 * Author: Lance De Castro
 * Text Domain: tricycle-booking-manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'TBM_VERSION', '1.0.0' );
define( 'TBM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TBM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once TBM_PLUGIN_DIR . 'includes/class-tbm-db.php';
require_once TBM_PLUGIN_DIR . 'admin/admin-page.php';

function tbm_activate() {
    tbm_create_bookings_table();
}
register_activation_hook( __FILE__, 'tbm_activate' );

function tbm_deactivate() {
    error_log( 'Tricycle Booking Manager DEACTIVATED at: ' . microtime( true ) );
}
register_deactivation_hook( __FILE__, 'tbm_deactivate' );