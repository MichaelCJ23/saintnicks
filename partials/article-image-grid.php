<!-- <section clas="w-100 d-flex justify-content-center  " data-aos="fade-in" data-aos-offset="0">
    <div class="col-12 col-sm-11 col-lg-8 d-flex flex-wrap justify-content-center row-cols-2 mx-auto pb-40px">
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid lozad" data-src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid lozad" data-src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid" src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid" src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
    </div>
</section> -->

<!-- <section clas="w-100 d-flex justify-content-center " data-aos="fade-in" data-aos-offset="0">
    <div class="col-12 col-sm-11 col-lg-8 d-flex flex-wrap justify-content-center row-cols-2 row-cols-lg-4 mx-auto pb-40px">
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid lozad" data-src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid lozad" data-src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid lozad" data-src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
        <div class="col px-5px pb-10px">
            <img class="w-100 img-fluid lozad" data-src="https://dummyimage.com/600x600/b7b7b7/000000" alt="">
        </div>
    </div>
</section> -->

<?php $desktop_columns = get_sub_field( 'desktop_columns' ); ?>
<?php $alignment = get_sub_field( 'alignment' ); ?>

<?php if ( have_rows( 'image_grid' ) ) : ?>
    <section class="article-image-grid w-100 d-flex justify-content-center logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>" data-aos="fade-up" data-aos-offset="0">
        <div class="col-10 col-sm-10 col-lg-8 d-flex flex-wrap <?php if ( $alignment == 'left' ) : ?>justify-content-start <?php elseif ( $alignment == 'center' ) : ?>justify-content-center <?php elseif ( $alignment == 'right' ) : ?>justify-content-end <?php endif; ?>row-cols-sm-<?php echo $desktop_columns; ?> row-cols-1  mx-auto pb-40px">

            <?php while ( have_rows( 'image_grid' ) ) : the_row(); ?>
                <?php $image = get_sub_field( 'image' ); ?>
                <?php $caption = get_sub_field( 'caption' ); ?>
                <?php if ( $image ) : ?>
                    <div class="images col pb-30px pb-sm-30px">
                        <img alt="<?php echo esc_attr( $image['alt'] ); ?>" width="<?php echo $image['width'] ?>" height="<?php echo $image['height'] ?>" class="w-100 img-fluid lozad" data-src="<?php echo esc_url( $image['sizes']['sd'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
                        <?php if($caption): ?>
                        <figcaption><?php echo $caption; ?></figcaption>
                    <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endwhile; ?>

        </div>
    </section>
<?php else : ?>
    <?php // No rows found ?>
<?php endif; ?>