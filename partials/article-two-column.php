<?php $image = get_sub_field( 'image' ); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="article-two-column d-flex flex-wrap justify-content-center pb-40px pb-lg-60px overflow-hidden logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
    <div class="col-10 d-flex flex-wrap <?php if ( get_sub_field( 'image_left' ) == 0 ) : ?>flex-row-reverse<?php endif; ?>">
        <?php if ( $image ) : ?>
        <div class="col-12 col-lg-5 <?php if ( get_sub_field( 'image_left' ) == 0 ) : ?>offset-lg-1<?php endif; ?> pb-40px pb-lg-0">
            <img alt="<?php echo esc_attr( $image['alt'] ); ?>" <?php if ( get_sub_field( 'image_left' ) == 1 ) : ?> data-aos="fade-right"<?php else: ?> data-aos="fade-left"<?php endif; ?> data-aos-offset="300" width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" class="w-100 lozad img-fluid"  data-src="<?php echo esc_url( $image['sizes']['hd'] ); ?>" data-srcset="<?php echo esc_url( $image['sizes']['sd'] ); ?> 853w, <?php echo esc_url( $image['sizes']['hd'] ); ?> 1280w, <?php echo esc_url( $image['sizes']['fhd'] ); ?> 1920w">
        </div>
        <?php endif; ?>
        <div class="col-12 col-lg-6 <?php if ( get_sub_field( 'image_left' ) == 1 ) : ?>offset-lg-1<?php endif; ?> d-flex flex-wrap align-content-center">
            <?php the_sub_field( 'wysiwyg' ); ?>
        </div>
    </div>
</section>