<section class="newsletter-sign-up <?php if (is_singular('insights')) : ?>d-none<?php else :?>d-flex<?php endif; ?>">
  <div class="w-100 position-relative">
    <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad w-100 d-flex position-absolute<?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted data-poster="<?php echo site_url()?>/wp-content/uploads/2024/07/Desktop-landscape-scaled.jpg">
      <source data-src="<?php echo site_url()?>/wp-content/uploads/2024/07/Desktop-landscape.mp4" type="video/mp4">
      <source data-src="<?php echo site_url()?>/wp-content/uploads/2024/07/Desktop-landscape.webm" type="video/webm">
    </video>
    <div class="sign-up-content page-gutter">
      <div class="offset-5 offset-sm-0 col-7 col-sm-9 d-flex text-white flex-column align-items-lg-end py-40px">
        <div class="d-lg-flex align-items-center">
          <p class="brand-slogan heading -heading-medium fw-bold pb-15px">Join the club</p>
          <p class="text col pl-lg-30px">Hot takes. Industry news. And the latest inspiration. Finally, an email to get excited about.</p>
        </div>
        <div class="arrow-link aos-init aos-animate position-xl-absolute" data-aos="fade-in" data-aos-offset="0" data-aos-delay="100" data-bs-toggle="modal" data-bs-target="#newsletter-sign-up-modal">
          <a class="arrow">
          </a>
          <a class="heading -heading-small fw-normal m-0 p-0 -orange text-decoration-none">SIGN UP NOW</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php //include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>