<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $title = get_sub_field('title'); ?>


<?php 
$testimonial_type = '';
$bg_color = '';
$testimonial_padding = 'pt-80px';
?>

<?php if ( have_rows( 'content_type' ) ): ?>
	<?php while ( have_rows( 'content_type' ) ) : the_row(); ?>
        <?php if ( get_row_layout() == 'text_only' ) : ?>
            <?php $testimonial_type = '-text-only'; ?>
        <?php elseif ( get_row_layout() == 'with_images' ) : ?>
            <?php $testimonial_type = '-with-image'; ?>
            <?php $bg_color = 'bg-lightGray'; ?>
            <?php $testimonial_padding = 'py-80px'; ?>
        <?php elseif ( get_row_layout() == 'profile' ) : ?>
            <?php $testimonial_type = '-personal'; ?>
        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>

<section class="testimonials-home <?php echo $testimonial_type; ?> <?php echo $bg_color; ?> <?php echo $testimonial_padding; ?> logo">
<?php if ($title) : ?>
    <h3 class="heading -heading-6 text-center"><?php echo $title; ?></h3>
<?php endif; ?>

<?php if ( have_rows( 'content_type' ) ): ?>
	<?php while ( have_rows( 'content_type' ) ) : the_row(); ?>
		<?php if ( get_row_layout() == 'text_only' ) : ?>
        <div class="slick-testimonials">
            <?php if (have_rows('testimonial_content')) : ?>
                <?php while (have_rows('testimonial_content')) : the_row(); ?>
                    <?php $testimonial_heading = get_sub_field('testimonial_heading'); ?>
                    <?php $testimonial = get_sub_field('testimonial'); ?>
                    <div class="wrapper">
                        <p class="heading -heading-small"><?php echo $testimonial_heading; ?></p>
                        <p>"<?php echo $testimonial; ?>"</p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
		<?php elseif ( get_row_layout() == 'with_images' ) : ?>

		<div class="slick-testimonials">
        <?php if (have_rows('testimonial_content')) : ?>
            <?php while (have_rows('testimonial_content')) : the_row(); ?>
                <?php $testimonial_heading = get_sub_field('testimonial_heading'); ?>
                <?php $testimonial = get_sub_field('testimonial'); ?>
                <?php $image = get_sub_field('image'); ?>
                <div class="wrapper">
                    <p class="heading -heading-small fw-bold"><?php echo $testimonial_heading; ?></p>
                    <div class="pb-40px">
                        <img class="mx-auto" src="<?php echo esc_url($image['sizes']['hd']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                    </div>
                    <p><?php echo $testimonial; ?></p>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
        </div>
        <?php elseif ( get_row_layout() == 'profile' ) : ?>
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
                                                    <p class=""><?php echo $job_title; ?></p> 
                                                </div>
                                                <img class="lozad" data-src="<?php echo esc_url($testimony_picture['sizes']['hd']); ?>" alt="<?php echo esc_attr($testimony_picture['alt']); ?>">
                                        </div>
                                </div>
                        <?php endwhile; ?>
                <?php endif; ?>
        </div>
					<?php endif; ?>
				<?php endwhile; ?>
			<?php else: ?>
				<?php // No layouts found ?>
			<?php endif; ?>
</section>