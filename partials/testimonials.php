<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="testimonials-home py-80px logo">
        <div class="slick-testimonials">
                <?php if (have_rows('testimonial_content')) : ?>
                        <?php while (have_rows('testimonial_content')) : the_row(); ?>
                                <?php
                                $testimonial_heading = get_sub_field('testimonial_heading');
                                $testimonial = get_sub_field('testimonial');
                                ?>
                                <blockquote class="testimonial p-0 m-0">
                                        <div class="container-xl">
                                                <p class="heading text text-uppercase">
                                                        <?php echo esc_html($testimonial_heading); ?>
                                                </p>
                                                <div class="wysiwyg quote text py-40px">
                                                        <?php echo $testimonial; ?>
                                                </div>
                                        </div>
                                </blockquote>
                        <?php endwhile; ?>
                <?php endif; ?>
        </div>
</section>