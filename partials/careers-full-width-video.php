<?php $desktop_image = get_sub_field('desktop_image'); ?>
<?php $title = get_sub_field('title'); ?>
<?php $body_copy = get_sub_field('body_copy'); ?>

<?php $desktop_poster_image = get_sub_field('desktop_poster_image'); ?>
<?php $desktop_video_m4v = get_sub_field('desktop_video_mp4'); ?>
<?php $desktop_video_webm = get_sub_field('desktop_video_webm'); ?>

<?php $mobile_video = get_sub_field('mobile_video'); ?>
<?php $mobile_poster_image = get_sub_field('mobile_poster_image'); ?>
<?php $mobile_video_mp4 = get_sub_field('mobile_video_mp4'); ?>
<?php $mobile_video_webm = get_sub_field('mobile_video_webm'); ?>

<?php $arrow_animation = get_sub_field('arrow_animation'); ?>
<?php $top_arrow_colour = get_sub_field('top_arrow_colour'); ?>
<?php $bottom_arrow_colour = get_sub_field('bottom_arrow_colour'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="careers-full-width-video logo <?php if ($logo_colour == 1) : ?>logo-light<?php endif; ?>">
    <?php if (get_sub_field('image_or_video') == 'image') : ?><img alt="<?php echo esc_attr( $desktop_image['alt'] ); ?>" width="<?php echo $desktop_image['width'] ?>" height="<?php echo $desktop_image['height'] ?>" src="<?php echo esc_url($desktop_image['sizes']['hd']); ?>"><?php endif; ?>

    <?php if (get_sub_field('image_or_video') == 'video') : ?>
        <div class="pt-80px pt-sm-40px">
        <div class="video-wrapper">
            <video width="<?php echo $desktop_video_m4v['width'] ?>" height="<?php echo $desktop_video_m4v['height'] ?>" class="video video-desktop lozad<?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                <source data-src="<?php echo esc_url($desktop_video_m4v['url']); ?>" type="video/mp4">
                <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
            </video>
            <?php if ($mobile_video == 1) : ?>
                <video width="<?php echo $mobile_video_mp4['width'] ?>" height="<?php echo $mobile_video_mp4['height'] ?>" class="video video-mob lozad d-flex d-md-none" playsinline autoplay loop muted data-poster="<?php echo esc_url($mobile_poster_image['sizes']['hd']); ?>">
                    <source data-src="<?php echo esc_url($mobile_video_m4v['url']); ?>" type="video/mp4">
                    <source data-src="<?php echo esc_url($mobile_video_webm['url']); ?>" type="video/webm">
                </video>
            <?php endif; ?>
            <?php if ($title) : ?>
        <div class="textblock">
            <h1 class="heading -heading-xlarge -careers-heading">
                <?php echo $title ?>
            </h1>
        </div>
    <?php endif; ?>
        </div>
        </div>
    <?php endif; ?>
</section>