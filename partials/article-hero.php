<?php $desktop_image = get_sub_field( 'desktop_image' ); ?>
<?php $mobile_image = get_sub_field( 'mobile_image' ); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php if ( $desktop_image ) : ?>
<header class="article-hero pb-40px pb-md-60px logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
    <?php if ( $desktop_image ) : ?>
        <div data-aos="flip-down" class="d-none d-md-flex w-100 bg-image-cover" style="background-image: url('<?php echo esc_url( $desktop_image['sizes']['articleFHD'] ); ?>');">
            <div class="w-100 aspect-ratio-box-10-3"></div>
        </div>
    <?php endif; ?>


    <?php if ( $mobile_image ) : ?>
        <div data-aos="flip-down" class="d-flex d-md-none w-100 bg-image-cover" style="background-image: url('<?php echo esc_url( $mobile_image['sizes']['squareSD'] ); ?>');">
            <div class="w-100 aspect-ratio-box-1-1"></div>
        </div>
    <?php endif; ?>

</header>
<?php endif; ?>