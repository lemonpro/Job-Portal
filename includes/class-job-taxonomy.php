<?php

class Job_Taxonomy {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Register taxonomies on init hook with priority 10
        add_action( 'init', array( $this, 'register_taxonomies' ), 10 );
    }

    public function register_taxonomies() {
        // Job Category
        $this->register_job_category();
        
        // Employment Type
        $this->register_employment_type();
    }

    private function register_job_category() {
        $labels = array(
            'name'          => _x( 'Job Categories', 'taxonomy general name', 'job-portal' ),
            'singular_name' => _x( 'Job Category', 'taxonomy singular name', 'job-portal' ),
            'search_items'  => __( 'Search Job Categories', 'job-portal' ),
            'all_items'     => __( 'All Job Categories', 'job-portal' ),
            'parent_item'   => __( 'Parent Job Category', 'job-portal' ),
            'edit_item'     => __( 'Edit Job Category', 'job-portal' ),
            'update_item'   => __( 'Update Job Category', 'job-portal' ),
            'add_new_item'  => __( 'Add New Job Category', 'job-portal' ),
            'new_item_name' => __( 'New Job Category Name', 'job-portal' ),
        );

        $args = array(
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'job-category' ),
            'show_in_rest'      => true,
        );

        register_taxonomy( 'job_category', array( 'job' ), $args );
    }

    private function register_employment_type() {
        $labels = array(
            'name'          => _x( 'Employment Types', 'taxonomy general name', 'job-portal' ),
            'singular_name' => _x( 'Employment Type', 'taxonomy singular name', 'job-portal' ),
            'search_items'  => __( 'Search Employment Types', 'job-portal' ),
            'all_items'     => __( 'All Employment Types', 'job-portal' ),
            'edit_item'     => __( 'Edit Employment Type', 'job-portal' ),
            'update_item'   => __( 'Update Employment Type', 'job-portal' ),
            'add_new_item'  => __( 'Add New Employment Type', 'job-portal' ),
            'new_item_name' => __( 'New Employment Type Name', 'job-portal' ),
        );

        $args = array(
            'labels'            => $labels,
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'employment-type' ),
            'show_in_rest'      => true,
        );

        register_taxonomy( 'employment_type', array( 'job' ), $args );
    }
}
?>