<?php
$background_image = get_sub_field('background_image');
$focal_point = get_sub_field('focal_point');
$title = get_sub_field('title');
$link = get_sub_field('link');

$background_position = 'center center';
if ($focal_point) {
    $focal_point_array = preg_split("/\,/", $focal_point);
    if (count($focal_point_array) >= 2) {
        $background_position = trim($focal_point_array[0]) . ' ' . trim($focal_point_array[1]);
    }
}

$background_1x = '';
$background_2x = '';
if ($background_image) {
    $background_1x = $background_image['sizes']['fhd'] ?? $background_image['url'];
    $background_2x = $background_image['sizes']['fhd'] ?? $background_1x;
}
?>

<section
    class="contact-promo lozad py-100px page-gutter"
    <?php if ($background_1x) : ?>
        data-background-image-set="<?php echo esc_url($background_image['url']); ?> 1x, <?php echo esc_url($background_image['url']); ?> 2x"
    <?php endif; ?>
    style="background-position: <?php echo esc_attr($background_position); ?>;"
>
    <div class="contact-promo__content mx-auto text-center">
        <?php if ($title) : ?>
            <h2 class="heading -heading-xxxlarge text-white"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($link) : ?>
            <div class="">
                <a class="button-fish" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target']); ?>">
                    <span class="button-fish__label"><?php echo esc_html($link['title']); ?></span>
                    <span class="button-fish__icon" aria-hidden="true"></span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
