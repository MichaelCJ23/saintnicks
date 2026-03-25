<?php
/*
 Template Name: Flexible Content
*/
?>
<?php get_header(); ?>

<main>

<?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>

    <?php if (have_rows('flexible_content')) : ?>
        <?php while (have_rows('flexible_content')) : the_row(); ?>

            <?php if (get_row_layout() == 'fullpage_video') : ?>
                <?php include(locate_template('/partials/fullpage-video.php')); ?>
            <?php elseif (get_row_layout() == 'full_page_content_block') : ?>
                <?php include(locate_template('/partials/fullpage-standout.php')); ?>
            <?php elseif (get_row_layout() == 'exocoetidae') : ?>
                <?php include(locate_template('/partials/exocoetidae.php')); ?>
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
                <?php include(locate_template('/partials/client-carousel.php')); ?>
            <?php elseif (get_row_layout() == '3d_model') : ?>
                <?php include(locate_template('/partials/3d-model.php')); ?>
            <?php elseif ( get_row_layout() == 'services_preview' ) : ?>
                <?php include(locate_template('/partials/services-preview.php')); ?>
            <?php elseif ( get_row_layout() == 'services_display' ) : ?>
                <?php include(locate_template('/partials/services-display.php')); ?>
            <?php elseif ( get_row_layout() == 'contact_form' ) : ?>
                <section id="chat" class="promo--contact-form container-fluid p-0 bg-black text-white logo logo-light">
                    <div class="page-gutter d-flex justify-content-center py-80px py-120px">
                        
                        <div class="form -dark col-12 col-md-8 col-lg-8 col-xl-6 px-0">
                            <header class="w-100">
                                <h3 class="text -text-medium m-0 pb-15px text-white"><?php the_sub_field( 'title' ); ?></h3>
                                <!-- <p class="text m-0 pb-45px">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean blandit purus urna, nec vulputate elit viverra et. Morbi faucibus interdum lacus vitae egestas.</p> -->
                                <div class=" pb-30px text-white">
                                    <?php the_sub_field( 'description' ); ?>
                                </div>
                            </header>
                            <main class="w-100">
                                <?php echo do_shortcode(get_sub_field( 'form_shortcode' )); ?>
                                <?php include(locate_template('/template-parts/recaptcha-notice.php')); ?>
                            </main>
                           
                        </div>
                    </div>
                </section>
                
            <?php elseif ( get_row_layout() == 'b-corp' ) : ?>
                <section class="b-corp bg-black py-80px px-0 logo logo-light">
                    <div class="container-xl d-flex justify-content-center ">
                        <div class="d-flex flex-wrap">
                            
                            <?php $icon = get_sub_field( 'icon' ); ?>
                            <?php if ( $icon ) : ?>
                                <div class="col-12 col-lg-auto px-0 pb-30px pb-lg-0 d-flex justify-content-center justify-content-lg-start flex-wrap align-content-lg-center">
                                    <img data-aos="fade-in" width="100" src="<?php echo esc_url( $icon['url'] ); ?>" alt="<?php echo esc_attr( $icon['alt'] ); ?>">
                                </div>
                            <?php endif; ?>
                            <div class="col-12 col-lg-1 px-0" ></div>
                            <div data-aos="fade-in" class="col text-center text-lg-start">
                                <h3 class="heading -heading-small fw-300 lh-sm"><?php the_sub_field( 'title' ); ?></h3>
                                <div class="w-100 text-center text-lg-start">
                                    <?php the_sub_field( 'description' ); ?>
                                </div>

                                <?php $cta = get_sub_field( 'cta' ); ?>
                                <?php if ( $cta ) : ?>
                                <footer class="pt-40px">
                                    <a class="button-with-arrow " href="<?php echo esc_url( $cta['url'] ); ?>" target="<?php echo esc_attr( $cta['target'] ); ?>">
                                        <div class="arrow -dark-grey"></div>
                                        <p href="https://saintnicks.uk.com/careers/" target="" class="LandourText LandourText-light LandourText -LandourText-small fw-normal text-decoration-none"><?php echo esc_html( $cta['title'] ); ?></p>
                                    </a>
                                </footer>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </section>
            <?php elseif ( get_row_layout() == 'spacer' ) : ?>
                <?php $bg_color = get_sub_field('bg_color'); ?>

                <div class="w-100 pt-80px <?php if ($bg_color == 'bg-black') : ?>bg-black<?php endif; ?>"></div>
                    
            <?php elseif ( get_row_layout() == 'newsletter_promo' ) : ?>
                <?php include(locate_template('/partials/newsletter-sign-up.php')); ?>
            <?php elseif ( get_row_layout() == 'wysiwyg' ) : ?>
			    <?php $wysiwyg = get_sub_field( 'wysiwyg' ); ?>
                <article data-aos="fade-in" class="promo-wysiwyg logo">
                    <div class="container-med">
                        <?php echo $wysiwyg; ?>
                    </div>
                </article>
            <?php elseif ( get_row_layout() == 'fullpage_image' ) : ?>
                <?php include(locate_template('/partials/fullpage-image.php')); ?>
            <?php elseif ( get_row_layout() == 'testimonials_with_images' ) : ?>
                <?php include(locate_template('/partials/testimonials-with-image.php')); ?>
            <?php elseif ( get_row_layout() == 'newsletter_two_column' ) : ?>
                <?php include(locate_template('/partials/newsletter-two-column.php')); ?>
            <?php elseif ( get_row_layout() == 'testimonials_personal' ) : ?>
                <?php include(locate_template('/partials/testimonials-personal.php')); ?>
            <?php elseif ( get_row_layout() == 'testimonials' ) : ?>
                <?php include(locate_template('/partials/testimonials2.php')); ?>
            <?php elseif (get_row_layout() == 'faqs') : ?>
                <?php include(locate_template('/partials/faqs.php')); ?>
            <?php elseif (get_row_layout() == 'awards') : ?>
                <?php include(locate_template('/partials/awards.php')); ?> 
            <?php elseif ( get_row_layout() == 'awards_grid' ) : ?>
                <?php include(locate_template('/partials/awards-grid.php')); ?>
            <?php elseif ( get_row_layout() == 'content_stack' ) : ?>
                <?php include(locate_template('/partials/content-stack.php')); ?>
            <?php elseif ( get_row_layout() == 'marketers_growth_audit' ) : ?>
                <?php include(locate_template('/partials/marketers-growth-audit.php')); ?>
            <?php elseif (get_row_layout() == 'content_spotlight') : ?>
                <?php include(locate_template('/partials/content-spotlight.php')); ?>
            <?php elseif (get_row_layout() == 'enquiry_block') : ?>
                <?php include(locate_template('/partials/services/enquiry-block.php')); ?>
            <?php elseif (get_row_layout() == 'awards_list') : ?>
                <?php include(locate_template('/partials/awards-list.php')); ?>
            <?php elseif (get_row_layout() == 'work_slider') : ?>
                <?php include(locate_template('/partials/work-slider.php')); ?>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>

</main>

<?php get_footer(); ?>