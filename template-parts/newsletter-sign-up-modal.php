<div id="newsletter-sign-up-modal" class="modal fade showOnScroll align-items-center justify-content-center" tabindex="-1" aria-labelledby="newsletter-sign-up-modal" aria-hidden="true">
  <div class="modal-dialog modal-wrapper text-white">
    <div class="modal-content d-flex flex-column-reverse flex-md-row">
      <div class="content-container col-12 col-md-5 p-30px pt-30px pt-md-60px position-relative">
        <!-- <div class="header-image position-absolute">
          <img src="<?php // echo get_template_directory_uri() ?>/images/favicon.svg" alt="">
        </div> -->
        <p class="brand-slogan heading -text-heading fw-600 pb-15px">Join the club</p>
        <p class="text -text-small">Hot takes. Industry news. And the latest inspiration. Finally, an email to get excited about.</p>
        <div class="form -dark pt-30px">
          <?php echo do_shortcode('[contact-form-7 id="379ed4e" title="Footer - Newsletter Sign Up (Pop-up)"]'); ?>
        </div>
        <?php include(locate_template('/template-parts/recaptcha-notice.php')); ?>
      </div>
      <div class="video-container col-12 col-md-7">
        <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop w-100<?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted poster="<?php echo site_url()?>/wp-content/uploads/2024/07/Desktop-newsletter_1_Small_4.jpg">
          <source src="<?php echo site_url()?>/wp-content/uploads/2024/08/Desktop-newsletter_1_Small_4.m4v" type="video/mp4">
          <source src="<?php echo site_url()?>/wp-content/uploads/2024/08/Desktop-newsletter_1_Small_4.webm" type="video/webm">
        </video>
      </div>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <img class="img-fluid" src="<?php echo get_template_directory_uri()?>/images/close-btn.svg" alt="">
        </button>
    </div>
  </div>
</div>

<script>
    $('#newsletter-sign-up-modal .close').on('click', function() {
    $('#newsletter-sign-up-modal').modal('hide');
    console.log('close');
  });
</script>