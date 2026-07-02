<?php
/**
 * Single Job Template
 * Place this file in your theme or child theme directory as: single-job.php
 */

get_header();
?>

<div class="job-single-wrapper">
    <div class="job-single-content">
        <?php
        while ( have_posts() ) {
            the_post();
            $salary_min = get_post_meta( get_the_ID(), '_job_salary_min', true );
            $salary_max = get_post_meta( get_the_ID(), '_job_salary_max', true );
            $location = get_post_meta( get_the_ID(), '_job_location', true );
            $job_type = get_post_meta( get_the_ID(), '_job_type', true );
            $work_location = get_post_meta( get_the_ID(), '_job_work_location', true );
            $job_requirement = get_post_meta( get_the_ID(), '_job_requirement', true );
            ?>

            <div class="job-single-header">
                <h1><?php the_title(); ?></h1>
                <div class="job-single-meta">
                    <?php if ( $location ) : ?>
                        <span class="job-location"><i>📍</i> <?php echo esc_html( $location ); ?></span>
                    <?php endif; ?>
                    <?php if ( $job_type ) : ?>
                        <span class="job-type"><i>💼</i> <?php echo esc_html( ucfirst( $job_type ) ); ?></span>
                    <?php endif; ?>
                    <?php if ( $work_location ) : ?>
                        <span class="work-location"><i>🏢</i> <?php echo esc_html( ucfirst( $work_location ) ); ?></span>
                    <?php endif; ?>
                    <?php if ( $salary_min && $salary_max ) : ?>
                        <span class="salary"><i>💰</i> $<?php echo esc_html( $salary_min ); ?> - $<?php echo esc_html( $salary_max ); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="job-single-body">
                <div class="job-description">
                    <h2><?php _e( 'Job Description', 'job-portal' ); ?></h2>
                    <?php the_content(); ?>
                </div>

                <?php if ( $job_requirement ) : ?>
                    <div class="job-requirements">
                        <h2><?php _e( 'Requirements', 'job-portal' ); ?></h2>
                        <div class="requirements-content">
                            <?php echo wp_kses_post( wpautop( $job_requirement ) ); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="job-categories">
                    <h3><?php _e( 'Category', 'job-portal' ); ?></h3>
                    <?php the_terms( get_the_ID(), 'job_category', '', ', ' ); ?>
                </div>
            </div>

            <div class="job-single-footer">
                <button class="btn btn-apply"><?php _e( 'Apply Now', 'job-portal' ); ?></button>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'job' ) ); ?>" class="btn btn-back">
                    <?php _e( 'Back to Jobs', 'job-portal' ); ?>
                </a>
            </div>

            <?php
        }
        wp_reset_postdata();
        ?>
    </div>
</div>

<style>
.job-single-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 40px 20px;
}

.job-single-header {
    margin-bottom: 30px;
}

.job-single-header h1 {
    font-size: 36px;
    margin: 0 0 15px 0;
    color: #333;
}

.job-single-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    font-size: 14px;
    color: #666;
}

.job-single-body {
    background-color: #f9f9f9;
    padding: 30px;
    border-radius: 8px;
    margin-bottom: 30px;
    line-height: 1.8;
}

.job-single-body h2,
.job-single-body h3 {
    color: #333;
    margin-top: 0;
}

.job-requirements {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #ddd;
}

.job-categories {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #ddd;
}

.job-single-footer {
    display: flex;
    gap: 15px;
}

.btn {
    padding: 15px 30px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-apply {
    background-color: #0073aa;
    color: white;
    flex: 1;
}

.btn-apply:hover {
    background-color: #005a87;
}

.btn-back {
    background-color: #f0f0f0;
    color: #333;
    padding: 15px 30px;
}

.btn-back:hover {
    background-color: #e0e0e0;
}

@media (max-width: 768px) {
    .job-single-wrapper {
        padding: 20px;
    }

    .job-single-header h1 {
        font-size: 24px;
    }

    .job-single-meta {
        flex-direction: column;
        gap: 10px;
    }

    .job-single-footer {
        flex-direction: column;
    }
}
</style>

<?php get_footer(); ?>