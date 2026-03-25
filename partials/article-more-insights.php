<?php $logo_colour = get_sub_field('logo_colour'); ?>

<footer class="article-more-insights d-flex justify-content-center pt-80px logo">
    <div class="col-10">
        <header class="w-100 d-flex justify-content-between px-10px">
            <h4 class="heading -heading-large">More Insights</h4>

            <div class="slick-arrows"></div>
        </header>

        <?php
            global $the_query;

            $the_query = new WP_Query(
                array(
                    'post_type' => 'insights',
                    'posts_per_page' => 8,
                    'post_status' => 'publish',
                    'suppress_filters' => false,
                    'post__not_in'   => array(get_the_ID()), 
                )
            );
        ?>

        <?php if ($the_query->have_posts()) : ?>
            
            <?php if (get_post_status() === 'publish') : ?>  
                <main class="slick-more-insights">
                    <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
                        <?php if (get_post_status() === 'publish') : ?>
                            <?php include(locate_template('/template-parts/insights-card.php')); ?>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </main>
            <?php endif; ?>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>
    </div>

</footer>