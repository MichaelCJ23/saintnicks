<?php
$title = get_sub_field('title');
?>

<section class="awards-grid bg-black py-60px py-md-100px logo logo-light page-gutter">

        <div class="awards-grid__title pb-25px border-bottom -orange">
            <div class="me-auto">
                <h2 class="heading -heading-xxxlarge fw-normal pb-0px" data-aos="fade-in"><?php echo $title; ?></h2>
            </div>
        </div>
        <?php if ( have_rows( 'award_item' ) ) : ?>
        <?php $fade_delay = 200; ?>
        <div class="awards-grid__item-wrapper row row-cols-1 row-cols-md-2 row-cols-lg-3 g-5 pt-40px">
            <?php while ( have_rows( 'award_item' ) ) : the_row(); ?>

            <?php
            $award_series = get_sub_field('award_series');
            $award_position = get_sub_field('award_position');
            $award_title = get_sub_field('award_title');
            $winning_entity = get_sub_field('winning_entity');
            ?>

            <div class="awards-grid__item d-flex flex-column pb-30px aos-no-delay" data-aos="fade-in" data-aos-delay="<?php echo $fade_delay; ?>">
                <h4 class="text fw-400 pb-0px"><?php echo $award_series; ?></h4>
                <h5 class="text fw-400 pb-15px"><?php echo $award_position; ?></h5>
                <h2 class="heading -heading-xlarge fw-normal text-orange pb-20px -unset"><?php echo $award_title; ?></h2>
                <div class="w-100 border-bottom -orange pb-40px flex-grow-1">
                    <img width="150" class="lozad img-fluid" src="<?php echo $winning_entity['url']; ?>" alt="<?php echo $winning_entity['alt']; ?>">
                </div>
            </div>
            <?php $fade_delay += 200; ?>

            <?php endwhile; ?>
        </div>
        <?php endif; ?>

</section>