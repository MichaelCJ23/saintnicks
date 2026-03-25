<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="testimonials-home -personal logo">
        <div class="slick-testimonials">
                <?php if (have_rows('testimonial_content')) : ?>
                        <?php while (have_rows('testimonial_content')) : the_row(); ?>
                                <?php $testimonial = get_sub_field('testimonial'); ?>
                                <?php $testimony_name = get_sub_field('testimony_name'); ?>
                                <?php $job_title = get_sub_field('job_title'); ?>
                                <?php $testimony_picture = get_sub_field('testimony_picture'); ?>

                                <div class="wrapper">
                                        <p class="fw-bold"><?php echo $testimonial; ?></p>
                                        <div class="testimony-wrapper">
                                                <div>
                                                        <p class="-text-small fw-bold"><?php echo $testimony_name; ?></p>
                                                        <p class=""><?php echo $jon_title; ?></p> 
                                                </div>
                                                <img data-src="<?php echo esc_url($testimony_picture['sizes']['hd']); ?>" alt="<?php echo esc_attr($testimony_picture['alt']); ?>">
                                        </div>
                                </div>
                        <?php endwhile; ?>
                <?php endif; ?>
        </div>
</section>