<?php get_header(); ?>

    <?php if (have_rows('projects_flexible_content')) : ?>
		<?php while (have_rows('projects_flexible_content')) : the_row(); ?>
			<?php if (get_row_layout() == 'project_hero') : ?>
				<?php include(locate_template('/partials/project-hero.php')); ?>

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
                <?php $background_color = get_sub_field('background_color'); ?>

                <div class="w-100 <?php if ( $padding_size == 'small' ) : ?>pt-40px<?php elseif ( $padding_size == 'medium' ) : ?>pt-40px pt-md-60px<?php elseif ( $padding_size == 'large' ) : ?>pt-50px pt-80px<?php endif; ?> <?php if ( $background_color == 'bg-black' ) : ?>bg-black<?php endif; ?>">

                </div>
            <?php elseif ( get_row_layout() == 'project_oembed' ) : ?>
                <?php include(locate_template('/partials/project-oembed.php')); ?>

            <?php elseif ( get_row_layout() == 'project_quote' ) : ?>
                <?php include(locate_template('/partials/project-quote.php')); ?>
                
            <?php elseif ( get_row_layout() == 'contact_promo' ) : ?>
                <?php include(locate_template('/partials/contact-promo.php')); ?>

            <?php elseif (get_row_layout() == 'testimonial') : ?>
                <?php include(locate_template('/partials/testimonials.php')); ?>

            <?php elseif (get_row_layout() == 'related_client_carousel') : ?>
                <?php include(locate_template('/partials/client-carousel.php')); ?>
            <?php endif; ?>
		<?php endwhile; ?>
	<?php else : ?>
		<?php // No layouts found 
        ?>
	<?php endif; ?>

    <?php // include(locate_template('/partials/project-video-on-scroll.php')); ?>
    <?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>
    <?php include(locate_template('/partials/project-social-share.php')); ?>

<?php get_footer(); ?>
