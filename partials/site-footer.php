<?php
$footer_heading     = get_field('heading', 'option');
$footer_description = get_field('description', 'option');
$footer_cta         = get_field('cta', 'option');
$footer_nav_columns = get_field('nav_columns', 'option');
$b_corp_logo        = get_field('b_corp_logo', 'option');
?>

<footer class="site-footer bg-black logo logo-light">

    <div class="page-gutter pt-60px pb-40px">

        <!-- Main row: CTA + Nav -->
        <div class="row pb-5 gx-0">

            <!-- Left: CTA -->
            <div class="col-12 col-md-4 d-flex flex-column align-items-start pb-4 pb-md-0">

                <?php if ($footer_heading) : ?>
                    <h2 class="site-footer__heading heading -heading-xxlarge mb-0 pb-2 -unset fw-400"><?php echo esc_html($footer_heading); ?></h2>
                <?php endif; ?>

                <?php if ($footer_description) : ?>
                    <p class="text-white mb-0 pb-4"><?php echo esc_html($footer_description); ?></p>
                <?php endif; ?>

                <?php if ($footer_cta) : ?>
                    <a class="button-with-arrow" href="<?php echo esc_url($footer_cta['url']); ?>" <?php if ($footer_cta['target']) : ?>target="<?php echo esc_attr($footer_cta['target']); ?>"<?php endif; ?>>
                        <span class="arrow"></span>
                        <p class="headline"><?php echo esc_html($footer_cta['title']); ?></p>
                    </a>
                <?php endif; ?>

            </div>

            <!-- Right: Nav columns -->
            <?php if ($footer_nav_columns) : ?>
            <nav class="site-footer__nav-columns col-12 col-md-7 offset-md-1" itemscope itemtype="http://schema.org/SiteNavigationElement">
                <div class="row row-cols-2 row-cols-md-4 justify-content-md-end g-0">

                    <?php foreach ($footer_nav_columns as $column) : ?>
                    <div class="site-footer__nav-list py-4 py-md-0">

                        <?php if ($column['label']) : ?>
                            <p class="site-footer__nav-label heading -heading-medium mb-0 pb-2"><?php echo esc_html($column['label']); ?></p>
                        <?php endif; ?>

                        <?php if ($column['nav_item']) : ?>
                        <ul class="list-unstyled m-0">
                            <?php foreach ($column['nav_item'] as $item) : ?>
                                <?php if ($item['link']) : ?>
                                <li class="site-footer__nav-item">
                                    <a class="site-footer__nav-link text text-white text-decoration-none d-block"
                                       href="<?php echo esc_url($item['link']['url']); ?>"
                                       <?php if ($item['link']['target']) : ?>target="<?php echo esc_attr($item['link']['target']); ?>"<?php endif; ?>>
                                        <?php echo esc_html($item['link']['title']); ?>
                                    </a>
                                </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>

                    </div>
                    <?php endforeach; ?>

                </div>
            </nav>
            <?php endif; ?>

        </div>

        <!-- Bottom bar: B Corp logo left, Footer menu + copyright right -->
        <div class="d-flex align-items-end justify-content-between pb-4 gap-4">

            <?php if ($b_corp_logo) : ?>
                <img class="bcorp-logo mb-2 mb-md-0" src="<?php echo esc_attr($b_corp_logo['sizes']['hd']); ?>" alt="Certified B Corporation">
            <?php endif; ?>

            <div class="d-flex flex-wrap align-items-center justify-content-end">
                <?php
                wp_nav_menu(array(
                    'menu'          => 'Footer',
                    'container'     => false,
                    'menu_id'       => 'menu-footer',
                    'menu_class'    => 'd-flex flex-wrap list-unstyled m-0 align-items-center justify-content-end',
                    'walker'        => new Custom_Walker_Nav_Menu(),
                    'add_li_class'  => 'site-footer__bottom-li mb-2 mb-md-0',
                    'add_a_class'   => 'site-footer__bottom-item heading -heading-small fw-300 text-white text-decoration-none',
                ));
                ?>
            </div>

        </div>

    </div>

</footer>
