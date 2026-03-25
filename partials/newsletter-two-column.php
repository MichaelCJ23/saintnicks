<section class="newsletter-two-column d-flex flex-wrap">
<?php if ( have_rows( 'sign_up_form' ) ) : ?>
				<?php while ( have_rows( 'sign_up_form' ) ) : the_row(); ?>

                <?php
$title = get_sub_field('title');
$terms_conditions = get_sub_field('terms_&_conditions');
?>
    <div class="col-12 col-sm-6 bg-black d-flex justify-content-center py-150px">
        <div class="col-10 col-sm-8 col-lg-6">
        <h2 class="text-white"><?php echo $title; ?></h2>
            <div class="form -dark">
                <?php echo do_shortcode(get_sub_field( 'form_shortcode' )); ?>
            </div>
            <p class="-text-small text-gray pt-20px"><?php echo $terms_conditions; ?></p>
        </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
    <?php if ( have_rows( 'sign_up_information' ) ) : ?>
		<?php while ( have_rows( 'sign_up_information' ) ) : the_row(); ?>
        <?php
        $description = get_sub_field('description');
        ?>
                
    <div class="col-12 col-sm-6 d-flex justify-content-center py-80px py-sm-150px">
        <div class="col-10 col-sm-9">
        <div class="wysiwyg -text-small pb-40px"><?php echo $description; ?></div>
        <div class="d-flex flex-wrap flex-lg-nowrap">
        <?php if ( have_rows( 'info_point' ) ) : ?>
            <?php $count = 0; ?>
            <?php while ( have_rows( 'info_point' ) ) : the_row(); ?>
            <?php $image = get_sub_field('image'); ?>
            <?php $title = get_sub_field('title'); ?>
            <?php $description = get_sub_field('description'); ?>

            <div class="w-100 w-sm-auto flex-grow-1 item">
                <img class="lozad pb-20px" data-src="<?php echo esc_url( $image['sizes']['hd'] ); ?>" alt="">
                <h3 class="pb-10px"><?php echo $title; ?></h3>
                <div class="wysiwyg -text-small"><?php echo $description; ?></div>
            </div>
            <?php $count++; ?>
            <?php if ($count == 1) : ?>
            <span class="col-12 col-sm-auto  px-20px pt-20px"></span>
            <?php endif; ?>
            <?php endwhile; ?>
        <?php endif; ?>
        </div>
    </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
</section>