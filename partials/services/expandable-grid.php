<?php
$title = get_sub_field('title');
?>

<section class="expandable-grid bg-black py-60px py-md-100px">
    <div class="container-xl">
        <div class="expandable-grid__title pb-40px">
            <div class="me-auto" style="max-width: 950px">
                <h2 class="heading -heading-xxxlarge fw-normal -unset pb-0px" data-aos="fade-in"><?php echo $title; ?></h2>
            </div>
        </div>
        <?php if ( have_rows( 'grid_item' ) ) : ?>
        <?php $count = 1; ?>
        <?php $z_index = 4; ?>
        <?php $fade_delay = 200; ?>
        <div class="expandable-grid__item-wrapper row g-5 pt-40px" id="accordionList">
            <?php while ( have_rows( 'grid_item' ) ) : the_row(); ?>

            <?php
            $title = get_sub_field('title');
            $description = get_sub_field('description');
            ?>

            <div class="expandable-grid__item d-flex flex-column col-12 col-sm-6 col-lg-3 aos-no-delay" data-aos="fade-in" data-aos-delay="<?php echo $fade_delay; ?>" style="z-index: <?php echo $z_index; ?>">
                <h4 class="heading -heading-xlarge fw-normal text-orange"><?php echo $title; ?></h4>
                <p><?php echo $description; ?></p>
                <?php if (have_rows('sub_service')) : ?>
                <div class="accordion mt-auto">
                    
                    <div class="accordion-item -item-list position-relative">
                        <h2 class="accordion-header accordion-button collapsed py-30px heading -heading-medium fw-400 justify-content-between px-0px" id="heading<?php echo $count; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#panel<?php echo $count; ?>" aria-expanded="false" aria-controls="panel<?php echo $count; ?>">
                            What's included:
                        </h2>
                        <div id="panel<?php echo $count; ?>" class="collapse accordion-body-wrapper" data-bs-parent="#accordionList" role="tabpanel" aria-labelledby="heading<?php echo $count; ?>">
                            <div class="accordion-body p-20px">
                                <ul>
                                    <?php while (have_rows('sub_service')) : the_row(); ?>
                                    <li><?php the_sub_field('title'); ?></li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php $fade_delay += 500; ?>
            <?php $count++; ?>

            <?php $z_index --; ?>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
</section>