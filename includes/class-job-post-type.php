<?php

class Job_Post_Type {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Register post type on init hook with priority 5 (before other init hooks)
        add_action( 'init', array( $this, 'register_post_type' ), 5 );
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Jobs', 'Post Type General Name', 'job-portal' ),
            'singular_name'         => _x( 'Job', 'Post Type Singular Name', 'job-portal' ),
            'menu_name'             => __( 'Job Portal', 'job-portal' ),
            'name_admin_bar'        => __( 'Job', 'job-portal' ),
            'archives'              => __( 'Job Archives', 'job-portal' ),
            'attributes'            => __( 'Job Attributes', 'job-portal' ),
            'parent_item_colon'     => __( 'Parent Job:', 'job-portal' ),
            'all_items'             => __( 'All Jobs', 'job-portal' ),
            'add_new_item'          => __( 'Add New Job', 'job-portal' ),
            'add_new'               => __( 'Add New', 'job-portal' ),
            'new_item'              => __( 'New Job', 'job-portal' ),
            'edit_item'             => __( 'Edit Job', 'job-portal' ),
            'update_item'           => __( 'Update Job', 'job-portal' ),
            'view_item'             => __( 'View Job', 'job-portal' ),
            'view_items'            => __( 'View Jobs', 'job-portal' ),
            'search_items'          => __( 'Search Job', 'job-portal' ),
        );

        $args = array(
            'labels'            => $labels,
            'description'       => __( 'Job listings for the Job Portal', 'job-portal' ),
            'public'            => true,
            'publicly_queryable' => true,
            'show_ui'           => true,
            'show_in_menu'      => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'jobs', 'with_front' => true ),
            'capability_type'   => 'post',
            'has_archive'       => true,
            'hierarchical'      => false,
            'menu_position'     => 5,
            'menu_icon'         => 'dashicons-briefcase',
            'supports'          => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'show_in_rest'      => true,
        );

        register_post_type( 'job', $args );
    }
}
?>