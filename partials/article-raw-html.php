<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="article-raw-html logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
    <div class="columns">
    <?php echo get_sub_field( 'raw_html' )?>
        <figcaption>
            <?php echo get_sub_field( 'caption' ); ?>
        </figcaption>
    </div>
</section>