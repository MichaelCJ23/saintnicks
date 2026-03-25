<?php $logo_colour = get_sub_field('logo_colour');
$padding_top = get_sub_field('padding_top');
$padding_bottom = get_sub_field('padding_bottom');
$full_width = get_sub_field('full_width');
$no_padding = get_sub_field('no_padding');
$bg_colour = get_sub_field('bg_colour'); 
 ?>

<section class="project-multi-column <?php if ( $no_padding == 1 ) : ?> -no-padding<?php endif; ?> logo d-flex align-items-start <?php if ( $logo_colour == 1 ) : ?> logo-light<?php endif; ?> <?php echo $bg_colour; ?> <?php if ($bg_colour !== 'bg-lighterGray') : ?> py-40px py-md-60px<?php endif; ?>">
    <div class="gallery <?php if ( $full_width ) : ?>-full-width<?php endif; ?><?php if (get_sub_field('number_of_columns') == 'two_columns') : ?> -two-col<?php elseif (get_sub_field('number_of_columns') == 'three_columns') : ?> -three-col<?php elseif (  get_sub_field('number_of_columns') == 'four_columns' ) : ?> -four-col <?php elseif (  get_sub_field('number_of_columns') == 'gallery' ) : ?> -five-col<?php endif; ?> w-100">

        <?php $count = count(get_sub_field("media_item")); ?>

        <?php if ($count % 5 == 0) {
            // Do something
        } else {

        } ?>

        <?php if (have_rows('media_item')) : ?>

            <?php while (have_rows('media_item')) : the_row(); ?>

                <?php $image_or_video = get_sub_field('image_or_video'); ?>
                <?php $number_of_columns = get_sub_field('number_of_columns'); ?>
                <?php $image_item = get_sub_field('image_item'); ?>
                <?php $poster_image = get_sub_field('poster_image'); ?>
                <?php $video_item_mp4 = get_sub_field('video_item_mp4'); ?>
                <?php $video_item_webm = get_sub_field('video_item_webm'); ?>
                <?php $mockup_style = get_sub_field('mockup_style'); ?>
                <?php $iphone_wrapper = get_sub_field('iphone_wrapper'); ?>
                <?php $iphone_illustration = get_sub_field('iphone_illustration'); ?>
                <?php $hide_on_mobile = get_sub_field('hide_on_mobile'); ?>
                <?php $item_url = get_sub_field('item_url'); ?>

                <?php $autoplay = get_sub_field('autoplay'); ?>

                <?php
                $code = generateUniqueCode();
                ?>

                <?php if ( $item_url ) : ?>
                <a href="<?php echo esc_attr( $item_url ); ?>" target="_blank">
                <?php endif; ?>

                <?php if ( $mockup_style == 'iphone1' || $mockup_style == 'iphone2' ) : ?> <div class="iphone-wrapper" data-aos="fade-in" data-aos-offset="0" data-aos-delay="0" data-aos-anchor-placement="top-center"><?php endif; ?>
                <?php if ($mockup_style == 'iphone1'): ?>
                    <img class="lozad img-fluid h-100 w-100" width="572" height="1182" data-src="<?php echo get_template_directory_uri()?>/images/mobile-bg.png" alt="">
                <?php elseif ($mockup_style == 'iphone2'): ?>
                    <img class="lozad img-fluid h-100 w-100" width="572" height="1182" data-src="<?php echo get_template_directory_uri()?>/images/mobile-bg-realistic.png" alt="">
                <?php endif; ?>

                <?php if ($image_or_video == 'image') : ?>
                    <div class="item <?php if ($mockup_style == 'iphone1'): ?>-illustration<?php elseif ($mockup_style == 'iphone2') : ?>-realistic<?php endif; ?> ">
                        <img class="lozad w-100" width="<?php echo $image_item['width'] ?>" height="<?php echo $image_item['height'] ?>" data-src="<?php echo esc_url($image_item['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($image_item['sizes']['sd']); ?> 853w, <?php echo esc_url($image_item['sizes']['hd']); ?> 1280w, <?php echo esc_url($image_item['sizes']['fhd']); ?> 1920w" alt="">
                    </div>
                <?php elseif ($image_or_video == 'video') : ?>
                    <div class="item video-container <?php if ($mockup_style == 'iphone1'): ?>-illustration<?php elseif ($mockup_style == 'iphone2') : ?>-realistic<?php endif; ?> <?php if ( $hide_on_mobile == 1 ) : ?>d-none d-md-block<?php endif; ?>">
                        <video data-video-id="<?php echo $code?>" width="<?php echo $video_item_mp4['width'] ?>" height="<?php echo $video_item_mp4['height'] ?>" class="w-100 video video-desktop lozad <?php if ( $iphone_wrapper == 1 ) : ?>iphone<?php endif; ?>"  playsinline <?php if ( $autoplay == 0 ) : ?> muted <?php else: ?>autoplay loop muted <?php endif; ?> data-poster="<?php echo esc_url($poster_image['sizes']['hd']); ?>">
                            <source data-src="<?php echo esc_url($video_item_mp4['url']); ?>" type="video/mp4">
                            <source data-src="<?php echo esc_url($video_item_webm['url']); ?>" type="video/webm">
                        </video>
                        <?php include(locate_template('/template-parts/custom-controls.php')); ?>
                    </div>
                <?php endif; ?>
                <?php if ( $mockup_style == 'iphone1' || $mockup_style == 'iphone2' ) : ?></div><?php endif; ?>
                <?php if ( $item_url ) : ?>
                </a>
                <?php endif; ?>
                

                    <?php $count++; ?>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>