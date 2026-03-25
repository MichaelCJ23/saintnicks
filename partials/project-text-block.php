<?php $title = get_sub_field('title') ?>
<?php $module_width = get_sub_field('module_width'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $full_width = get_sub_field('full_width'); ?>
<?php $text_alignment = get_sub_field('text_alignment'); ?>
<?php $background_color = get_sub_field('background_color'); ?>
<?php $background_image = get_sub_field( 'background_image' ); ?>


<section class="project-text-block lozad <?php if ( $background_image ) : ?> pt-40px pt-md-60px bg-image-cover <?php endif; ?> <?php if ( $background_color == 'bg-black' ) : ?>bg-black<?php endif; ?> logo <?php if ( $background_color == 'bg-black' ) : ?>logo-light<?php endif; ?>" <?php if ( $background_image ) : ?> data-background-image="<?php echo $background_image['url']; ?>"<?php endif; ?>>
    <div class="wrapper <?php if ($full_width) : ?>container-xl<?php else : ?>container-med<?php endif; ?> <?php if($text_alignment) : ?>text-center<?php endif; ?> <?php if ( $background_color == 'bg-black' ) : ?>text-white<?php endif; ?>" data-aos="fade-in">
        <?php if ($title) : ?>
            <p class="heading -heading-small fw-400"><?php echo $title ?></p>
        <?php endif; ?>
        <?php the_sub_field('wysiwyg'); ?>
    </div>
</section>