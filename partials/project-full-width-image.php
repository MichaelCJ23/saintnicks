<?php $image = get_sub_field('image'); ?>
<?php $bottom_padding = get_sub_field('bottom_padding'); ?>
<?php $top_padding = get_sub_field('top_padding'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $horizontal_padding = get_sub_field('horizontal_padding') ?>

<?php $mobile_image = get_sub_field('mobile_image') ?>

<section class="project-full-width-image logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
    <img alt="<?php echo esc_attr( $image['alt'] ); ?>" width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" class="<?php if ($horizontal_padding == 1) : ?> px-40px<?php endif; ?> lozad <?php if ($mobile_image) : ?> d-none d-md-flex<?php endif; ?>" data-aos="fade-in" data-src="<?php echo esc_url($image['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($image['sizes']['sd']); ?> 853w, <?php echo esc_url($image['sizes']['hd']); ?> 1280w, <?php echo esc_url($image['sizes']['fhd']); ?> 1920w" alt="">

    <?php if ($mobile_image ) : ?>
        <img alt="<?php echo esc_attr( $mobile_image['alt'] ); ?>" width="<?php echo $mobile_image['width'] ?>" height="<?php echo $mobile_image['height'] ?>" class="<?php if ($horizontal_padding == 1) : ?> px-40px<?php endif; ?> lozad d-flex d-md-none" data-aos="fade-in" data-src="<?php echo esc_url($mobile_image['sizes']['fhd']); ?>" data-srcset="<?php echo esc_url($mobile_image['sizes']['fhd']); ?> 853w" alt="">
    <?php endif; ?>

    
</section>