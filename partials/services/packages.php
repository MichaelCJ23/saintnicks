<?php $title = get_sub_field('title'); ?>
<?php $description = get_sub_field('description'); ?>
<?php $background_image = get_sub_field('background_image'); ?>

<section class="packages lozad py-60px py-md-100px page-gutter" data-background-image-set="<?php echo esc_url($background_image['url']); ?>" style="background-size: cover; background-position: center;">
    <div class="packages__wrapper mx-auto">
        <header class="pb-50px text-center text-white col-12 col-md-7 mx-auto" data-aos="fade-in">
            <h2 class="heading -heading-xxlarge pb-10px"><?php echo $title; ?></h2>
            <p><?php echo $description; ?></p>
        </header>
        <?php if ( have_rows( 'grid_item' ) ) : ?>
        <main class="row g-4">
            <?php while ( have_rows( 'grid_item' ) ) : the_row(); ?>

            <?php $bg_color = get_sub_field('background_color'); ?>

            <div class="col-12 col-lg packages__item-wrapper" data-aos="fade-in">
                <div class="packages__item d-flex flex-column h-100 px-30px pb-30px pt-50px">
                    <p class="text -text-medium pb-20px"><?php the_sub_field('sub_title'); ?></p>
                    <h3 class="heading -unset pb-15px mb-3" style="font-size: clamp(38px, 4vw,60px);"><?php the_sub_field('title'); ?></h3>
                    <div class="wysiwyg pb-10px"><?php the_sub_field('description'); ?></div>
                    <?php if ( have_rows( 'perks' ) ) : ?>
                    <ul class="packages__perks">
                        <?php while ( have_rows( 'perks' ) ) : the_row(); ?>
                        <li><?php the_sub_field( 'perk' ); ?></li>
                        <?php endwhile; ?>
                    </ul>
                    <?php endif; ?>
                    <div class="flex-grow-1"></div>
                    <?php $link = get_sub_field('link'); ?>

                    <?php if ($link) : ?>
                    <div class="pt-60px pt-lg-100px d-flex justify-content-start">
                        <a class="button-with-arrow " href="<?php echo $link['url']; ?>">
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