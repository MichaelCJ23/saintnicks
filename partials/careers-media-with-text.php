<?php $image = get_sub_field('image'); ?>
<?php $title = get_sub_field('title') ?>
<?php $body_copy = get_sub_field('body_copy') ?>
<?php $sub_head = get_sub_field('sub_head') ?>

<?php $offset = get_sub_field('offset') ?>

<section class="careers-media-with-text logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?><?php if (get_sub_field('media_alignment') == 1) : ?> -reverse<?php endif; ?> <?php if (get_sub_field('vertical_text_alignment') == 'top') : ?>-start<?php endif; ?> <?php if (get_sub_field('vertical_text_alignment') == 'middle') : ?>-center<?php endif; ?> <?php if (get_sub_field('vertical_text_alignment') == 'bottom') : ?>-end<?php endif; ?>" style="margin-top: <?php echo $offset ?>px">
    <div class="media">
        <img alt="<?php echo esc_attr( $image['alt'] ); ?>" width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" class="lozad" data-src="<?php echo esc_url($image['url']); ?>" data-srcset="<?php echo esc_url($image['url']); ?> 853w, <?php echo esc_url($image['url']); ?> 1280w, <?php echo esc_url($image['url']); ?> 1920w" alt="">
        <!-- <video class="video video-desktop lozad d-flex" autoplay loop muted data-poster="<?php echo esc_url($poster_image['url']); ?>">
                <source data-src="<?php echo get_template_directory_uri() ?>/videos/careers/saintnicks_brandshow_reel.m4v" type="video/mp4">
                <source data-src="<?php echo get_template_directory_uri() ?>/videos/careers/saintnicks_brandshow_reel.m4v" type="video/webm">
            </video> -->

    </div>
    <div class="text-block <?php if (get_sub_field('text_colour') == 'white') : ?>text-white<?php endif; ?>" data-aos="fade-in">
        <p class="heading -heading-small"><?php echo $title ?></p>
        <div class="description">
            <?php echo $body_copy ?>
        </div>
        <p class="benefits"><?php echo $sub_head ?></p>
        <?php if (have_rows('arrow_link')) : ?>
            <?php while (have_rows('arrow_link')) : the_row(); ?>
                <?php $arrow_link_content = get_sub_field('arrow_link_content');
                if( $arrow_link_content ): 
                $arrow_link_content_url = $arrow_link_content['url'];
                $arrow_link_content_title = $arrow_link_content['title'];
                $arrow_link_content_target = $arrow_link_content['target'] ? $arrow_link_content['target'] : '_self';
                endif;
            ?>

                <div class="arrow-link">
                    <a class="arrow -dark-grey" target="<?php echo $arrow_link_content_target; ?>" href="<?php echo $arrow_link_content_url ?>">
                    </a>
                    <a target="<?php echo $arrow_link_content_target; ?>" href="<?php echo $arrow_link_content_url ?>" class="heading -heading-small fw-normal"><?php echo $arrow_link_content_title ?></a>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <?php // No rows found 
            ?>
        <?php endif; ?>
    </div>
</section>