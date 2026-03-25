<section class="client-carousel w-100">
    <header class="text-center">
        <p class="text"><?php the_sub_field( 'title' ); ?></p>
    </header>
    <?php if ( have_rows( 'logos' ) ) : ?>
        <div class="slick-clients d-flex justify-content-center">
            
            <?php while ( have_rows( 'logos' ) ) : the_row(); ?>
                <?php $logo = get_sub_field( 'logo' ); ?>
                <?php if ( $logo ) : ?>
                    <div class="d-flex py-40px">
                        <div class="client-carousel__wrapper px-40px">
                            <img class="img-fluid" width="269" height="134" src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" />
                        </div>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</section>