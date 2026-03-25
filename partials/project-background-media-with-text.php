<?php $desktop_image = get_sub_field('desktop_image'); ?>
<?php $title = get_sub_field('title'); ?>
<?php $body_copy = get_sub_field('body_copy'); ?>

<?php $desktop_poster_image = get_sub_field('desktop_poster_image'); ?>
<?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4'); ?>
<?php $desktop_video_webm = get_sub_field('desktop_video_webm'); ?>

<?php $mobile_video = get_sub_field('mobile_video'); ?>
<?php $mobile_poster_image = get_sub_field('mobile_poster_image'); ?>
<?php $mobile_video_mp4 = get_sub_field('mobile_video_mp4'); ?>
<?php $mobile_video_webm = get_sub_field('mobile_video_webm'); ?>

<?php $arrow_animation = get_sub_field('arrow_animation'); ?>
<?php $top_arrow_colour = get_sub_field('top_arrow_colour'); ?>
<?php $bottom_arrow_colour = get_sub_field('bottom_arrow_colour'); ?>
<?php $size = get_sub_field('size')?>

<?php $overlay = get_sub_field('overlay'); ?>

<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $text_alignment = get_sub_field('text_alignment'); ?>

<?php $text_colour = get_sub_field('text_colour'); ?>

<?php $half_width = get_sub_field('half_width'); ?>

<?php
$focal_point = get_sub_field('focal_point');
$focalPointArrary = preg_split("/\,/", $focal_point);
$hotspotX = $focalPointArrary[0];
$hotspotY = $focalPointArrary[1];
?>

<section class="project-background-media-with-text <?php if ( $text_colour == 'text-white' ) : ?>text-white <?php else : ?>text-black <?php endif ?><?php if ( $text_alignment == 'left' ) : ?> align-items-start<?php elseif ( $text_alignment == 'middle' ) : ?> align-items-center <?php else : ?> align-items-end<?php endif; ?> lozad logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>" <?php if (get_sub_field('image_or_video') == 'image') : ?> data-background-image-set="<?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1x, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 2x" style="background-position: <?php echo $hotspotX; ?> <?php echo $hotspotY; ?>!important;" <?php endif; ?>>
    <?php if ($overlay) : ?>
        <div class="media-overlay" style="opacity: <?php echo $overlay ?>"></div>
    <?php endif; ?>

    <div class="text-block <?php if ( $half_width == 1 ) : ?>-half-width<?php endif; ?>" data-aos="fade-right">
        <p class="heading -heading-small"><?php echo $title; ?></p>
        <p><?php echo $body_copy; ?></p>
    </div>

    <?php if (get_sub_field('image_or_video') == 'video') : ?>
        <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad <?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['sd']); ?>">
            <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
            <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
        </video>
        <?php if ($mobile_video == 1) : ?>
            <video width="<?php echo $mobile_video_mp4['width'] ?>" height="<?php echo $mobile_video_mp4['height'] ?>" height="" class="video video-mob lozad d-flex d-md-none" playsinline autoplay loop muted data-poster="<?php echo esc_url($mobile_poster_image['sizes']['sd']); ?>">
                <source data-src="<?php echo esc_url($mobile_video_mp4['url']); ?>" type="video/mp4">
                <source data-src="<?php echo esc_url($mobile_video_webm['url']); ?>" type="video/webm">
            </video>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (get_sub_field('arrow_animation') == 1) : ?>
        <div class="arrow-animation -work reveal">
            <div class="top">
                <div class="top-inner <?php if ($size == 1) : ?>-large <?php else : ?>-small<?php endif; ?>">
                    <svg class="top-line" xmlns="http://www.w3.org/2000/svg" width="1" height="163.671" viewBox="0 0 1 163.671">
                        <path id="Path_944" data-name="Path 944" d="M162.046,0H0" transform="translate(0.5 162.046) rotate(-90)" fill="none" stroke="<?php if ($top_arrow_colour == 'white') : ?>#ffffff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                    </svg>
                    <svg class="top-arrow" xmlns="http://www.w3.org/2000/svg" width="51.284" height="26.163" viewBox="0 0 51.284 26.163">
                        <g id="Group_654" data-name="Group 654" transform="translate(399.354 -1284.787)">
                            <line id="Line_28" data-name="Line 28" x1="36" transform="translate(-373.879 1310.596) rotate(-45)" fill="none" stroke="<?php if ($top_arrow_colour == 'white') : ?>#ffffff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                            <path id="Path_945" data-name="Path 945" d="M36,0H0" transform="translate(-373.544 1310.596) rotate(-135)" fill="none" stroke="<?php if ($top_arrow_colour == 'white') : ?>#ffffff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                        </g>
                    </svg>
                </div>
            </div>
            <div class="bottom">
                <svg class="bottom-arrow <?php if ($size == 1) : ?>-large <?php else : ?>-small<?php endif; ?>" xmlns="http://www.w3.org/2000/svg" width="51.284" height="162.496" viewBox="0 0 51.284 162.496">
                    <g id="Group_493" data-name="Group 493" transform="translate(0.354 82.142) rotate(-90)">
                        <line id="Line_27" data-name="Line 27" x1="162.046" transform="translate(-79.904 25.263)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                        <line id="Line_28" data-name="Line 28" x1="36" transform="translate(-80 25.121) rotate(45)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                        <line id="Line_29" data-name="Line 29" x1="36" transform="translate(-80 25.456) rotate(-45)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                    </g>
                </svg>
            </div>
        </div>
    <?php endif; ?>
</section>