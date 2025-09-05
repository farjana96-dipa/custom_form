<?php
/*
Plugin Name: dp_form
Plugin URI: https:://dp_form.com/

Description: A simple form builder like Elementor Form.
Version: 1.0
Author: Farjana Dipa
Author URI: https://farjana-dipa.com
License: GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: dp_form

Requires at least: 5.0
Requires PHP: 7.0
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// Load files
include_once plugin_dir_path(__FILE__) . 'includes/admin-page.php';
include_once plugin_dir_path(__FILE__) . 'includes/form-handler.php';


//create table on plugin activation

register_activation_hook(__FILE__, 'cf_create_table');
function cf_create_table() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'cf_messages';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(200) NOT NULL,
        email varchar(200) NOT NULL,
        message text NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // Debug log
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
        error_log("❌ CF Table not created: " . $wpdb->last_error);
    } else {
        error_log("✅ CF Table created successfully: $table_name");
    }
}