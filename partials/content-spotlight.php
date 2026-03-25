<?php 
// Fetch fields
$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
$primary_link = get_sub_field('primary_link');
$secondary_link = get_sub_field('secondary_link');
$description = get_sub_field('description');

// New custom fields
$column_layout = get_sub_field('column_layout'); // 'one' or 'two' — default two
// New custom fields for background video
$video_mp4 = get_sub_field('background_video_mp4');
$video_webm = get_sub_field('background_video_webm');
$video_poster = get_sub_field('background_video_poster');
$has_video = $video_mp4 || $video_webm;

// Determine column classes
if ($column_layout === 'one') {
    // Single column but still col-6
    $left_col = 'col-12 col-lg-7';
    $right_col = 'd-none'; // Hide second column
} else {
    $left_col = 'col-12 col-lg-5';
    $right_col = 'col-12 col-lg-7 wysiwyg LandourText';
}
?>

<section class="content-spotlight bg-black pb-60px pb-md-80px position-relative <?php echo $has_video ? 'has-bg-video' : ''; ?>">

    <?php if ($has_video) : ?>
    <video class="lozad bg-video" autoplay muted loop playsinline poster="<?php echo $video_poster['url']; ?>">
        <?php if ($video_mp4) : ?>
            <source data-src="<?php echo $video_mp4['url']; ?>" type="video/mp4">
        <?php endif; ?>
        <?php if ($video_webm) : ?>
            <source data-src="<?php echo $video_webm['url']; ?>" type="video/webm">
        <?php endif; ?>
    </video>
    <?php endif; ?>

    <div class="container-xl">
        <div class="row gx-0 gx-md-5 align-items-start">

            <div class="<?php echo $left_col; ?>" data-aos="fade-in">
                <h2 class="heading -heading-xxxlarge fw-600 pb-40px <?php the_sub_field('title_color'); ?>"><?php echo $title; ?></h2>

                <?php if ($column_layout == 'one') : ?>
                    <h3 class="heading text-normal fw-600 pb-40px "><?php echo $subtitle; ?></h3>
                    <div class="wysiwyg pb-20px" data-aos="fade-in">
                        <?php echo $description; ?>
                    </div>
                <?php endif; ?>

                <ul class="perks pb-30px">
                    <?php while (have_rows('perks')) : the_row(); ?>
                        <li data-aos="fade-in" class="text mb-3"><?php the_sub_field('perk'); ?></li>
                    <?php endwhile; ?>
                </ul>

                <div class="d-flex flex-wrap pb-30px pb-lg-0px" style="gap: 20px;">
                    <?php if ($primary_link) : ?>
                        <div class="d-flex justify-content-start">
                            <a class="button-with-arrow" href="<?php echo $primary_link['url']; ?>" data-aos="fade-in">
                                <span class="arrow"></span>
                                <p class="headline"><?php echo $primary_link['title']; ?></p>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ($secondary_link) : ?>
                        <div class="d-flex justify-content-start">
                            <a class="button-with-arrow" href="<?php echo $secondary_link['url']; ?>" data-aos="fade-in">
                                <span class="arrow"></span>
                                <p class="headline"><?php echo $secondary_link['title']; ?></p>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($column_layout !== 'one') : ?>
                <h3 class="heading text-normal fw-600 pb-40px "><?php echo $subtitle; ?></h3>
                <div class="<?php echo $right_col; ?>" data-aos="fade-in">
                    <?php echo $description; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<style>
    .has-bg-video {
        padding-top: 60px;
        overflow: hidden;
        margin-bottom: 60px;
    }
</style>