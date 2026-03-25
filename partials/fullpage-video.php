<?php $toggle_audio = get_sub_field('toggle_audio') ?>
<?php $desktop_poster = get_sub_field('desktop_poster'); ?>
<?php $desktop_m4v = get_sub_field('desktop_m4v'); ?>
<?php $desktop_webm = get_sub_field('desktop_webm'); ?>
<?php $mobile_poster = get_sub_field('mobile_poster'); ?>
<?php $mobile_m4v = get_sub_field('mobile_m4v'); ?>
<?php $mobile_webm = get_sub_field('mobile_webm'); ?>
<?php $subtitle = get_sub_field('subtitle'); ?>
<?php $title = get_sub_field('title'); ?>
<?php $title_mobile = get_sub_field('title_mobile'); ?>
<?php $description = get_sub_field('description'); ?>

<?php $arrow_animation = get_sub_field('arrow_animation'); ?>
<?php $top_arrow_colour = get_sub_field('top_arrow_colour'); ?>
<?php $bottom_arrow_colour = get_sub_field('bottom_arrow_colour'); ?>
<?php $size = get_sub_field('size') ?>

<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $contact_email = get_sub_field('contact_email'); ?>
<?php $contact_number = get_sub_field('contact_number'); ?>

<section class="w-100 fullpage-video logo <?php if ($logo_colour == 1) : ?>logo-light<?php endif; ?>">
    <div class="w-100 video-wrapper">
        <video width="<?php echo $desktop_m4v['width'] ?>" height="<?php echo $desktop_m4v['height'] ?>" preload="metadata" class="video video-desktop header-video<?php if (get_sub_field('mobile_video') == 0) : ?> d-flex<?php elseif (get_sub_field('mobile_video') == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted poster="<?php echo esc_url($desktop_poster['sizes']['sd']); ?>">
            <source src="<?php echo esc_url($desktop_m4v['url']); ?>" type="video/mp4">
            <source src="<?php echo esc_url($desktop_webm['url']); ?>" type="video/webm">
        </video>

        <?php if (get_sub_field('mobile_video') == 1) : ?>
            <video width="<?php echo $mobile_m4v['width'] ?>" height="<?php echo $mobile_m4v['height'] ?>" preload="metadata" class="video video-mob header-video-mob" playsinline autoplay loop muted poster="<?php echo esc_url($mobile_poster['url']); ?>">
                <source src="<?php echo esc_url($mobile_m4v['url']); ?>" type="video/mp4">
                <source src="<?php echo esc_url($mobile_webm['url']); ?>" type="video/webm">
            </video>
        <?php endif; ?>

        <div class="page-gutter py-50px hero-text align-self-end <?php if(is_page_template('page-services-flexible-content.php')) : ?>-services<?php else : ?>w-100<?php endif; ?>" data-aos="fade-zoom-in">
            <?php if ($subtitle) : ?>
                <p class="text -text-medium text-orange pb-15px"><?php echo $subtitle; ?></p>
            <?php endif; ?>

            <?php if ($title_mobile) : ?>
                <h1 class="textFit px-0 heading -heading-xxlarge fw-600 text-white text-uppercase d-block d-md-none <?php if (!$subtitle && !$contact_email && !$contact_number) : ?>pb-0<?php endif; ?>"><?php echo $title_mobile; ?></h1>
                <h1 class="textFit px-0 heading -heading-xxlarge fw-600 text-white text-uppercase d-none d-md-block <?php if (!$subtitle && !$contact_email && !$contact_number) : ?>pb-0<?php endif; ?>"><?php echo $title; ?></h1>
            <?php elseif ($title) : ?>
                <h1 class="textFit px-0 heading -heading-xxlarge fw-600 text-white text-uppercase <?php if (!$subtitle && !$contact_email && !$contact_number) : ?>pb-0<?php endif; ?>"><?php echo $title; ?></h1>
            <?php endif; ?>
            
            <?php if ($description) : ?>
                <div class="wysiwyg pb-0 col-12 col-lg-8"><?php echo $description; ?></div>
            <?php endif; ?>
            <?php if ($contact_email) : ?>
                <a id="contact--email" title="Contact - Email" href="<?php echo $contact_email['url']; ?>" class="-link-large text-white" aria-label="saintnicks email contact"><?php echo $contact_email['title']; ?></a>
            <?php endif; ?>
            <?php if ($contact_number) : ?>
                <a id="contact--tel" title="Contact - Tel" href="<?php echo $contact_number['url']; ?>" class="-link-large text-white" aria-label="saintnicks phone number contact"><?php echo $contact_number['title']; ?></a>
            <?php endif; ?>
        </div>

        <?php if ($toggle_audio == 1) : ?>
            <?php include(locate_template('/partials/toggle-audio.php')); ?>
        <?php endif; ?>
    </div>

    <?php if (get_sub_field('arrow_animation') == 1) : ?>
        <div class="arrow-animation reveal">
            <div class="top">
                <div class="top-inner top-start <?php if ($size == 1) : ?>-large <?php else : ?>-small<?php endif; ?>">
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
                <svg class="bottom-arrow bottom-start <?php if ($size == 1) : ?>-large <?php else : ?>-small<?php endif; ?>" xmlns="http://www.w3.org/2000/svg" width="51.284" height="162.496" viewBox="0 0 51.284 162.496">
                    <g id="Group_493" data-name="Group 493" transform="translate(0.354 82.142) rotate(-90)">
                        <line id="Line_27" data-name="Line 27" x1="162.046" transform="translate(-79.904 25.263)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#ff3503<?php endif; ?>" stroke-width="1" />
                        <line id="Line_28" data-name="Line 28" x1="36" transform="translate(-80 25.121) rotate(45)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#ff3503<?php endif; ?>" stroke-width="1" />
                        <line id="Line_29" data-name="Line 29" x1="36" transform="translate(-80 25.456) rotate(-45)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#ff3503<?php endif; ?>" stroke-width="1" />
                    </g>
                </svg>
            </div>
        </div>
    <?php endif; ?>
</section>