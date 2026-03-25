<?php
$sub_title = get_sub_field('sub_title');
$title = get_sub_field('title');
?>

<section class="services-display bg-black py-100px logo logo-light">
    <div class="container-xl">
        <?php if ( $sub_title ) : ?>
            <p class="heading -heading-small text-white pb-30px text-center"><?php echo $sub_title ?></p>
        <?php endif; ?>
        <?php if ( $title ) : ?>
            <h2 class="text -text-medium fw-light p-0 text-white text-center"><?php echo $title ?></h2>
        <?php endif; ?>
            <div class="w-100 d-flex pt-50px flex-wrap justify-content-center justify-content-xl-around">
            <?php if ( have_rows( 'service' ) ) : ?>
				<?php while ( have_rows( 'service' ) ) : the_row(); ?>
                <?php $service_link = get_sub_field('service_link'); ?>
                <a href="<?php echo esc_url($service_link['url']); ?>" target="<?php echo esc_attr($service_link['target']); ?>" class="heading -heading-small fw-normal m-0 p-0 text-decoration-none service-icon">
                <div class="trigger-hover position-relative d-flex flex-column align-items-center pb-50px pb-lg-0px">
                    <div class="">
                        <lottie-player class="seventhLottie" src="<?php echo get_template_directory_uri() ?>/json/lottie/_heading-icons/<?php the_sub_field('animated_icon') ?>.json">
                        </lottie-player>
                    </div>

                    <?php //if ( $service_link ) : 
                    ?>
                    <div class="arrow-link pt-0 w-100 justify-content-center text-center" data-aos="fade-in" data-aos-offset="0" data-aos-delay="100">
                        <p class="heading -heading-small fw-normal m-0 p-0 text-decoration-none"><?php echo esc_html($service_link['title']); ?></p>
                    </div>
                    <?php //endif; 
                    ?>
                </div>
                </a>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        $('.trigger-hover').mouseenter(function() {
            const player = $(this).find('lottie-player');
            // player.setDirection(1);
            player[0].setLooping(true);
            player[0].play();
        });

        $('.trigger-hover').mouseleave(function() {
            const player = $(this).find('lottie-player');
            // player[0].setDirection(-1);
            // player.play();
            // player[0].seek(0);
            player[0].pause();
        });
    });
</script>