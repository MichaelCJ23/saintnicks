<?php $title = get_sub_field('title'); ?>
<?php $hover_item_title = get_sub_field('hover_item'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="hover-descriptions logo logo-light">
    <div class="container-med">
        <?php if ($title) : ?>
            <p class="heading -heading-small"><?php echo $title; ?></p>
        <?php endif; ?>
        <?php if (have_rows('hover_list')) : ?>

            <ul class="hoverlist">
                <?php $delay = 0; ?>
                <?php while (have_rows('hover_list')) : the_row(); ?>
                    <li data-aos="fade-in" data-aos-delay="<?php echo $delay; ?>" class="hoveritem disable-aos-mobile" data-description="<?php the_sub_field('hover_item_description'); ?>" data-aos-duration="200"><?php the_sub_field('hover_item'); ?></li>
                    <?php $delay += 100; ?>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
        <p class="hoverresult -med"></p>
    </div>
</section>