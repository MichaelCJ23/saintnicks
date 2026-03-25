<?php get_header(); ?>

    <?php include(locate_template('/partials/project-preview-hero.php')); ?>  

    <header class="d-block d-md-none w-100 pb-60px">
        <div class="page-gutter">

            <?php $categories = get_categories(array('taxonomy' => 'service')); ?>

            <div id="service-select" class="select-dropdown w-100">
                <button id="filter" href="#" role="button" data-value="" class="select-dropdown__button"><span>Filter by Service</span> <i class="zmdi zmdi-chevron-down"></i>
                </button>
                <ul class="select-dropdown__list">
                    <li>
                        <a href="<?php echo get_home_url(); ?>/work" class="js-filter-item select-dropdown__list-item text-decoration-none" data-category="">All work</a>
                    </li>
                    <?php foreach ($categories as $cat) : ?>
                        <li>
                            <a href="<?php echo get_home_url(); ?>/work?service=<?php echo $cat->slug ?>" class="js-filter-item select-dropdown__list-item text-decoration-none" data-category="<?php echo $cat->slug ?>"><?php echo $cat->name; ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </div>
    </header>

    <?php
    $selected_category = !empty($_GET['category_filter']) ? $_GET['category_filter'] : '';
    
    $args = array(
        'post_type' => 'work',
        'service' => $selected_category,
        'posts_per_page' => -1
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) :
    ?> 
        <main id="articles">
            <?php while($query->have_posts()): $query->the_post(); ?>
                <?php include(locate_template('/template-parts/project-preview.php')); ?>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
            <?php include(locate_template('/partials/loader.php')); ?>
        </main>
    <?php endif; ?>

    <?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>


<?php get_footer(); ?>