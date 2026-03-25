<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $description = get_sub_field('description'); ?>

<footer class="article-more-insights">
    <div class="w-100 row d-flex justify-content-center pt-20px pb-40px pb-md-0 logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
        <div class="w-100 page-gutter">
            <header class="w-100 d-flex flex-wrap justify-content-between px-10px pb-20px">
                
                <div class="w-100">
                    
                    <header class="w-100 d-block overflow-hidden" style="width: 100%;">
                        <a href="https://saintnicks.uk.com/insights/" class="textFit px-0 w-100 heading -heading-large fw-400 -unset" aria-label="See all insights">Further</a>
                    </header>

                    <?php if ($description) : ?>
                        <p class="w-100 pt-10px">
                            <?php echo $description; ?>
                        </p>
                    <?php endif; ?>

                </div>
                <div class="w-100 slick-arrows d-flex justify-content-between pt-30px pt-md-60px">

                </div>
            </header>

            <?php if ( have_rows( 'insights_test' ) ) : ?>
                <main class="slick-more-insights">
                    <?php while ( have_rows( 'insights_test' ) ) : the_row(); ?>
                        <?php $insight = get_sub_field( 'insight' ); ?>
                        <?php if ( $insight ) : ?>
                            <?php $post = $insight; ?>
                            <?php setup_postdata( $post ); ?>
                            <?php include(locate_template('/template-parts/insights-card.php')); ?>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </main>
            <?php else : ?>
                <?php
                global $the_query;
                $the_query = new WP_Query(
                    array(
                        'post_type' => 'insights',
                        'post_status' => 'publish',
                        'posts_per_page' => 8,
                        'suppress_filters' => false,
                    )
                );
                ?>

                <?php if ($the_query->have_posts()) : ?>
                    <main class="slick-more-insights">
                        <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
                            <?php include(locate_template('/template-parts/insights-card.php')); ?>
                        <?php endwhile; ?>
                    </main>
                <?php endif; ?>

                <?php wp_reset_postdata(); ?>
            <?php endif; ?>

        </div>
    </div>
    <div class="page-gutter py-40px bg-lightGray">
        <a class="arrow-link -black text-decoration-none" href="/insights" target="_self" aria-label="See all insights">
            <div class="arrow -black pr-15px"></div>
            
            <p class="LandourText -LandourText-small LandourText-bold">View all insights</p>
        </a>
    </div>
</footer>