<?php $subtitle = get_sub_field('subtitle'); ?>
<?php $title = get_sub_field('title'); ?>
<?php $sign_up_form = get_sub_field('sign_up_form'); ?>

<?php $arrow_animation = get_sub_field('arrow_animation'); ?>
<?php $top_arrow_colour = get_sub_field('top_arrow_colour'); ?>
<?php $bottom_arrow_colour = get_sub_field('bottom_arrow_colour'); ?>
<?php $size = get_sub_field('size') ?>

<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $background_image = get_sub_field('background_image'); ?>

<section class="w-100 fullpage-image logo <?php if ($logo_colour == 1) : ?>logo-light<?php endif; ?>">
    <div class="w-100 image-wrapper">
        <img class="lozad" data-src="<?php echo esc_url($background_image['sizes']['hd']); ?>" alt="<?php echo esc_attr($background_image['alt']); ?>" alt="">

        <div class="w-100 p-50px hero-text -newsletter" data-aos="fade-zoom-in">
            <?php if ($title) : ?>
                <h1 class="heading -heading-xxlarge"><?php echo $title; ?></h1>
            <?php endif; ?>
            <?php if ($subtitle) : ?>
                <p class="heading -heading-small pt-20px"><?php echo $subtitle; ?></p>
            <?php endif; ?>
            <?php if ( $sign_up_form ) : ?>
                <?php echo do_shortcode($sign_up_form); ?>
                <p class="heading -heading-xsmall pt-20px pt-sm-40px">By signing up you agree to our <a href="/terms-conditions" target="_blank">Terms and Conditions</a>.</p>
                <?php include(locate_template('/template-parts/recaptcha-notice.php')); ?>
            <?php endif; ?>
        </div>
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
                        <line id="Line_27" data-name="Line 27" x1="162.046" transform="translate(-79.904 25.263)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                        <line id="Line_28" data-name="Line 28" x1="36" transform="translate(-80 25.121) rotate(45)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                        <line id="Line_29" data-name="Line 29" x1="36" transform="translate(-80 25.456) rotate(-45)" fill="none" stroke="<?php if ($bottom_arrow_colour == 'white') : ?>#fff<?php else : ?>#202020<?php endif; ?>" stroke-width="1" />
                    </g>
                </svg>
            </div>
        </div>
    <?php endif; ?>
</section>