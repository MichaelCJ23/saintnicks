<?php // Get the background image field from ACF
$background_image = get_sub_field('background_image'); ?>
<?php
// Get the background position (focal point) from ACF
$focal_point = get_sub_field('background_position');
// Split the focal point string into X and Y values
$focalPointArrary = preg_split("/\,/,", $focal_point);
$hotspotX = $focalPointArrary[0]; // X position for background
$hotspotY = $focalPointArrary[1]; // Y position for background
?>

<!-- AWARDS -->
<section class="awards text-white bg-darkGray text-center lozad py-80px page-gutter" data-background-image="<?php echo $background_image['url'] ?>" style="background-position:<?php echo $hotspotX; ?> <?php echo $hotspotY; ?>!important;background-size: cover; background-repeat: no-repeat;">
    <!-- Section Title -->
    <h2 class="pb-md-60px LandourText -LandourText-small LandourText-bold"><?php the_sub_field( 'title' ); ?></h2>
    <main class="col-12 col-lg-10 mx-auto d-flex flex-wrap justify-content-center">
    <?php if ( have_rows( 'award' ) ) : // Check if there are any award rows ?>
        <?php while ( have_rows( 'award' ) ) : the_row(); // Loop through each award ?>
            <div class="col-10 col-md-4 item d-flex flex-column px-30px pb-40px pb-md-0px pt-40px pt-md-0px">
                <!-- Award Title -->
                <p class="LandourText LandourText-light -LandourText-small pb-20px text-decoration-underline"><?php the_sub_field( 'title' ); ?></p>
                <?php $award_logo = get_sub_field( 'award_logo' ); // Get the award logo ?>
                <?php if ( $award_logo ) : // If an award logo exists, display it ?>
                    <img class="img-fluid pb-30px lozad" data-src="<?php echo esc_url( $award_logo['url'] ); ?>" alt="<?php echo esc_attr( $award_logo['alt'] ); ?>" />
                <?php endif; ?>
                <!-- Award Nomination Text -->
                <p class="-text-small fw-400 "><?php the_sub_field( 'nomination' ); ?></p>
            </div>
        <?php endwhile; // End award loop ?>
    <?php endif; // End if have_rows ?>
    </main>
</section>
<!-- end: AWARDS -->