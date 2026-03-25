<?php
$services_title = get_sub_field('services_title');
$services_title = $services_title ? $services_title : 'Our Services';
$bottom_padding = get_sub_field('bottom_padding');
$section_spacing = $bottom_padding ? 'py-60px py-md-80px' : 'pt-60px pt-md-80px pb-0px';
?>

<section class="<?php echo esc_attr($section_spacing); ?> bg-black logo logo-light">
    <div class="col-12 px-0">
        <header class="w-100 border-bottom">
            <h2 class="page-gutter heading -heading-xxlarge text-orange m-0">
                <?php echo esc_html($services_title); ?>
            </h2>
        </header>

        <?php if (have_rows('services')) : ?>
            <?php $index = 1; ?>
            <div class="accordion service-accordion" id="servicesAccordion">
                <?php while (have_rows('services')) : the_row(); ?>
                    <?php
                    $service_name = get_sub_field('service_name');
                    $service_description = get_sub_field('service_description');
                    ?>
                    <div class="accordion-item page-gutter">
                        <h3 class="accordion-header" id="servicesHeading<?php echo esc_attr($index); ?>">
                            <button class="accordion-button collapsed px-0px pt-30px pb-0px heading -heading-xlarge -unset fw-400 justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#servicesPanel<?php echo esc_attr($index); ?>" aria-expanded="false" aria-controls="servicesPanel<?php echo esc_attr($index); ?>">
                                <span class="d-flex align-items-center">
                                    <span class="me-3 text-white">
                                        <?php echo esc_html(sprintf('%02d', $index)); ?>
                                    </span>
                                    <span><?php echo esc_html($service_name); ?></span>
                                </span>
                                <span class="service-accordion__icon" aria-hidden="true"></span>
                            </button>
                        </h3>
                        <div id="servicesPanel<?php echo esc_attr($index); ?>" class="accordion-collapse collapse" aria-labelledby="servicesHeading<?php echo esc_attr($index); ?>" data-bs-parent="#servicesAccordion">
                            <div class="accordion-body px-0px pb-0px">
                                <div class="row g-4 g-lg-5">
                                    <div class="col-12 col-lg-6">
                                        <?php if ($service_description) : ?>
                                            <div class="wysiwyg text -text-small">
                                                <?php echo wp_kses_post($service_description); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <?php if (have_rows('service_items')) : ?>
                                            <ul class="list-unstyled d-flex flex-wrap gap-2 mb-0">
                                                <?php while (have_rows('service_items')) : the_row(); ?>
                                                    <?php $item = get_sub_field('item'); ?>
                                                    <?php if ($item) : ?>
                                                        <li class="border border-orange rounded-pill px-20px py-5px text-white">
                                                            <?php echo esc_html($item); ?>
                                                        </li>
                                                    <?php endif; ?>
                                                <?php endwhile; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php $index++; ?>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
