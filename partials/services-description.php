<?php $icon = get_sub_field('icon') ?>
<?php $icon_width = get_sub_field('icon_width') ?>
<?php $icon_offset = get_sub_field('icon_offset') ?>

<?php $background_image = get_sub_field('background_image') ?>
<?php $title = get_sub_field('title') ?>
<?php $description = get_sub_field('description') ?>
<?php $background_colour = get_sub_field('background_colour') ?>

<?php $service_title = get_sub_field('service_title') ?>

<?php $services = get_sub_field('services') ?>

<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $cta = get_sub_field( 'cta' ); ?>

<section class="services-description d-flex flex-wrap position-relative trigger logo <?php if ($background_colour == 0) : ?>logo-light<?php endif; ?>">
    <div class="service-description col-12 col-lg-6 page-gutter py-100px <?php if ($background_colour == 1) : ?>bg-white<?php else : ?>bg-black<?php endif; ?>">
        <?php //if ( $icon ) : ?>
        <div class="service-icon position-relative <?php the_sub_field('icon') ?>" style="left: <?php the_sub_field('left_offset') ?>px">
            <lottie-player src="<?php echo get_template_directory_uri() ?>/json/lottie/<?php the_sub_field('icon') ?>.json">
            </lottie-player>
        </div>

        <?php //endif; ?>
        <div>
            <h2 class="title fw-bolder"><?php echo $title ?></h2>
            <div class="description wysiwyg">
                <?php echo $description ?>
            </div>
            <div class="d-flex flex-wrap justify-content-between pt-50px">
                <!-- <ul class="d-flex flex-wrap pt-50px justify-content-between col-md-6">
                    <?php if (have_rows('services')) : ?>
                        <?php while (have_rows('services')) : the_row(); ?>

                            <?php $service = get_sub_field('service') ?>

                            <li class="service align-self-start">
                                <?php echo $service ?>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul> -->
                <?php if (have_rows('services')) : ?>
                <ul class="list-group d-flex flex-wrap justify-content-between flex-column align-self-start">
                    <?php
                    $totalItems = count($services);
                    $halfwayPoint = ceil($totalItems / 2);

                    for ($i = 0; $i < $halfwayPoint; $i++) {
                        echo '<li class="list-group-item service align-self-start w-100 align-self-start">' . $services[$i]['service'] . '</li>';
                    }
                    ?>
                </ul>
                <ul class="list-group d-flex flex-wrap justify-content-between flex-column align-self-start">
                    <?php
                    for ($i = $halfwayPoint; $i < $totalItems; $i++) {
                        echo '<li class="list-group-item service align-self-start w-100">' . $services[$i]['service'] . '</li>';
                    }
                    ?>
                </ul>
                <?php endif; ?>
            </div>

			<?php if ( $cta ) : ?>
                <div class="d-flex  pt-50px">
                    <a class="button-with-arrow" href="<?php echo esc_url( $cta['url'] ); ?>" target="<?php echo esc_attr( $cta['target'] ); ?>">
                        <span class="arrow"></span>
                        <p href="https://staging2.saintnicks.uk.com/about-us/" class="headline"><?php echo esc_html( $cta['title'] ); ?></p>
                    </a>
                </div>
			<?php endif; ?>

        </div>
    </div>
    <div class="col-12 col-lg-6 background-wrapper">
        <div class="background-img">
            <img class="fixed lozad" data-src="<?php echo esc_url($background_image['sizes']['sd']); ?>" alt="">
            <h2 class="service-heading -<?php echo $term->slug; ?>">
                <?php echo $service_title ?>
                <!-- BR<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;A<br>&nbsp;&nbsp;&nbsp;N&nbsp;&nbsp;&nbsp;D -->
            </h2>
        </div>
    </div>
</section>