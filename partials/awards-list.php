<?php
$title = get_sub_field('title');
$show_carousel = get_sub_field('show_carousel');
?>

<section class="awards-grid bg-black py-60px py-md-80px logo logo-light page-gutter">
    <div class="px-0 awards-grid__title pb-25px border-bottom -orange">
        <h2 class="heading -heading-xxxlarge fw-normal pb-0px -unset"><?php echo esc_html($title); ?></h2>
    </div>

    <?php if ( have_rows( 'awards' ) ) : ?>
        <div class="px-0 awards-grid__list">
            <?php while ( have_rows( 'awards' ) ) : the_row(); ?>
                <?php
                $year = get_sub_field('year');
                $award_name = get_sub_field('award_name');
                $position = get_sub_field('position');
                $category = get_sub_field('category');
                $link = get_sub_field( 'link' );
                ?>
                <div class="awards-grid__row d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between border-bottom -orange py-15px">
                    <div class="d-flex align-items-center gap-3">
                        <p class="heading fw-700"><?php echo esc_html($year); ?></p>
                        <p class="text fw-400 m-0">
                            <?php echo esc_html($award_name); ?>
                        </p>
                    </div>
                    <a class="arrow-link -orange text-decoration-none" href="<?php echo esc_url( $link['url']); ?>" target="<?php echo esc_attr( $link['target']); ?>" aria-label="<?php echo esc_attr( $link['title']); ?>">
                        <div class="arrow -orange pr-15px"></div>
                        <span class="text -large text-orange"><?php echo esc_attr( $link['title']); ?></span>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <?php if ( $show_carousel && have_rows( 'award_logos' ) ) : ?>
        <div class="px-0 awards-grid__carousel pt-50px">
            <div class="slick-awards">
                <?php while ( have_rows( 'award_logos' ) ) : the_row(); ?>
                    <?php $logo = get_sub_field('logo'); ?>
                    <?php if ( $logo ) : ?>
                        <div class="d-flex align-items-center justify-content-center px-40px h-100">
                            <img class="img-fluid" src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" style="max-height: 100px;">
                        </div>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
