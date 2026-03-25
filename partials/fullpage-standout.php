<?php $title = get_sub_field('title'); ?>
<?php $text_block = get_sub_field('text_block'); ?>
<?php $image = get_sub_field('image'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $module_height = get_sub_field('module_height'); ?>

<?php $arrow_link = get_sub_field('arrow_link') ?>
<?php $arrow_link_content = get_sub_field('arrow_link_content') ?>

<?php $background_colour = get_sub_field( 'background_colour' ); ?>

<section class="fullpage-standout<?php if ($module_height == 'eighty_five') : ?> -eighty-five<?php elseif ($module_height == 'fit_content') : ?> -fit-content<?php endif; ?>  logo  <?php if($background_colour == 'lightGrey'): ?>logo-dark -bgLightGrey<?php endif; ?> <?php if($background_colour == 'black'): ?>logo-light -bgBlack <?php endif; ?> <?php if($background_colour == 'white'): ?>logo-dark <?php endif; ?>">
    <div data-aos="fade-in" class="container-xl">
       
        <?php if ($title) : ?>
            <header class="w-100 text-start border-bottom border-2 border-dark pb-20px">
                <p class="heading -heading-xlarge p-0 m-0 text-start">
                    <?php echo $title; ?>
                </p>
            </header>
            <span class="d-flex w-100 pb-40px lh-1"></span>
        <?php endif; ?>

        <?php if ($image) : ?>
            <div class="footer pb-40px">
                <img alt="<?php echo esc_attr( $image['alt'] ); ?>" data-aos="fade-zoom-in" class="image -small lozad" data-src="<?php echo esc_url($image['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($image['sizes']['sd']); ?> 853w" alt="<?php echo esc_attr($image['alt']); ?>" />
            </div>
        <?php endif; ?>

        <?php if ($text_block) : ?>
            <div class="text">
                <?php echo $text_block; ?>
            </div>
        <?php endif; ?>

        

        <?php if ($arrow_link == 1) : ?>
            <div class="d-flex justify-content-start pt-40px">
                <a class="button-with-arrow" href="<?php echo $arrow_link_content['url']; ?>">
                    <span class="arrow"></span>
                    <p href="<?php echo $arrow_link_content['url']; ?>" class="headline"><?php echo $arrow_link_content['title']; ?></p>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if ( get_sub_field( 'divider' ) == 1 ) : ?>
<div class="w-100 page-gutter d-flex justify-content-center">
    <div class="border-top -grey container-med"></div>
</div>
<?php endif; ?>