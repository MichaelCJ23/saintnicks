<?php $title = get_sub_field( 'title' ); ?>
<?php $image = get_sub_field( 'image' ); ?>
<?php $colour_scheme = get_sub_field( 'colour_scheme' ); ?>
<?php $pdf_download = get_sub_field( 'pdf_download' ); ?>


<section class="PDF-download-form<?php if ( $colour_scheme == 'dark' ) : ?> -dark<?php else : ?> -light<?php endif; ?> logo<?php if ( $logo_colour == 1 ) : ?> logo-light<?php endif; ?>">
    <p class="description" data-aos="fade-in"><?php echo $title; ?></p>
    <div class="wrapper" data-aos="fade-in">
        <div class="form<?php if ( $colour_scheme == 'dark' ) : ?> -dark<?php else : ?> -light<?php endif; ?>">
            <?php echo do_shortcode('[contact-form-7 id="908" title="PDF Download"]') ?>
            <?php include(locate_template('/template-parts/recaptcha-notice.php')); ?>
        </div>
        <div class="image">
            <img alt="<?php echo esc_attr( $image['alt'] ); ?>" width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" class="lozad img-fluid" data-src="<?php echo esc_url( $image['sizes']['hd'] ); ?>" data-srcset="<?php echo esc_url( $image['sizes']['sd'] ); ?> 853w, <?php echo esc_url( $image['sizes']['hd'] ); ?> 1280w, <?php echo esc_url( $image['sizes']['fhd'] ); ?> 1920w" alt="">
        </div>
    </div>
    <footer class="download text-center d-none">
        <p class="padding text -text-medium">
            <a href="<?php echo $pdf_download['url'] ?>" aria-label="Benefits package download" target="_blank">Click here</a>&nbsp;to view the pdf.
        </p>
    </footer>
   
</section>

<?php if ( $pdf_download ) : ?>
    <script defer>

        // hubspot conscent value
        document.getElementById("acceptance").value = true;

        // pdf download
        var postDownloadPDFLink = '<?php echo esc_url( $pdf_download['url'] ); ?>';


		document.addEventListener( 'wpcf7mailsent', function( event ) {
            
            
            // download pdf contact form id 925
			if ( '925' == event.detail.contactFormId ) { 
                $('.download').removeClass('d-none');
                $('.download').addClass('d-flex');

                window.open(postDownloadPDFLink, '_blank');
			} 
		}, false );

    </script>
<?php endif; ?>