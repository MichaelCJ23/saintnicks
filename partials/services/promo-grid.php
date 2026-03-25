<?php $title = get_sub_field('title'); ?>
<?php $description = get_sub_field('description'); ?>
<?php $background_image = get_sub_field('background_image'); ?>

<section class="promo-grid lozad py-60px py-md-100px page-gutter" data-background-image-set="<?php echo esc_url($background_image['url']); ?>" style="background-size: cover; background-position: center;">
    <div class="container-xl mx-auto">
        <header class="pb-50px text-center text-white" data-aos="fade-in">
            <h2 class="heading -heading-xxlarge pb-10px"><?php echo $title; ?></h2>
            <p><?php echo $description; ?></p>
        </header>
        <?php if ( have_rows( 'grid_item' ) ) : ?>
        <main class="row justify-content-center g-5">
            <?php while ( have_rows( 'grid_item' ) ) : the_row(); ?>

            <?php $bg_color = get_sub_field('background_color'); ?>

            <div class="col-12 col-lg-6" data-aos="fade-in">
                <div class="<?php the_sub_field('background_color'); ?> px-30px py-50px">
                    <p class="text -text-medium pb-20px"><?php the_sub_field('sub_title'); ?></p>
                    <h3 class="heading -heading-xxxlarge fw-bold -unset pb-20px"><?php the_sub_field('title'); ?></h3>
                    <div class="wysiwyg pb-20px"><?php the_sub_field('description'); ?></div>

                    <?php $link = get_sub_field('link'); ?>

                    <?php if ($link) : ?>
                    <div class="d-flex justify-content-start">
                        <a class="button-with-arrow <?php if ($bg_color == 'bg-orange') : ?>-white -full<?php elseif ($bg_color == 'bg-white') : ?>-orange<?php endif; ?>" href="<?php echo $link['url']; ?>">
                            <span class="arrow"></span>
                            <p href="<?php echo $link['url']; ?>" class="headline"><?php echo $link['title']; ?></p>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </main>
        <?php endif; ?>
    </div>
</section>