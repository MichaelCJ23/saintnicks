

 <!-- CONTENT STACK -->
<section class="content-stack pb-60px pb-md-80px">

<?php $title = get_sub_field('title'); ?>
    <?php if ($title) : ?>
    <div class="content-stack__item content-stack__item--0 container-xl py-30px">
        <h2 class="heading -heading-xxxlarge fw-normal text-white pb-0px" data-aos="fade-in">
            <?php echo $title; ?>
        </h2>
    </div>
    <?php endif; ?>

    <?php if ( have_rows( 'sub_service' ) ) : ?>
    <?php while ( have_rows( 'sub_service' ) ) : the_row(); ?>

    <?php $image = get_sub_field('image'); ?>
    <?php $hotspotX = get_sub_field('hotspotX'); ?>
    <?php $hotspotY = get_sub_field('hotspotY'); ?>
    <?php 
        // Default to center if hotspot values are not set
        $backgroundPosition = (!empty($hotspotX) && !empty($hotspotY)) ? $hotspotX . ' ' . $hotspotY : 'center center';
    ?>
    <div class="content-stack__item content-stack__item--<?php echo get_row_index(); ?> border-top text-white overflow-hidden pb-30px pb-md-20px">
        <div class="container-xl d-flex flex-column">
            <div class="row g-3">
                <div class="col-12 col-lg-6 pr-md-60px">
                    <div class="d-flex flex-row flex-lg-row">
                        <span class="content-stack__stack-number heading -heading-xlarge fw-400 col-auto pr-15px pt-20px">0<?php echo get_row_index(); ?></span>
                        <div class="col">
                            <h3 class="content-stack__module-header heading -heading-xlarge fw-400 py-20px"><?php the_sub_field( 'title' ); ?></h3>
                            <div class="content-stack__description wysiwyg pt-25px pb-20px pb-lg-40px">
                                <?php the_sub_field( 'description' ); ?>
                            </div>

                            <?php 
                                if (have_rows('whats_included')) {
                                    $items = [];
                                    while (have_rows('whats_included')) {
                                        the_row();
                                        $value = get_sub_field('title');
                                        if (!empty($value)) {
                                            $items[] = esc_html($value);
                                        }
                                    }

                                    $total = count($items);
                                    if ($total === 0) {
                                        return;
                                    }

                                    $half = ceil($total / 2);

                                    $first_half = array_slice($items, 0, $half);
                                    $second_half = array_slice($items, $half);
                                }
                            ?>
                            
                            <div class="">
                                <h4 class="heading -heading-large fw-400 -unset text-orange pb-5px border-bottom -orange">What's included:</h4>
                                <div class="pt-10px row">
                                <ul class="col-6">
                                    <?php
                                    foreach ($first_half as $item) {
                                        echo '<li>' . $item . '</li>';
                                    } ?>
                                </ul>
                                <ul class="col-6">
                                    <?php
                                    foreach ($second_half as $item) {
                                        echo '<li>' . $item . '</li>';
                                    } ?>
                                </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col content-stack__image-col">
                    <div class="lozad h-100" data-background-image-set="<?php echo esc_url($image['url']); ?>" style="background-size: cover; background-position: <?php echo esc_attr($backgroundPosition); ?>!important; min-height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
<?php endif; ?>
</section>
<!-- end: CONTENT STACK -->