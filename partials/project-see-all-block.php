<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $project_see_all_block = get_sub_field( 'project_see_all_block' ); ?>
<?php $theme = get_sub_field( 'theme' ); ?>

<section class="project-see-all-block <?php if ( $theme == 'dark' ) : ?>bg-darkGray <?php else: ?>bg-lightGray <?php endif; ?> <?php if ( $theme == 'orange' ) : ?> bg-orange <?php endif; ?> logo logo-light page-gutter">
    <a class="arrow-link <?php echo ($theme == 'dark') ? '-white' : '-black'; ?>" href="<?php echo esc_url( $project_see_all_block['url'] ); ?>" target="<?php echo esc_attr( $project_see_all_block['target'] ); ?>" aria-label="See all Work">
        <?php if ( $theme == 'dark' ) : ?>
            <div class="arrow -white pr-15px"></div>
        <?php else: ?>
            <div class="arrow -black pr-15px"></div>
        <?php endif; ?>
        
        <p class="LandourText -LandourText-small LandourText-bold"><?php echo esc_html( $project_see_all_block['title'] ); ?></p>
    </a>
</section>
