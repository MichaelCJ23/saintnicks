<?php $title = get_sub_field('title'); ?>
<?php $primary_link = get_sub_field('primary_link'); ?>
<?php $secondary_link = get_sub_field('secondary_link'); ?>
<?php $description = get_sub_field('description'); ?>

<section class="showcase-list py-60px py-md-100px">
    <div class="container-xl">
        <div class="row g-5">
            <div class="col-12 col-lg-5">
                <h2 class="heading -heading-xxxlarge pb-0px" data-aos="fade-in"><?php echo $title; ?></h2>
            </div>
            <?php if ( have_rows( 'showcase_items' ) ) : ?>
            <?php $fade_delay = 500; ?>
            <div class="col-12 col-lg-7">
                <ul class="showcase-list__wrapper">
                    <?php while ( have_rows( 'showcase_items' ) ) : the_row(); ?>
                    <li class="showcase-list__item aos-no-delay" data-aos="fade-in">
                        <h4 class="text-uppercase heading -heading-medium -cooper pb-15px"><?php the_sub_field( 'highlight_meta' ); ?></h4>
                        <h5 class="heading -heading-xlarge fw-bold -unset text-orange"><?php the_sub_field( 'highlight_meta' ); ?></h5>
                    </li>
                    <?php $fade_delay += 250; ?>
                    <?php endwhile; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>