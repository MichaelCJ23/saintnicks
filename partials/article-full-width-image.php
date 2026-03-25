<?php $image = get_sub_field('image'); ?>
<?php $caption = get_sub_field('caption'); ?>
<?php $image_size = get_sub_field('image_size'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $alignment = get_sub_field('caption_position'); ?>

<?php $image_link = get_sub_field('image_link') ?>

<section data-aos="fade-up" data-aos-offset="400" class="article-full-width-image pb-40px pb-md-60px d-flex justify-content-center logo <?php if ($logo_colour == 1) : ?>logo-light<?php endif; ?>">
    <figure class="col-10 col-lg-8">
        <?php if ( $image_link ) : ?>
        <a target="_blank" href="<?php echo $image_link ?>">
        <?php endif; ?>
            <img alt="<?php echo esc_attr($image['alt']); ?>" width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" class=" d-flex w-100 img-fluid lozad <?php if ($image_size == 'small') : ?> -small <?php elseif ($image_size == 'large') : ?> -large<?php endif; ?>" data-src="<?php echo esc_url($image['sizes']['fhd']); ?>" data-srcset="<?php echo esc_url($image['sizes']['sd']); ?> 640w, <?php echo esc_url($image['sizes']['fhd']); ?> 960w">
                <?php if ( $image_link ) : ?>
        </a>
        <?php endif; ?>
        <?php if ($caption) : ?>
            <figcaption><?php echo $caption; ?></figcaption>
        <?php endif; ?>
    </figure>
</section>