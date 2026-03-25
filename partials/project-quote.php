<?php $title = get_sub_field('title') ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $background_color = get_sub_field('background_color'); ?>

<section class="project-quote d-flex justify-content-center text-center lozad py-50px py-md-80px <?php if ( $background_color == 'bg-black' ) : ?>bg-black<?php endif; ?> logo <?php if ( $background_color == 'bg-black' ) : ?>logo-light<?php endif; ?>">
    <div class="wrapper container-small text-center <?php if ( $background_color == 'bg-black' ) : ?>text-white<?php endif; ?>" data-aos="fade-in">
        <?php if ($title) : ?>
            <p class="heading -heading-small -cooper fw-400 pb-20px"><?php echo $title ?></p>
        <?php endif; ?>
        <div class="wysiwyg text -text-medium">
            <?php the_sub_field('wysiwyg'); ?>
        </div>
    </div>
</section>