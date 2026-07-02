<?php

class Job_Admin {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_filter( 'manage_job_posts_columns', array( $this, 'set_custom_columns' ) );
        add_action( 'manage_job_posts_custom_column', array( $this, 'render_custom_columns' ), 10, 2 );
    }

    public function set_custom_columns( $columns ) {
        $new_columns = array();
        $new_columns['cb'] = $columns['cb'];
        $new_columns['title'] = $columns['title'];
        $new_columns['job_location'] = __( 'Location', 'job-portal' );
        $new_columns['job_salary'] = __( 'Salary', 'job-portal' );
        $new_columns['job_type'] = __( 'Type', 'job-portal' );
        $new_columns['work_location'] = __( 'Work Location', 'job-portal' );
        $new_columns['date'] = $columns['date'];

        return $new_columns;
    }

    public function render_custom_columns( $column, $post_id ) {
        switch ( $column ) {
            case 'job_location':
                $location = get_post_meta( $post_id, '_job_location', true );
                echo esc_html( $location ? $location : '-' );
                break;

            case 'job_salary':
                $salary_min = get_post_meta( $post_id, '_job_salary_min', true );
                $salary_max = get_post_meta( $post_id, '_job_salary_max', true );
                $salary = '';
                if ( $salary_min || $salary_max ) {
                    $salary = '$' . $salary_min . ' - $' . $salary_max;
                }
                echo esc_html( $salary ? $salary : '-' );
                break;

            case 'job_type':
                $job_type = get_post_meta( $post_id, '_job_type', true );
                echo esc_html( $job_type ? ucfirst( $job_type ) : '-' );
                break;

            case 'work_location':
                $work_location = get_post_meta( $post_id, '_job_work_location', true );
                echo esc_html( $work_location ? ucfirst( $work_location ) : '-' );
                break;
        }
    }
}
?>