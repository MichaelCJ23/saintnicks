<?php $image_block_1 = get_sub_field('image_block_1'); ?>
<?php $title_block_1 = get_sub_field('title_block_1') ?>
<?php $body_copy_block_1 = get_sub_field('body_copy_block_1') ?>
<?php $subhead_block_1 = get_sub_field('subhead_block_1') ?>

<?php $image_block_2 = get_sub_field('image_block_2'); ?>
<?php $title_block_2 = get_sub_field('title_block_2') ?>
<?php $body_copy_block_2 = get_sub_field('body_copy_block_2') ?>
<?php $subhead_block_2 = get_sub_field('subhead_block_2') ?>

<?php $image_block_3 = get_sub_field('image_block_3'); ?>
<?php $title_block_3 = get_sub_field('title_block_3') ?>
<?php $body_copy_block_3 = get_sub_field('body_copy_block_3') ?>
<?php $subhead_block_3 = get_sub_field('subhead_block_3') ?>

<section class="careers-staggered-block">
    <div class="careers-container">
        <div data-aos="fade-in" class="item content-1">
            <p class="heading -heading-small"><?php echo $title_block_1 ?></p>
            <div class="description">
                <?php echo $body_copy_block_1 ?>
            </div>
            <p class="benefits"><?php echo $subhead_block_1 ?></p>
        </div>
        <div data-aos="fade-in" class="item content-2 -end">
            <img alt="<?php echo esc_attr( $image_block_1['alt'] ); ?>" width="<?php echo $image_block_1['width'] ?>" height="<?php echo $image_block_1['height'] ?>" class="lozad rellax" data-rellax-speed="2" data-rellax-xs-speed="0" data-src="<?php echo esc_url($image_block_1['url']); ?>" data-srcset="<?php echo esc_url($image_block_1['url']); ?> 853w, <?php echo esc_url($image_block_1['url']); ?> 1280w, <?php echo esc_url($image_block_1['url']); ?> 1920w" alt="">
        </div>
        <div data-aos="fade-in" class="item content-3 -start">
            <img alt="<?php echo esc_attr( $image_block_2['alt'] ); ?>" width="<?php echo $image_block_2['width'] ?>" height="<?php echo $image_block_2['height'] ?>" class="lozad rellax" data-rellax-speed="1" data-rellax-xs-speed="0" data-src="<?php echo esc_url($image_block_2['url']); ?>" data-srcset="<?php echo esc_url($image_block_2['url']); ?> 853w, <?php echo esc_url($image_block_2['url']); ?> 1280w, <?php echo esc_url($image_block_2['url']); ?> 1920w" alt="">
        </div>
        <div data-aos="fade-in" class="item content-4">
            <p class="heading -heading-small"><?php echo $title_block_2 ?></p>
            <div class="description">
                <?php echo $body_copy_block_2 ?>
            </div>
            <p class="benefits"><?php echo $subhead_block_2 ?></p>
        </div>
        <div data-aos="fade-in" class="item content-5 -center">
            <img alt="<?php echo esc_attr( $image_block_3['alt'] ); ?>" width="<?php echo $image_block_3['width'] ?>" height="<?php echo $image_block_3['height'] ?>" class="lozad rellax" data-rellax-speed="-1" data-rellax-xs-speed="0" data-src="<?php echo esc_url($image_block_3['url']); ?>" data-srcset="<?php echo esc_url($image_block_3['url']); ?> 853w, <?php echo esc_url($image_block_3['url']); ?> 1280w, <?php echo esc_url($image_block_3['url']); ?> 1920w" alt="">
        </div>
        <div data-aos="fade-in" class="item content-6">
            <p class="heading -heading-small"><?php echo $title_block_3 ?></p>
            <div class="description">
                <?php echo $body_copy_block_3 ?>
            </div>
            <p class="benefits"><?php echo $subhead_block_3 ?></p>
        </div>
    </div>
</section>