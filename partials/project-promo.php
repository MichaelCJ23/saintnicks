<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="project-promo logo">
    <?php if (have_rows('project_item')) : ?>
            <?php while (have_rows('project_item')) : the_row(); ?>
                <?php $project_item = get_sub_field('project_item'); ?>
                <?php if ($project_item) : ?>
                    <?php $post = $project_item; ?>
                    <?php setup_postdata($post); ?> 
                        <?php include(locate_template('/template-parts/project-preview.php')); ?>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
            <?php endwhile; ?>
    <?php else : ?>
        <?php // No rows found 
        ?>
    <?php endif; ?>
</section>