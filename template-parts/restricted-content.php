<?php $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0; ?>

<?php $categories =  get_the_terms($post_id, 'service'); ?>

<?php

$args = array(
    'post_status' => array('publish'),
    'post_type'    => 'work',
    'orderby'      => 'id',
    'posts_per_page' => 2
);
$pages = new WP_Query($args);

$posts = $pages->posts;
?>

<div>
<?php if (have_rows('restricted_content', $post_id)) : ?>
    <?php while (have_rows('restricted_content', $post_id)) : the_row(); ?>
        <?php if (get_row_layout() == 'project_hero') : ?>
            <?php $client_name = get_sub_field('client_name'); ?>
            <?php $client_slogan = get_sub_field('client_slogan'); ?>
            <?php $project_focus = get_sub_field('project_focus'); ?>
            <?php $project_focus_area = get_sub_field('project_focus_area'); ?>

            <?php $desktop_image = get_sub_field('desktop_image'); ?>

            <?php $desktop_poster_image = get_sub_field('desktop_poster_image'); ?>
            <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4'); ?>
            <?php $desktop_video_webm = get_sub_field('desktop_video_webm'); ?>

            <?php $mobile_video = get_sub_field('mobile_video'); ?>
            <?php $mobile_poster_image = get_sub_field('mobile_poster_image'); ?>
            <?php $mobile_video_mp4 = get_sub_field('mobile_video_mp4'); ?>
            <?php $mobile_video_webm = get_sub_field('mobile_video_webm'); ?>

            <?php $logo_colour = get_sub_field('logo_colour'); ?>
            <?php $arrow_animation = get_sub_field('arrow_animation'); ?>
            <?php $top_arrow_colour = get_sub_field('top_arrow_colour'); ?>
            <?php $bottom_arrow_colour = get_sub_field('bottom_arrow_colour'); ?>
            <?php $size = get_sub_field('size')?>
            <?php $overlay = get_sub_field('overlay'); ?>

            <section class="project-hero lozad logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
                <div class="media-overlay -projects-gradient" style="opacity: <?php echo $overlay ?>"></div>
                
                <div class="video-wrapper">
                <?php if (get_sub_field('image_or_video') == 'image') : ?><div class="background lozad" data-background-image-set="<?php echo esc_url($desktop_image['sizes']['fhd']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w"></div><?php endif; ?>
                <div class="hero-text -project" data-aos="fade-in">
                    <h1 class="heading -heading-xxlarge"><?php echo $client_name; ?></h1>
                    <p class="heading -heading-xxlarge description"><?php echo $client_slogan; ?></p>
                </div>

                <?php //$categories =  get_the_terms($post_id, 'service'); ?>

                <!-- <div class="projectfocus">
                    <h1 class="heading -heading-small" data-aos="fade-in" data-aos-offset="0">What we did</h1>
                    <p class="heading -heading-small focusitems" data-aos="fade-in" data-aos-offset="0" data-aos-delay="100">
                        <?php //foreach ($categories as $category) : ?>
                            <a href="<?php //echo get_term_link($category->slug, 'service') ?>" class="text-uppercase" aria-label="View project service"><?php //echo $category->name; ?></a>
                        <?php //endforeach; ?>
                    </p>
                </div> -->
                

                <?php if (get_sub_field('image_or_video') == 'video') : ?>
                    <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad<?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                        <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
                        <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                    </video>
                    <?php if ($mobile_video == 1) : ?>
                        <video width="<?php echo $mobile_video_mp4['width'] ?>" height="<?php echo $mobile_video_mp4['height'] ?>" class="video video-mob lozad d-flex d-md-none" playsinline autoplay loop muted data-poster="<?php echo esc_url($mobile_poster_image['sizes']['hd']); ?>">
                            <source data-src="<?php echo esc_url($mobile_video_mp4['url']); ?>" type="video/mp4">
                            <source data-src="<?php echo esc_url($mobile_video_webm['url']); ?>" type="video/webm">
                        </video>
                    <?php endif; ?>
                <?php endif; ?>
                </div>

                <?php if ($arrow_animation == 1) : ?>
                    <div class="arrow-animation -work reveal">
                        <div class="top">
                            <div class="top-inner top-start -delay <?php if ( $size == 1 ) : ?>-large <?php else : ?>-small<?php endif; ?>">
                                <svg class="top-line" xmlns="http://www.w3.org/2000/svg" width="1" height="163.671" viewBox="0 0 1 163.671">
                                    <path id="Path_944" data-name="Path 944" d="M162.046,0H0" transform="translate(0.5 162.046) rotate(-90)" fill="none" stroke="<?php if ( $top_arrow_colour == 'white' ) : ?>#ffffff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                                </svg>
                                <svg class="top-arrow" xmlns="http://www.w3.org/2000/svg" width="51.284" height="26.163" viewBox="0 0 51.284 26.163">
                                    <g id="Group_654" data-name="Group 654" transform="translate(399.354 -1284.787)">
                                        <line id="Line_28" data-name="Line 28" x1="36" transform="translate(-373.879 1310.596) rotate(-45)" fill="none" stroke="<?php if ( $top_arrow_colour == 'white' ) : ?>#ffffff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                                        <path id="Path_945" data-name="Path 945" d="M36,0H0" transform="translate(-373.544 1310.596) rotate(-135)" fill="none" stroke="<?php if ( $top_arrow_colour == 'white' ) : ?>#ffffff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                                    </g>
                                </svg>
                            </div>
                        </div>
                        <div class="bottom">
                            <svg class="bottom-arrow bottom-start -delay <?php if ( $size == 1 ) : ?>-large <?php else : ?>-small<?php endif; ?>" xmlns="http://www.w3.org/2000/svg" width="51.284" height="162.496" viewBox="0 0 51.284 162.496">
                                <g id="Group_493" data-name="Group 493" transform="translate(0.354 82.142) rotate(-90)">
                                    <line id="Line_27" data-name="Line 27" x1="162.046" transform="translate(-79.904 25.263)" fill="none" stroke="<?php if ( $bottom_arrow_colour == 'white' ) : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                                    <line id="Line_28" data-name="Line 28" x1="36" transform="translate(-80 25.121) rotate(45)" fill="none" stroke="<?php if ( $bottom_arrow_colour == 'white' ) : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                                    <line id="Line_29" data-name="Line 29" x1="36" transform="translate(-80 25.456) rotate(-45)" fill="none" stroke="<?php if ( $bottom_arrow_colour == 'white' ) : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                                </g>
                            </svg>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

        <?php elseif (get_row_layout() == 'intro') : ?>

            <?php $title = get_sub_field('title'); ?> 

            <section class="container-med text-center mx-auto page-gutter pt-60px pt-md-80px">
                <div class="pb-60px pb-md-80px">
                    <h1 class="heading -heading-small fw-300 lh-sm"><?php echo get_the_title($post_id); ?></h1>
                    <div>
                        <h2><?php echo $title; ?></h2>
                        <?php the_sub_field( 'intro' ); ?>
                    </div>
                </div>  
                <div data-aos="fade-in" class="article-horizontal-line mt-0 d-flex justify-content-center">
                    <hr class="w-100 m-0">
                </div> 
            </section> 

        <?php elseif (get_row_layout() == 'related_client_carousel') : ?>
            <?php include(locate_template('/partials/client-carousel.php')); ?>

        <?php elseif (get_row_layout()=='services_display') : ?>
            <?php include(locate_template('/partials/services-display.php')); ?>

        <?php elseif (get_row_layout() == 'full_screen_carousel') : ?>
            <?php $logo_colour = get_sub_field('logo_colour'); ?>

            <section class="full-screen-carousel w-100 logo <?php if ($logo_colour == 1) : ?>logo-light<?php endif; ?>">
                <?php if ( have_rows( 'full_screen_carousel' ) ) : ?>
                <div class="slick-full-screen-carousel">
                    
                    <?php while ( have_rows( 'full_screen_carousel' ) ) : the_row(); ?>
                        <?php $image = get_sub_field( 'image' ); ?>
                        <?php if ( $image ) : ?>
                            <div class="w-100">
                                    <img class="img-fluid w-100" src="<?php echo esc_url( $image['sizes']['fhd'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" />
                            </div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
            </section>

        <?php elseif (get_row_layout() == 'project_media_with_text') : ?>
            <?php include(locate_template('/partials/project-media-with-text.php')); ?>

        <?php elseif (get_row_layout() == 'project_background_media_with_text') : ?>
            <?php include(locate_template('/partials/project-background-media-with-text.php')); ?>

        <?php elseif (get_row_layout() == 'project_full_width_image') : ?>
            <?php include(locate_template('/partials/project-full-width-image.php')); ?>

        <?php elseif (get_row_layout() == 'project_wysiwyg') : ?>
            <?php $title = get_sub_field('title') ?>
            <?php $module_width = get_sub_field('module_width'); ?>
            <?php $logo_colour = get_sub_field('logo_colour'); ?>
            <?php $full_width = get_sub_field('full_width'); ?>
            <?php $text_alignment = get_sub_field('text_alignment'); ?>
            <?php $wysiwyg = get_sub_field('wysiwyg'); ?>

            <section class="project-text-block p-0 logo">
                <div class="wrapper <?php if ($full_width) : ?>w-100<?php else : ?>container-med<?php endif; ?> <?php if($text_alignment) : ?>text-center<?php endif; ?>" data-aos="fade-in">
                    <?php if ($title) : ?>
                        <p class="heading -heading-small"><?php echo $title ?></p>
                    <?php endif; ?>
                    <?php echo $wysiwyg; ?>
                </div>
            </section>

        <?php elseif (get_row_layout() == 'project_full_width_video') : ?>
            <?php include(locate_template('/partials/project-full-width-video.php')); ?>

        <?php elseif (get_row_layout() == 'project_showcase') : ?>
            <?php include(locate_template('/partials/project-multi-column.php')); ?>

        <?php elseif (get_row_layout() == 'project_results') : ?>
            <?php include(locate_template('/partials/project-results.php')); ?>

        <?php elseif (get_row_layout() == 'gallery_lightbox') : ?>
            <?php include(locate_template('/partials/project-gallery.php')); ?>

        <?php elseif ( get_row_layout() == '3d_model' ) : ?>
            <?php include(locate_template('/partials/project-3d-model.php')); ?>

        <?php elseif ( get_row_layout() == 'video_on_scroll' ) : ?>
            <?php include(locate_template('/partials/project-video-on-scroll.php')); ?>

        <?php elseif ( get_row_layout() == 'statistics_counter' ) : ?>
            <?php include(locate_template('/partials/statistic-counter.php')); ?>
        <?php elseif ( get_row_layout() == 'spacer' ) : ?>
            <?php $padding_size = get_sub_field('padding_size') ?>
            <div class="w-100 <?php if ( $padding_size == 'small' ) : ?>pt-40px<?php elseif ( $padding_size == 'medium' ) : ?>pt-40px pt-md-60px<?php elseif ( $padding_size == 'large' ) : ?>pt-50px pt-80px<?php endif; ?>">

            </div>
        <?php elseif ( get_row_layout() == 'project_oembed' ) : ?>
            <?php include(locate_template('/partials/project-oembed.php')); ?>
        <?php elseif (get_row_layout() == 'contact_promo') : ?>
            <?php include(locate_template('/partials/contact-promo.php')); ?>
        <?php endif; ?>
    <?php endwhile; ?>
<?php else : ?>
    <?php // No layouts found 
    ?>
<?php endif; ?>

<?php include(locate_template('/partials/article-social-share.php')); ?>

<section class="project-more-projects logo logo-light">

    <?php if (have_rows('projects_flexible_content', $posts[0])) : ?>
        <?php while (have_rows('projects_flexible_content', $posts[0])) : the_row(); ?>
            <?php if (get_row_layout() == 'project_hero') : ?>
                <?php $desktop_image = get_sub_field('desktop_image', $posts[0]); ?>
                <?php // debug($desktop_image); ?>
                <?php $desktop_poster_image = get_sub_field('desktop_poster_image', $posts[0]); ?>
                <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4', $posts[0]); ?>
                <?php $desktop_video_webm = get_sub_field('desktop_video_webm', $posts[0]); ?>

                <a href="<?php echo get_permalink($posts[0]) ?>" class="prev lozad background text-decoration-none" <?php if (get_sub_field('image_or_video') == 'image') : ?>data-background-image-set="<?php echo esc_url($desktop_image['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w" <?php endif; ?>>

                    <div class="hero-text background -project">
                        <!-- <h1 class="heading -heading-small">Project</h1> -->
                        <h2 class="heading -heading-xlarge"><?php echo get_the_title($posts[0]); ?></h2>
                        <p class="heading -heading-xlarge description fw-300"><?php echo get_sub_field('client_slogan', $posts[0]) ?></h1>
                        <div class="arrow-link">
                            <p class="arrow -white -left -disabled" aria-label="See previous project"></p>
                        </div>
                    </div>
                    <?php if (get_sub_field('image_or_video') == 'video') : ?>
                        <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                            <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
                            <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                        </video>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>

    <?php if (have_rows('projects_flexible_content', $posts[1])) : ?>
        <?php while (have_rows('projects_flexible_content', $posts[1])) : the_row(); ?>
            <?php if (get_row_layout() == 'project_hero') : ?>
                <?php $desktop_image = get_sub_field('desktop_image', $posts[1]); ?>
                <?php $desktop_poster_image = get_sub_field('desktop_poster_image', $posts[1]); ?>
                <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4', $posts[1]); ?>
                <?php $desktop_video_webm = get_sub_field('desktop_video_webm', $posts[1]); ?>
                <a href="<?php echo get_permalink($posts[1]) ?>" class="next lozad background text-decoration-none" <?php if (get_sub_field('image_or_video') == 'image') : ?>data-background-image-set="<?php echo esc_url($desktop_image['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w" <?php endif; ?>>
                    <div class="hero-text -next -project background">
                        <!-- <h1 class="heading -heading-small">Project</h1> -->
                        <h2 class="heading -heading-xlarge"><?php echo get_the_title($posts[1]); ?></h2>
                        <p class="heading -heading-xlarge description fw-300"><?php echo get_sub_field('client_slogan', $posts[1]) ?></p>
                        <div class="arrow-link">
                            <p class="arrow -white -disabled" aria-label="See next project"></p>
                        </div>
                    </div>
                    <?php if (get_sub_field('image_or_video') == 'video') : ?>
                        <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                            <source data-src="<?php echo esc_url($desktop_video_m4v['url']); ?>" type="video/mp4">
                            <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                        </video>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>
</section>
</div>