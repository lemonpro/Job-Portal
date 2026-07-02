<?php
/**
 * Plugin Name: Job Portal
 * Plugin URI: https://example.com/job-portal
 * Description: A comprehensive WordPress plugin to manage and display job postings with advanced features
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: job-portal
 * Domain Path: /languages
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'JOB_PORTAL_VERSION', '1.0.0' );
define( 'JOB_PORTAL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'JOB_PORTAL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Load plugin files
require_once JOB_PORTAL_PLUGIN_DIR . 'includes/class-job-portal.php';
require_once JOB_PORTAL_PLUGIN_DIR . 'includes/class-job-post-type.php';
require_once JOB_PORTAL_PLUGIN_DIR . 'includes/class-job-taxonomy.php';
require_once JOB_PORTAL_PLUGIN_DIR . 'includes/class-job-meta.php';
require_once JOB_PORTAL_PLUGIN_DIR . 'includes/class-job-admin.php';
require_once JOB_PORTAL_PLUGIN_DIR . 'includes/class-job-frontend.php';

// Initialize the plugin
function job_portal_init() {
    Job_Portal::get_instance();
}
add_action( 'plugins_loaded', 'job_portal_init' );

// Activation hook
register_activation_hook( __FILE__, array( 'Job_Portal', 'activate' ) );
?>