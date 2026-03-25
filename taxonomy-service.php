<?php get_header(); ?>

<?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>

<?php
// Define taxonomy prefix eg category
// Use term for all taxonomies
$taxonomy_prefix = 'service';

// Define term ID
// Replace NULL with ID of term to be queried eg '123'
$term_id = get_queried_object()->term_id;

// Example: Get the term ID in a term archive template
// $term_id = get_queried_object_id();

// Define prefixed term ID
$term_id_prefixed = $taxonomy_prefix . '_' . $term_id;
$subtitle = get_field('subtitle', $term_id_prefixed);
?>
<?php
// Get the current term
$term = get_queried_object();

// Check if it's a parent service (no parent ID) or a sub-service (has a parent ID)
$is_parent = ($term->parent == 0);

?>

<?php if ($is_parent) { ?>
    <?php include(locate_template('/partials/service-preview-hero.php')); ?>  
<?php } ?>

<?php if ($is_parent) { ?>
    <?php if (have_rows('services_flexible_content', $term)) : ?>
        <?php while (have_rows('services_flexible_content', $term)) : the_row(); ?>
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
            <?php elseif (get_row_layout() == 'client_carousel') : ?>
    
                <section class="w-100">
                    <header class="text-center">
                        <p class="heading -heading-small">OUR CLIENTS</p>
                    </header>
                    <?php if (have_rows('logos')) : ?>
                        <div class="slick-clients ">
    
                            <?php while (have_rows('logos')) : the_row(); ?>
                                <?php $logo = get_sub_field('logo'); ?>
                                <?php if ($logo) : ?>
                                    <div class="d-flex w-100 py-40px">
                                        <div class="px-40px" style="border-right: 1px solid #b7b7b7;">
                                            <img width="269" height="134" src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" />
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php elseif (get_row_layout() == 'services_preview') : ?>
                <?php include(locate_template('/partials/services-preview.php')); ?>
            <?php elseif (get_row_layout() == 'services_description') : ?>
                <?php include(locate_template('/partials/services-description.php')); ?>
            <?php elseif (get_row_layout() == 'services_description_v2') : ?>
                <?php include(locate_template('/partials/services-description_v2.php')); ?>
            <?php elseif (get_row_layout() == 'insights') : ?>
                <?php $term = get_queried_object();  ?>
                <?php $logo_colour = get_sub_field('logo_colour'); ?>
    
                <main class="services-insights w-100 d-flex justify-content-center <?php if ($logo_colour == 'white') : ?>logo-light<?php endif; ?>">
    
                    <div class="col-10">
    
                        <header data-aos="fade-in" class="text-center pt-120px pb-40px py-sm-60px pt-xl-100px pb-xl-30px d-flex justify-content-center">
                            <div class="content col-12 col-md-10 col-xl-8">
                                <p class="text-uppercase m-0 heading -heading-small pb-30px d-block">News and views from the team</p>
                                <h1 class="m-0 p-0">Insights</h1>
                            </div>
                        </header>
    
                        <?php
                        $args = array(
                            'post_type' => 'insights',
                            'post_status' => 'publish',
                            'tax_query' => array(
                                array(
                                    'taxonomy' => 'service',
                                    'field' => 'slug',
                                    'terms' => $term->slug,
                                ),
                            ),
                            'posts_per_page' => -1,
                        );
                        $arr_posts = new WP_Query($args);
    
                        //debug($arr_posts); 
    
                        if ($arr_posts) : ?>
                        
                            <header class="w-100 d-flex align-items-end flex-column px-10px pb-20px">
                                <div class="w-100 slick-arrows d-flex justify-content-between">

                                </div>
                            </header>
    
                            <main class="w-100 d-flex justify-content-center <?php if ($logo_colour == 'white') : ?>logo-light<?php endif; ?>">
                                <main id="articles" class="w-100 d-flex justify-content-center flex-wrap pb-60px pb-md-80px slick-services-insights">
                                    <?php while ($arr_posts->have_posts()) : ?>
                                        <?php $arr_posts->the_post(); ?>
                                        <?php include(locate_template('/template-parts/insights-card.php')); ?>
                                    <?php endwhile; ?>
                                </main>
                            </main>
    
                        <?php endif; ?>
                    </div>
                </main>
            <?php elseif (get_row_layout() == 'work') : ?>
                <?php $logo_colour = get_sub_field('logo_colour'); ?>
    
                <?php include(locate_template('/partials/project-social-share.php')); ?>
    
                <section class="project-more-projects logo logo-light">
    
                    <?php
                        $pageInfo = get_queried_object();
                        $taxonomy = $pageInfo->taxonomy;
                        $pageTitle = $pageInfo->name;
                    ?>
    
                    <?php $all_work = get_sub_field( 'all_work' ); ?>
                    <?php if ($all_work) : ?>
                        <?php if (have_rows('see_all_projects_block', 'option')) : ?>
                            <?php while (have_rows('see_all_projects_block', 'option')) : the_row(); ?>
                                <?php
                                    $post_bg_image = get_sub_field('post_bg_image');
                                    $focal_point = get_sub_field('focal_point');
                                    $focalPointArrary = preg_split("/\,/", $focal_point);
                                    $hotspotX = $focalPointArrary[0];
                                    $hotspotY = $focalPointArrary[1];
                                    $post_link = get_sub_field('post_link', 'option');
                                ?>
                                <a href="<?php echo esc_url( $all_work['url'] ); ?>" target="<?php echo esc_attr( $all_work['target'] ); ?>" class="prev lozad background text-decoration-none" data-background-image-set="<?php echo esc_url($post_bg_image['url']); ?>" style="background-position: <?php echo $hotspotX; ?> <?php echo $hotspotY; ?>!important;">
                                    <span class="media-overlay -projects-gradient"></span>
                                    <div class="hero-text -project background" style="z-index: 1;">
                                        <?php $post_heading = get_sub_field('post_heading'); ?>
                                        <?php $post_description = get_sub_field('post_description'); ?>
                                        <?php if ($post_heading) : ?>
                                            <h2 class="heading -heading-xlarge">
                                                <?php //echo $post_heading; ?>
                                                <?php echo esc_html( $all_work['title'] ); ?>
                                            </h2>
                                        <?php endif; ?>
                                        <?php if ($post_description) : ?>
                                            <p class="heading -heading-xlarge description fw-300"><?php echo $post_description; ?></p>
                                        <?php endif; ?>
                                        <div class="arrow-link">
                                            <p class="arrow -white -right -disabled" aria-label="See all WORK"></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php $work = get_sub_field( 'work' ); ?>
                    <?php if ($work) : ?>
                        <?php if (have_rows('projects_flexible_content', $work->ID)) : ?>
                            <?php while (have_rows('projects_flexible_content', $work->ID)) : the_row(); ?>
                                <?php if (get_row_layout() == 'project_hero') : ?>
                                    <?php
                                    $desktop_image = get_sub_field('desktop_image', $work->ID);
                                    $desktop_poster_image = get_sub_field('desktop_poster_image', $work->ID);
                                    $desktop_video_mp4 = get_sub_field('desktop_video_mp4', $work->ID);
                                    $desktop_video_webm = get_sub_field('desktop_video_webm', $work->ID);
                                    ?>
                                    <a href="<?php echo get_permalink($work->ID); ?>" class="prev lozad background text-decoration-none" <?php if (get_sub_field('image_or_video') == 'image') : ?>data-background-image-set="<?php echo esc_url($desktop_image['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w" <?php endif; ?>>
                                        <span class="media-overlay -projects-gradient"></span>
                                        <div class="hero-text -prev -project background" style="z-index: 1;">
                                            <h2 class="heading -heading-xlarge"><?php echo $work->post_title; ?></h2>
                                            <p class="heading -heading-xlarge description fw-300"><?php echo get_sub_field('client_slogan', $work->ID); ?></p>
                                            <div class="arrow-link">
                                                <p class="arrow -white -disabled" aria-label="See next project"></p>
                                            </div>
                                        </div>
                                        <?php if (get_sub_field('image_or_video') == 'video') : ?>
                                            <video width="<?php echo $desktop_video_mp4['width']; ?>" height="<?php echo $desktop_video_mp4['height']; ?>" class="video video-desktop lozad" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                                                <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
                                                <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                                            </video>
                                        <?php endif; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    <?php endif; ?>
    
                </section>
                <?php elseif (get_row_layout() == 'faqs') : ?>
                    <?php include(locate_template('/partials/faqs.php')); ?>    
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>
<?php } else { ?>
    <?php if (have_rows('flexible_content', $term)) : ?>
        <?php while (have_rows('flexible_content', $term)) : the_row(); ?>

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
                        <p class="heading -heading-small"><?php the_sub_field( 'title' ); ?></p>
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
            <?php elseif (get_row_layout() == '3d_model') : ?>
                <?php include(locate_template('/partials/3d-model.php')); ?>
            <?php elseif ( get_row_layout() == 'services_preview' ) : ?>
                <?php include(locate_template('/partials/services-preview.php')); ?>
            <?php elseif ( get_row_layout() == 'services_display' ) : ?>
                <?php include(locate_template('/partials/services-display.php')); ?>
            <?php elseif ( get_row_layout() == 'contact_form' ) : ?>
                <section id="chat" class="promo--contact-form container-fluid p-0 bg-black text-white">
                    <div class="page-gutter d-flex justify-content-center pt-120px pt-md-150px">
                        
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
                            </div>
                        </div>
                    </div>
                </section>
            <?php elseif ( get_row_layout() == 'spacer' ) : ?>
                <div class="w-100 pt-80px">

                </div>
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
	    <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>
<?php } ?>
<?php get_footer(); ?>