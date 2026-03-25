<?php $count = 0 ?>
<?php $title = get_sub_field('title'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="client-showcase bg-extraLightGrey page-gutter logo">
    <?php if ($title) : ?>
        <header class="header">
            <p class="text"><?php echo $title; ?></p>
        </header>
    <?php endif; ?>
    <?php if (have_rows('client_logo')) : ?>
        <main>
            <!-- <span class="border-override"></span> -->
            <?php while (have_rows('client_logo')) : the_row(); ?>
                <?php $client_logo_image = get_sub_field('client_logo_image'); ?>

                <?php $link = get_sub_field( 'link' ); ?>
                
                    <div class="brand">
                        <?php if ( $link ) : ?>
                            <a href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ); ?>">
                        <?php endif; ?>
                            <?php if ($client_logo_image) : ?>
                                <img alt="<?php echo esc_attr( $client_logo_image['alt'] ); ?>" width="<?php echo $client_logo_image['width'] ?>" height="<?php echo $client_logo_image['height'] ?>" data-aos="fade-zoom-in" class="client-logo img-fluid" src="<?php echo esc_url($client_logo_image['sizes']['sd']); ?>" alt="<?php echo esc_attr($client_logo_image['alt']); ?>" />
                            <?php endif; ?>
                        <?php if ( $link ) : ?>
                            </a>
                        <?php endif; ?>
                    </div>
                
            <?php endwhile; ?>
            <!-- 3 column split -->
            <!-- <div class="three-col-split"></div> -->

            <!-- 5 column split -->
            <!-- <div class="five-col-split"></div> -->
            <!-- </div> -->
        </main>
    <?php endif; ?>

</section>