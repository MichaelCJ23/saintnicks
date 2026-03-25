<?php $image = get_sub_field('image'); ?>
<?php $title = get_sub_field('title'); ?>
<?php $logo = get_sub_field('logo'); ?>
<?php $sub_title = get_sub_field('sub_title'); ?>
<?php $body_copy = get_sub_field('body_copy'); ?>

<?php $image_or_video = get_sub_field('image_or_video'); ?>
<?php $mobile_padding = get_sub_field('mobile_padding'); ?>

<?php $video_mp4 = get_sub_field('video_mp4'); ?>
<?php $video_webm = get_sub_field('video_webm'); ?>
<?php $poster_image = get_sub_field('poster_image'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $quote = get_sub_field('quote'); ?>
<?php $quotee_name = get_sub_field('quotee'); ?>
<?php $quotee_company = get_sub_field('quotee_company'); ?>
<?php $quote_body_copy = get_sub_field('quote_body_copy'); ?>

<?php $autoplay = get_sub_field('autoplay'); ?>
<?php $retina_display = get_sub_field('retina_display'); ?>

<section class="project-media-with-text logo <?php if ($logo_colour == 1) : ?>logo-light<?php endif; ?><?php if (get_sub_field('media_alignment') == 'right') : ?> -reverse<?php endif; ?>" style="background-color:<?php echo get_sub_field('background_colour'); ?>;">
    <div class="media <?php if ($mobile_padding == 1) : ?>pt-40px px-40px pb-lg-40px<?php endif; ?>">
        <?php if ($image_or_video == 'image') : ?>
            <img alt="<?php echo $image['alt']; ?>" width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" class="lozad" data-srcset="<?php echo esc_url($image['sizes']['sm']); ?> 768w,<?php echo esc_url($image['sizes']['md']); ?> 992w,<?php echo esc_url($image['sizes']['lg']); ?> 1200w, <?php if ( $retina_display ) : ?><?php echo esc_url($image['sizes']['lg_retina']); ?> 1920w<?php endif; ?>">
        <?php elseif ($image_or_video == 'video') : ?>
            <video width="<?php echo $video_mp4['width'] ?>" height="<?php echo $video_mp4['height'] ?>" class="video video-desktop lozad<?php if (get_sub_field('mobile_video') == 0) : ?> d-flex<?php elseif (get_sub_field('mobile_video') == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline <?php if ($autoplay == 0) : ?>controls muted <?php else : ?>autoplay loop muted <?php endif; ?> data-poster="<?php echo esc_url($poster_image['url']); ?>">
                <source data-src="<?php echo esc_url($video_mp4['url']); ?>" type="video/mp4">
                <source data-src="<?php echo esc_url($video_webm['url']); ?>" type="video/webm">
            </video>
        <?php endif; ?>

    </div>
    <div class="text-block d-flex justify-content-center <?php if (get_sub_field('text_colour') == 'white') : ?>text-white<?php endif; ?>" <?php if (get_sub_field('media_alignment') == 'right') : ?> data-aos="fade-right" <?php endif; ?>data-aos="fade-left">
        <div class="page-gutter">
            <?php if ($title) : ?>
                <p class="heading -heading-small pb-20px "><?php echo $title; ?></p>
            <?php endif; ?>
            <?php if ($logo) : ?>
                <img class="lozad img-fluid pb-30px" src="<?php echo esc_url($logo['sizes']['hd']); ?>" alt="<?php echo esc_url($logo['alt']); ?>" width="250">
            <?php endif; ?>
            <?php if ($body_copy) : ?>
                <div class="w-100 pt-20px border-top border-width-half <?php if (get_sub_field('text_colour') == 'white') : ?>border-white <?php else: ?> border-black<?php endif; ?> wysiwyg">
                    <?php echo $body_copy; ?>
                </div>
            <?php endif; ?>
            <?php if ($quote == 1) : ?>
                <div class="text-center <?php if ($quote) : ?>pt-100px<?php endif; ?>">
                    <?php if ($quote_body_copy) : ?>
                    <div class="statement pb-30px">
                        <?php echo $quote_body_copy; ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($quotee_name) : ?>
                        <p class="fw-bold"><?php echo $quotee_name; ?></p>
                    <?php endif; ?>
                    <?php if ($quotee_company) : ?>
                        <p class="<?php if (!$quotee_name) : ?>fw-bold<?php endif; ?>"><?php echo $quotee_company; ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
         </div>
    </div>
</section>