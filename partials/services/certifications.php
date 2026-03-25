<section class="certifications bg-black py-60px">
  <div class="d-flex flex-wrap justify-content-center gap-4 mx-auto container-xl">
    <?php if ( have_rows( 'certification' ) ) : ?>
	    <?php while ( have_rows( 'certification' ) ) : the_row(); ?>

      <?php $image = get_sub_field('image'); ?>

        <div class="certifications__item">
            <img width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" data-src="<?php echo esc_url( $image['sizes']['hd'] ); ?>" data-srcset="<?php echo esc_url( $image['sizes']['sd'] ); ?> 853w, <?php echo esc_url( $image['sizes']['hd'] ); ?> 1280w, <?php echo esc_url( $image['sizes']['fhd'] ); ?> 1920w" class="lozad img-fluid d-block mx-auto" alt="Logo 1">
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
  </div>
</section>
