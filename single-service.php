<?php get_header(); ?>
  
  <?php if (have_rows('services_flexible_content')) : ?>
        <?php while (have_rows('services_flexible_content')) : the_row(); ?>

            <?php if (get_row_layout() == 'fullpage_video') : ?>
                <?php include(locate_template('/partials/fullpage-video.php')); ?>
            <?php elseif (get_row_layout() == 'full_page_content_block') : ?>
                <?php include(locate_template('/partials/fullpage-standout.php')); ?>
            <?php elseif (get_row_layout() == 'hover_description') : ?>
                <?php include(locate_template('/partials/hover-descriptions.php')); ?>
            <?php elseif (get_row_layout() == 'client_showcase') : ?>
                <?php include(locate_template('/partials/client-showcase.php')); ?>
            <?php elseif (get_row_layout() == 'team_carousel') : ?>
                <?php include(locate_template('/partials/carousel-team.php')); ?>
            <?php elseif (get_row_layout() == 'testimonial') : ?>
                <?php include(locate_template('/partials/testimonials.php')); ?>
            <?php elseif (get_row_layout() == 'location_map') : ?>
                <?php include(locate_template('/partials/location-map.php')); ?>
            <?php elseif (get_row_layout() == 'text_block') : ?>
                <?php include(locate_template('/partials/WYSIWYG.php')); ?>
            <?php elseif (get_row_layout() == 'project_promo') : ?>
                <?php include(locate_template('/partials/project-promo.php')); ?>
            <?php elseif (get_row_layout() == 'project_see_all_block') : ?>
                <?php include(locate_template('/partials/project-see-all-block.php')); ?>
            <?php elseif (get_row_layout() == 'all_insights') : ?>
                <?php include(locate_template('/partials/all-insights.php')); ?>
            <?php elseif (get_row_layout() == 'careers_hero') : ?>
                <?php include(locate_template('/partials/careers-hero.php')); ?>
            <?php elseif (get_row_layout() == 'careers_full_width_media') : ?>
                <?php include(locate_template('/partials/careers-full-width-video.php')); ?>
            <?php elseif (get_row_layout() == 'careers_media_with_text') : ?>
                <?php include(locate_template('/partials/careers-media-with-text.php')); ?>
            <?php elseif (get_row_layout() == 'careers_staggered_block') : ?>
                <?php include(locate_template('/partials/careers-staggered-block.php')); ?>
            <?php elseif (get_row_layout() == 'rating') : ?>
                <?php include(locate_template('/partials/careers-rating.php')); ?>
            <?php elseif (get_row_layout() == 'pdf_download_form') : ?>
                <?php include(locate_template('/partials/PDF-download-form.php')); ?>
            <?php elseif ( get_row_layout() == 'client_carousel' ) : ?>

                <section class="w-100">
                    <header class="text-center">
                        <p class="heading -heading-small">OUR CLIENTS</p>
                    </header>
                    <?php if ( have_rows( 'logos' ) ) : ?>
                        <div class="slick-clients ">
                            
                            <?php while ( have_rows( 'logos' ) ) : the_row(); ?>
                                <?php $logo = get_sub_field( 'logo' ); ?>
                                <?php if ( $logo ) : ?>
                                    <div class="d-flex w-100 py-40px">
                                        <div class="px-40px" style="border-right: 1px solid #b7b7b7;">
                                            <img width="269" height="134" src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" />
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php elseif ( get_row_layout() == 'services_preview' ) : ?>
                <?php include(locate_template('/partials/services-preview.php')); ?>
            <?php elseif ( get_row_layout() == 'services_description' ) : ?>
                <?php include(locate_template('/partials/services-description.php')); ?>
            <?php elseif ( get_row_layout() == 'services_description_v2' ) : ?>
                <?php include(locate_template('/partials/services-description_v2.php')); ?>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>

<?php get_footer(); ?>