<?php if ( have_rows( 'services' ) ) : ?>
    <?php $i = 0; ?>
    <?php while ( have_rows( 'services' ) ) : the_row(); ?>
    <?php $i++; ?>
    <?php $odd_even = ($i % 2 === 0) ? 'even' : 'odd'; ?>
    <?php $page_link = get_sub_field( 'page_link' ); ?>

    <section class="services-preview logo logo-light page-gutter py-60px text-decoration-none trigger <?php if($i === 1): ?> pt-120px mt-sm-0 <?php endif; ?> <?php echo $odd_even; ?>">
        <?php $desktop_image = get_sub_field('desktop_image'); ?>

        <?php $desktop_poster_image = get_sub_field('desktop_poster_image'); ?>
        <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4'); ?>
        <?php $desktop_video_webm = get_sub_field('desktop_video_webm'); ?>
        <?php $left_offset = get_sub_field('left_offset'); ?>

        <div class="media-overlay -preview -services-gradient"></div>
        
        <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
            <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
            <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
        </video>

        <main class="hero-text -services" data-aos="fade-in" data-aos-offset="0">
            <?php $icon = get_sub_field( 'icon' ); ?>
            <?php $icon_width = get_sub_field( 'icon_width' ); ?>
            <?php $default_icon_width = 50; ?>
            <?php $icon_width = $icon_width ? $icon_width : $default_icon_width; ?>

            <!-- <div class="d-block d-sm-none service-icon position-relative pb-30px <?php // the_sub_field('icon') ?>" style="width:<?php // echo $icon_width; ?>px; left: <?php // echo $left_offset ?>px">
                <lottie-player src="<?php // echo get_template_directory_uri() ?>/json/lottie/<?php // the_sub_field('mobile_icon') ?>.json">
                </lottie-player>
            </div> -->

            <!-- <?php // if ( $icon ) : ?>
                <a class="d-none d-sm-block text-decoration-none" href="<?php //'] ); ?>">
                    <figure class="pb-50px m-0">
                        <img width="<?php // echo $icon_width; ?>" src="<?php // echo esc_url( $icon['url'] ); ?>" alt="<?php // echo esc_attr( $icon['alt'] ); ?>" />
                    </figure>
                </a>
            <?php //endif; ?> -->
            <a class="text-decoration-none"  href="<?php echo esc_url( $page_link['url'] ); ?>" target="<?php echo esc_attr( $page_link['target'] ); ?>">
                <h2 class="heading -heading-xlarge fw-700 -unset pb-30px"><?php the_sub_field( 'title' ); ?></h2>
            </a>
            
            <p class="text -unset description pb-30px"><?php the_sub_field( 'description' ); ?></p>
            
            <?php if ( $page_link ) : ?>
                <div class="arrow-link -arrow-orange" data-aos="fade-in" data-aos-offset="0" data-aos-delay="100">
                    <a class="arrow"  href="<?php echo esc_url( $page_link['url'] ); ?>" target="<?php echo esc_attr( $page_link['target'] ); ?>">
                    </a>
                    <a  href="<?php echo esc_url( $page_link['url'] ); ?>" target="<?php echo esc_attr( $page_link['target'] ); ?>" class="LandourText LandourText-light -LandourText-small -unset text-decoration-none fw-normal m-0 p-0"><?php echo esc_html( $page_link['title'] ); ?></a>
                </div>
            <?php endif; ?>

                <!-- <div class="arrow-link" data-aos="fade-in" data-aos-offset="0" data-aos-delay="100">
                    <a class="arrow -white" >
                    </a>
                    <a  href="#" class="heading -heading-small fw-normal m-0 p-0">Case Study lorem ipsum</a>
                </div> -->

        </main>

    </section>
    <?php endwhile; ?>
<?php endif; ?>