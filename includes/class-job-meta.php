<?php

class Job_Meta {
    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_job_meta_boxes' ) );
        add_action( 'save_post_job', array( $this, 'save_job_meta' ) );
    }

    public function add_job_meta_boxes() {
        add_meta_box(
            'job_details',
            __( 'Job Details', 'job-portal' ),
            array( $this, 'render_job_details_meta_box' ),
            'job',
            'normal',
            'high'
        );
    }

    public function render_job_details_meta_box( $post ) {
        wp_nonce_field( 'job_meta_nonce', 'job_meta_nonce_field' );

        $salary_min = get_post_meta( $post->ID, '_job_salary_min', true );
        $salary_max = get_post_meta( $post->ID, '_job_salary_max', true );
        $location = get_post_meta( $post->ID, '_job_location', true );
        $job_type = get_post_meta( $post->ID, '_job_type', true );
        $work_location = get_post_meta( $post->ID, '_job_work_location', true );
        $job_requirement = get_post_meta( $post->ID, '_job_requirement', true );
        ?>
        <div class="job-meta-box">
            <div class="meta-row">
                <label for="job_salary_min"><?php _e( 'Salary Min:', 'job-portal' ); ?></label>
                <input type="number" id="job_salary_min" name="job_salary_min" value="<?php echo esc_attr( $salary_min ); ?>" placeholder="10000" />
            </div>

            <div class="meta-row">
                <label for="job_salary_max"><?php _e( 'Salary Max:', 'job-portal' ); ?></label>
                <input type="number" id="job_salary_max" name="job_salary_max" value="<?php echo esc_attr( $salary_max ); ?>" placeholder="50000" />
            </div>

            <div class="meta-row">
                <label for="job_location"><?php _e( 'Job Location:', 'job-portal' ); ?></label>
                <input type="text" id="job_location" name="job_location" value="<?php echo esc_attr( $location ); ?>" placeholder="New York, USA" />
            </div>

            <div class="meta-row">
                <label for="job_type"><?php _e( 'Job Type (Full-time/Part-time):', 'job-portal' ); ?></label>
                <select id="job_type" name="job_type">
                    <option value=""><?php _e( 'Select Job Type', 'job-portal' ); ?></option>
                    <option value="full-time" <?php selected( $job_type, 'full-time' ); ?>><?php _e( 'Full-time', 'job-portal' ); ?></option>
                    <option value="part-time" <?php selected( $job_type, 'part-time' ); ?>><?php _e( 'Part-time', 'job-portal' ); ?></option>
                    <option value="contract" <?php selected( $job_type, 'contract' ); ?>><?php _e( 'Contract', 'job-portal' ); ?></option>
                    <option value="temporary" <?php selected( $job_type, 'temporary' ); ?>><?php _e( 'Temporary', 'job-portal' ); ?></option>
                </select>
            </div>

            <div class="meta-row">
                <label for="job_work_location"><?php _e( 'Work Location (On-site/Remote):', 'job-portal' ); ?></label>
                <select id="job_work_location" name="job_work_location">
                    <option value=""><?php _e( 'Select Work Location', 'job-portal' ); ?></option>
                    <option value="on-site" <?php selected( $work_location, 'on-site' ); ?>><?php _e( 'On-site', 'job-portal' ); ?></option>
                    <option value="remote" <?php selected( $work_location, 'remote' ); ?>><?php _e( 'Remote', 'job-portal' ); ?></option>
                    <option value="hybrid" <?php selected( $work_location, 'hybrid' ); ?>><?php _e( 'Hybrid', 'job-portal' ); ?></option>
                </select>
            </div>

            <div class="meta-row">
                <label for="job_requirement"><?php _e( 'Job Requirements:', 'job-portal' ); ?></label>
                <textarea id="job_requirement" name="job_requirement" rows="5" placeholder="Enter job requirements..."><?php echo esc_textarea( $job_requirement ); ?></textarea>
            </div>
        </div>
        <?php
    }

    public function save_job_meta( $post_id ) {
        if ( ! isset( $_POST['job_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['job_meta_nonce_field'], 'job_meta_nonce' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( isset( $_POST['job_salary_min'] ) ) {
            update_post_meta( $post_id, '_job_salary_min', sanitize_text_field( $_POST['job_salary_min'] ) );
        }

        if ( isset( $_POST['job_salary_max'] ) ) {
            update_post_meta( $post_id, '_job_salary_max', sanitize_text_field( $_POST['job_salary_max'] ) );
        }

        if ( isset( $_POST['job_location'] ) ) {
            update_post_meta( $post_id, '_job_location', sanitize_text_field( $_POST['job_location'] ) );
        }

        if ( isset( $_POST['job_type'] ) ) {
            update_post_meta( $post_id, '_job_type', sanitize_text_field( $_POST['job_type'] ) );
        }

        if ( isset( $_POST['job_work_location'] ) ) {
            update_post_meta( $post_id, '_job_work_location', sanitize_text_field( $_POST['job_work_location'] ) );
        }

        if ( isset( $_POST['job_requirement'] ) ) {
            update_post_meta( $post_id, '_job_requirement', sanitize_textarea_field( $_POST['job_requirement'] ) );
        }
    }
}
?>