<?php // debug($post); ?>

<?php $categories =  get_the_terms($post->ID, 'category'); ?>
<?php $insights_author =  get_the_terms($post->ID, 'insights_authors'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<header class="article-intro logo">
    <div class="columns ">
          <ul class="list-unstyled list-inline pb-30px">
            <?php if($insights_author): ?>
                <?php foreach ( $insights_author as $category ): ?>
                    <li data-aos="fade-in" data-aos-offset="0" class="list-inline-item m-0 p-0 heading -heading-small fw-300 ">
                        <a class="" aria-label="Read more insights from the same author" href="<?php echo get_category_link($category); ?>">
                            <span class="text-uppercase"><?php echo $category->name; ?>
                        </a>
                    </li><?php endforeach; ?><span class="m-0 px-10px text-orange">/</span>
            <?php endif; ?>

            <?php $count = 100; ?>
            <?php foreach ( $categories as $category ): ?>
                <li data-aos="fade-in" data-aos-delay="<?php echo $count; ?>"  data-aos-offset="0" class="list-inline-item m-0 p-0 heading -heading-small fw-300 ">
                    <a class="" aria-label="Read more insights from the same category" href="<?php echo get_category_link($category); ?>"><span class="text-uppercase"><?php echo $category->name; ?></span>
                    </a>
                </li>
                <?php $count += 100; ?>
            <?php endforeach; ?>
            <span class="m-0 px-10px text-orange">/</span><li data-aos="fade-in" data-aos-delay="<?php echo $count; ?>"  data-aos-offset="0" class="list-inline-item m-0 p-0 heading -heading-small fw-300 ">
                <?php the_date('d-m-y'); ?>
            </li>
            <?php $count += 100; ?>
            <span class="m-0 px-10px text-orange">/</span><li data-aos="fade-in" data-aos-delay="<?php echo $count; ?>"  data-aos-offset="0" class="list-inline-item m-0 p-0 position-relative heading -heading-small fw-300 ">
                <a href="#" class="" data-social-share>
                    SHARE 
                </a>
                <?php include(locate_template('/partials/social-share.php')); ?>
            </li>
        </ul>

        <div>
            <h1 class="m-0 pb-30px"><?php single_post_title(); ?></h1>
            <div>
                <?php the_sub_field( 'intro' ); ?>
            </div>
        </div>
        
    </div>
</header>