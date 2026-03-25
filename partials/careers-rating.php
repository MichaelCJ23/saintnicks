<?php $number_rating = get_sub_field( 'number_rating' ); ?>
<?php $rating_image = get_sub_field( 'rating_image' ); ?>
<?php $quote = get_sub_field( 'quote' ); ?>

<section class="careers-rating logo">
    <div data-aos="fade-in" class="wrapper">
        <p class="heading -heading-xlarge">9.1</p>
        <img alt="<?php echo esc_attr( $rating_image['alt'] ); ?>" class="lozad" data-src="<?php echo esc_url( $rating_image['sizes']['hd'] ); ?>" data-srcset="<?php echo esc_url( $rating_image['sizes']['sd'] ); ?> 853w, <?php echo esc_url( $rating_image['sizes']['hd'] ); ?> 1280w, <?php echo esc_url( $rating_image['sizes']['fhd'] ); ?> 1920w" alt="">
        <p class="description"><?php echo $quote; ?></p>
    </div>
</section>