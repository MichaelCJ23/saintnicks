<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="testimonials-home -with-images logo">
        <div class="slick-testimonials">
                <?php if (have_rows('testimonial_content')) : ?>
                        <?php while (have_rows('testimonial_content')) : the_row(); ?>
                                <?php $title = get_sub_field('title'); ?>
                                <?php $testimonial_heading = get_sub_field('testimonial_heading'); ?>
                                <?php $testimonial = get_sub_field('testimonial'); ?>
                                <?php $image = get_sub_field('image'); ?>

                                <div class="wrapper">
                                        <h3 class="heading -heading-6"><?php echo $title; ?></h3>
                                        <p class="heading -heading-small fw-bold"><?php echo $testimonial_heading; ?></p>
                                        <div class="pb-40px">
                                        <img class="mx-auto lozad" data-src="<?php echo esc_url($image['sizes']['hd']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                                        </div>
                                        <p><?php echo $testimonial; ?></p>
                                </div>
                        <?php endwhile; ?>
                <?php endif; ?>
        </div>
</section>