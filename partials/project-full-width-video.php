<?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4'); ?>
<?php $desktop_video_webm = get_sub_field('desktop_video_webm'); ?>
<?php $desktop_poster_image = get_sub_field('desktop_poster_image'); ?>
<?php $inset = get_sub_field('inset'); ?>

<?php $mobile_video = get_sub_field('mobile_video'); ?>
<?php $mobile_poster_image = get_sub_field('mobile_poster_image'); ?>
<?php $mobile_video_mp4 = get_sub_field('mobile_video_mp4'); ?>
<?php $mobile_video_webm = get_sub_field('mobile_video_webm'); ?>

<?php $bottom_padding = get_sub_field('bottom_padding'); ?>
<?php $top_padding = get_sub_field('top_padding'); ?>
<?php $horizontal_padding = get_sub_field('horizontal_padding') ?>
<?php $no_padding = get_sub_field('no_padding') ?>


<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $autoplay = get_sub_field('autoplay'); ?>

<?php $video_on_scroll = get_sub_field('video_on_scroll'); ?>

<?php
$code = generateUniqueCode();
?>

<section class="project-full-width-video <?php if ( $video_on_scroll == 1 ) : ?>scrollyVideo<?php endif; ?> <?php if ( $bottom_padding == 1 ) : ?>pb-40px pb-md-60px<?php endif; ?> <?php if ($top_padding == 1) : ?> pt-40px pt-md-60px<?php endif; ?> logo <?php if ( $logo_colour == 1 ) : ?> logo-light<?php endif; ?>">
    <div class="video-container <?php if ($inset == 1) : ?>-inset<?php else : ?>-full-width<?php endif; ?>">
        <?php if ( $video_on_scroll == 0 ) : ?>
        <video data-video-id="<?php echo $code?>" data-aos="fade-in" class="video video-desktop d-flex lozad <?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?> " playsinline <?php if ( $autoplay == 0 ) : ?>controls muted <?php else: ?>autoplay loop muted <?php endif; ?> data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>" preload="metadata">
            <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
            <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
        </video>

        <?php if ($mobile_video == 1) : ?>
            <video width="<?php echo $mobile_video_mp4['width'] ?>" height="<?php echo $mobile_video_mp4['height'] ?>" data-aos="fade-in" class="video video-mob lozad d-flex d-md-none <?php if ($bottom_padding == 1) : ?> pb-40px<?php endif; ?><?php if ($top_padding == 1) : ?> pt-40px<?php endif; ?>" playsinline <?php if ( $autoplay == 0 ) : ?>controls muted <?php else: ?>autoplay loop muted <?php endif; ?> data-poster="<?php echo esc_url($mobile_poster_image['sizes']['hd']); ?>">
                <source data-src="<?php echo esc_url($mobile_video_mp4['url']); ?>" type="video/mp4">
                <source data-src="<?php echo esc_url($mobile_video_webm['url']); ?>" type="video/webm">
            </video>
        <?php endif; ?>
        <?php endif; ?>

        <?php if ( $video_on_scroll == 1 ) : ?>
        <div id="scrolly-video-container-<?php echo $code?>">
            <div id="video-<?php echo $code?>" class="scrolly-video d-flex align-items-center vh-100" data-scrolly-video="<?php echo esc_url($desktop_video_mp4['url']); ?>" data-scrolly-video-id="<?php echo $code?>"></div>
        </div>
        <?php endif; ?>
        <?php include(locate_template('/template-parts/custom-controls.php')); ?>
    </div>
</section>

<style>
    #video-container{
  max-width: 100%;
}

.scrolly-video canvas, .scrolly-video video{
  width: auto!important;
  min-width: auto!important;
  height: auto!important;
  max-width: 100%;
}
</style>