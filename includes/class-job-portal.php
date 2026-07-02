<?php

class Job_Portal {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        // Initialize classes on init hook with priority 20 (after post type registration)
        add_action( 'init', array( $this, 'initialize_classes' ), 20 );
        
        // Load admin and frontend assets
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
    }

    public function initialize_classes() {
        // Initialize all classes
        Job_Post_Type::get_instance();
        Job_Taxonomy::get_instance();
        Job_Meta::get_instance();
        Job_Admin::get_instance();
        Job_Frontend::get_instance();
    }

    public function enqueue_admin_assets() {
        wp_enqueue_style( 'job-portal-admin', JOB_PORTAL_PLUGIN_URL . 'assets/css/admin.css' );
        wp_enqueue_script( 'job-portal-admin', JOB_PORTAL_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery' ), JOB_PORTAL_VERSION, true );
    }

    public function enqueue_frontend_assets() {
        wp_enqueue_style( 'job-portal-frontend', JOB_PORTAL_PLUGIN_URL . 'assets/css/frontend.css' );
        wp_enqueue_script( 'job-portal-frontend', JOB_PORTAL_PLUGIN_URL . 'assets/js/frontend.js', array( 'jquery' ), JOB_PORTAL_VERSION, true );
    }

    public static function activate() {
        // Register post type
        Job_Post_Type::get_instance()->register_post_type();
        Job_Taxonomy::get_instance()->register_taxonomies();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }

    public static function deactivate() {
        // Flush rewrite rules on deactivation
        flush_rewrite_rules();
    }
}
?>