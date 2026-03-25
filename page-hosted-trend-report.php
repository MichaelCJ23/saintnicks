<?php
/*
 Template Name: Hosted Trend Report
*/
?>

<?php get_header(); ?>

<?php $link = get_field( 'link' ); ?>

<?php if ( $link ) : ?>
<!-- Container -->
<div class="sn-publish-online logo logo-light pt-60px" style="background: #303030; ">
  <!-- Wrapper maintains aspect ratio -->
  <div class="sn-iframe-wrap">
    <!-- Replace the src below with your Adobe Publish Online URL -->
    <!-- Example: https://indd.adobe.com/view/your-document-id -->
    <iframe
      src="<?php echo esc_url( $link['url'] ); ?>"
      title="Adobe Publish Online Document"
      loading="lazy"
      allowfullscreen
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</div>
<?php endif; ?>



<style>
  /* Layout: centered, responsive, clean */
  /* .sn-publish-online {
    max-width: 1200px;
    margin: 0 auto;
  } */

  /* 16:9 on desktop using the padding-top ratio hack for broad compatibility */
  .sn-iframe-wrap {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 = 9/16 * 100 */
    background: #303030; /* optional: provides a clean backdrop while loading */
  }

  .sn-iframe-wrap iframe {
    position: absolute;
    inset: 0;          /* top:0; right:0; bottom:0; left:0 */
    width: 100%;
    height: 100%;
    border: 0;
    /* max-height: 90vh; */
    margin: 0 auto;
  }

  /* Mobile: switch to ~3:5 aspect ratio (taller) */
  @media (max-width: 640px) {
    .sn-iframe-wrap {
      padding-top: 166.6667%; /* 3:5 = 5/3 * 100 */
    }
  }
</style>


<?php get_footer(); ?>