<?php get_header(); ?>

<?php $term = get_queried_object();  ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<main class="w-100 d-flex justify-content-center <?php if ( $logo_colour == 'white' ) : ?>logo-light<?php endif; ?>">
    
	<div class="col-10">

        <header data-aos="fade-in" class="text-center py-120px py-sm-60px py-xl-100px d-flex justify-content-center">
            <div class="content col-12 col-md-10 col-xl-8">
                <a class="text-uppercase m-0 heading -heading-small pb-30px d-block" href="/insights/">See All Insights</a>
                <h1 class="m-0 p-0"><?php echo $term->name; ?></h1>
                <?php if($term->description): ?>
                    <p class="text -text-small pt-30px"><?php echo $term->description; ?></p>
                <?php endif; ?>
            </div>
		</header>

        <?php 
        $args = array(
            'post_type' => 'insights',
            'post_status' => 'publish',
            'category_name' => $term->slug,
            'posts_per_page' => -1,
        );
        $arr_posts = new WP_Query( $args );
        
        if ( $arr_posts->have_posts() ) : ?>
        <main class="w-100 d-flex justify-content-center <?php if ( $logo_colour == 'white' ) : ?>logo-light<?php endif; ?>">
            <main id="articles" class="w-100 d-flex flex-wrap pb-60px pb-md-80px">
                <?php while ( $arr_posts->have_posts() ) : ?>
                    <?php $arr_posts->the_post(); ?>
                        <?php include(locate_template('/template-parts/insights-card.php')); ?>
                <?php endwhile; ?>
            </main>
            </main>
        <?php endif; ?>
    </div>
</main>



<?php get_footer(); ?>