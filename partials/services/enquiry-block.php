<?php $image = get_sub_field('image'); ?>

<?php
    $focal_point = get_sub_field('focal_point');
    $focalPointArrary = preg_split("/\,/", $focal_point);
    $hotspotX = $focalPointArrary[0];
    $hotspotY = $focalPointArrary[1];
?>

<?php $link = get_sub_field( 'link' ); ?>
<?php $title = get_sub_field('title'); ?>
<?php $description = get_sub_field('description'); ?>

<section class="enquiry-block bg-white py-60px py-md-100px">
    <div class="container-xl">
        <div class="row g-5 flex-column flex-md-row flex-column-reverse">
            
            <div class="col-12 col-lg-6" data-aos="fade-in">
                <div class="form ">
                    <?php echo do_shortcode(get_sub_field( 'form' )); ?>
                </div>
            </div>

            <div class="col-12 col-lg-6" data-aos="fade-in">
                
                <?php if ($title) : ?>
                <h4 class="heading -heading-xlarge text-orange -unset fw-600 pb-30px"><?php echo $title; ?></h4>
                <?php endif; ?>

                <?php if ($description) : ?>
                <div class="wysiwyg">
                   <?php echo $description; ?>
                </div>
                <?php endif; ?>

                <?php if ($link) : ?>
                    <div class="d-flex justify-content-start pt-30px">
                        <a class="button-with-arrow" href="<?php echo $link['url']; ?>" target="<?php echo esc_attr( $link['target'] ); ?>">
                            <span class="arrow"></span>
                            <p href="<?php echo $link['url']; ?>" class="headline"><?php echo $link['title']; ?></p>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ( have_rows( 'logos' ) ) : ?>
                    <div class="slick-clients pt-60px">
                        
                        <?php while ( have_rows( 'logos' ) ) : the_row(); ?>
                            <?php $logo = get_sub_field( 'logo' ); ?>
                            <?php if ( $logo ) : ?>
                                <div class="d-flex w-100">
                                    <div class="px-20px" style="border-right: 1px solid #ff3503;">
                                        <img width="120" height="60" src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" />
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>