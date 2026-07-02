<?php

class Job_Frontend {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_shortcode( 'job_portal', array( $this, 'render_job_portal' ) );
        add_shortcode( 'job_list', array( $this, 'render_job_list' ) );
    }

    public function render_job_portal() {
        ob_start();
        ?>
        <div class="job-portal-wrapper">
            <div class="job-portal-header">
                <h1><?php _e( 'Job Opportunities', 'job-portal' ); ?></h1>
            </div>
            
            <div class="job-portal-filters">
                <form id="job-filter-form" method="GET">
                    <div class="filter-group">
                        <input type="text" name="job_search" placeholder="<?php _e( 'Search jobs...', 'job-portal' ); ?>" value="<?php echo isset( $_GET['job_search'] ) ? esc_attr( $_GET['job_search'] ) : ''; ?>" />
                    </div>

                    <div class="filter-group">
                        <select name="job_location" id="job_location_filter">
                            <option value=""><?php _e( 'All Locations', 'job-portal' ); ?></option>
                            <?php $this->render_location_options(); ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <select name="job_type" id="job_type_filter">
                            <option value=""><?php _e( 'All Job Types', 'job-portal' ); ?></option>
                            <option value="full-time" <?php selected( isset( $_GET['job_type'] ) ? $_GET['job_type'] : '', 'full-time' ); ?>><?php _e( 'Full-time', 'job-portal' ); ?></option>
                            <option value="part-time" <?php selected( isset( $_GET['job_type'] ) ? $_GET['job_type'] : '', 'part-time' ); ?>><?php _e( 'Part-time', 'job-portal' ); ?></option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <select name="work_location" id="work_location_filter">
                            <option value=""><?php _e( 'Work Location', 'job-portal' ); ?></option>
                            <option value="remote" <?php selected( isset( $_GET['work_location'] ) ? $_GET['work_location'] : '', 'remote' ); ?>><?php _e( 'Remote', 'job-portal' ); ?></option>
                            <option value="on-site" <?php selected( isset( $_GET['work_location'] ) ? $_GET['work_location'] : '', 'on-site' ); ?>><?php _e( 'On-site', 'job-portal' ); ?></option>
                            <option value="hybrid" <?php selected( isset( $_GET['work_location'] ) ? $_GET['work_location'] : '', 'hybrid' ); ?>><?php _e( 'Hybrid', 'job-portal' ); ?></option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary"><?php _e( 'Filter', 'job-portal' ); ?></button>
                </form>
            </div>

            <div class="job-portal-list">
                <?php $this->display_jobs(); ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function render_job_list() {
        ob_start();
        $this->display_jobs();
        return ob_get_clean();
    }

    private function display_jobs() {
        $args = array(
            'post_type'      => 'job',
            'posts_per_page' => 10,
            'paged'          => get_query_var( 'paged' ) ?: 1,
        );

        if ( isset( $_GET['job_search'] ) && ! empty( $_GET['job_search'] ) ) {
            $args['s'] = sanitize_text_field( $_GET['job_search'] );
        }

        if ( isset( $_GET['job_location'] ) && ! empty( $_GET['job_location'] ) ) {
            $args['meta_query'][] = array(
                'key'     => '_job_location',
                'value'   => sanitize_text_field( $_GET['job_location'] ),
                'compare' => '=',
            );
        }

        if ( isset( $_GET['job_type'] ) && ! empty( $_GET['job_type'] ) ) {
            $args['meta_query'][] = array(
                'key'     => '_job_type',
                'value'   => sanitize_text_field( $_GET['job_type'] ),
                'compare' => '=',
            );
        }

        if ( isset( $_GET['work_location'] ) && ! empty( $_GET['work_location'] ) ) {
            $args['meta_query'][] = array(
                'key'     => '_job_work_location',
                'value'   => sanitize_text_field( $_GET['work_location'] ),
                'compare' => '=',
            );
        }

        $jobs = new WP_Query( $args );

        if ( $jobs->have_posts() ) {
            while ( $jobs->have_posts() ) {
                $jobs->the_post();
                $this->render_job_card();
            }
            wp_reset_postdata();

            // Pagination
            $this->render_pagination( $jobs );
        } else {
            echo '<div class="no-jobs-found">' . __( 'No jobs found.', 'job-portal' ) . '</div>';
        }
    }

    private function render_job_card() {
        $salary_min = get_post_meta( get_the_ID(), '_job_salary_min', true );
        $salary_max = get_post_meta( get_the_ID(), '_job_salary_max', true );
        $location = get_post_meta( get_the_ID(), '_job_location', true );
        $job_type = get_post_meta( get_the_ID(), '_job_type', true );
        $work_location = get_post_meta( get_the_ID(), '_job_work_location', true );
        ?>
        <div class="job-card">
            <div class="job-card-header">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <span class="job-badge"><?php echo esc_html( ucfirst( $job_type ) ); ?></span>
            </div>

            <div class="job-card-body">
                <p class="job-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>

                <div class="job-meta">
                    <?php if ( $location ) : ?>
                        <span class="job-location">
                            <i class="icon-location"></i> <?php echo esc_html( $location ); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ( $work_location ) : ?>
                        <span class="job-work-location">
                            <i class="icon-work"></i> <?php echo esc_html( ucfirst( $work_location ) ); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ( $salary_min && $salary_max ) : ?>
                        <span class="job-salary">
                            <i class="icon-salary"></i> $<?php echo esc_html( $salary_min ); ?> - $<?php echo esc_html( $salary_max ); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="job-card-footer">
                <a href="<?php the_permalink(); ?>" class="btn btn-secondary"><?php _e( 'View Details', 'job-portal' ); ?></a>
                <small><?php echo esc_html( human_time_diff( get_the_time( 'U' ), current_time( 'U' ) ) . ' ' . __( 'ago', 'job-portal' ) ); ?></small>
            </div>
        </div>
        <?php
    }

    private function render_location_options() {
        $args = array(
            'post_type' => 'job',
            'posts_per_page' => -1,
        );

        $jobs = get_posts( $args );
        $locations = array();

        foreach ( $jobs as $job ) {
            $location = get_post_meta( $job->ID, '_job_location', true );
            if ( $location && ! in_array( $location, $locations ) ) {
                $locations[] = $location;
            }
        }

        foreach ( $locations as $location ) {
            echo '<option value="' . esc_attr( $location ) . '">' . esc_html( $location ) . '</option>';
        }
    }

    private function render_pagination( $query ) {
        $big = 999999999;
        $pages = paginate_links( array(
            'base'    => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'format'  => '?paged=%#%',
            'current' => max( 1, get_query_var( 'paged' ) ),
            'total'   => $query->max_num_pages,
            'type'    => 'array',
        ) );

        if ( is_array( $pages ) ) {
            echo '<div class="job-pagination">' . implode( ' ', $pages ) . '</div>';
        }
    }
}
?>