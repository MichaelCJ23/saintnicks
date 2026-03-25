<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="project-gallery2 pb-40px pb-md-60px logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
  <div class="w-100 main" data-aos="fade-in">
    <?php if (have_rows('lightbox_media')) : ?>
      <?php $count = 0; ?>
      <?php while (have_rows('lightbox_media')) : the_row(); ?>
        <?php $video = get_sub_field('video'); ?>
        <?php $thumbnail_and_poster_image = get_sub_field('thumbnail_and_poster_image'); ?>
        <div class="gallery-item">
          <div id="item-<?php echo $count ?>" class="modal">
            <video width="<?php echo $video['width'] ?>" height="<?php echo $video['height'] ?>" data-aos="fade-in" class="video video-desktop lozad" playsinline loop muted controls data-poster="<?php echo esc_url($thumbnail_and_poster_image['url']); ?>">
              <source data-src="<?php echo esc_url($video['url']); ?>" type="video/mp4">
              <source data-src="<?php echo esc_url($video['url']); ?>" type="video/webm">
            </video>
            <a href="#" id="closeModal" aria-label="Close modal" rel="modal:close"></a>
          </div>
          <a class="thumbnail" aria-label="Open lightbox item" href="#item-<?php echo $count ?>" rel="modal:open">
            <img alt="<?php echo esc_attr( $thumbnail_and_poster_image['alt'] ); ?>" class="img-fluid item lozad" data-src="<?php echo esc_url($thumbnail_and_poster_image['url']); ?>">
          </a>
          <?php $count++; ?>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</section>