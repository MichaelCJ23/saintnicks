<?php
$title = get_sub_field('title');
$cta = get_sub_field('cta');
$has_work = have_rows('work_slider');
$first_client_name = '';
$first_client_slogan = '';
$first_meta_set = false;
?>

<section class="homepage-work bg-black logo logo-light pb-80px text-white">
    <div class="homepage-work__header d-flex align-items-center justify-content-between flex-wrap gap-4">
        <?php if ($title) : ?>
            <h2 class="heading -heading-xxxlarge fw-normal pb-0px -unset"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($cta) : ?>
            <a class="button-with-arrow -white homepage-work__cta flex-shrink-0 text-nowrap" href="<?php echo esc_url($cta['url']); ?>" target="<?php echo esc_attr($cta['target']); ?>">
                <span class="arrow -white"></span>
                <p class="headline"><?php echo esc_html($cta['title']); ?></p>
            </a>
        <?php endif; ?>
    </div>

    <?php if ($has_work) : ?>
        <div class="homepage-work__slider-wrapper">
            <div class="slick-homepage-work homepage-work__slider">
                <?php while (have_rows('work_slider')) : the_row(); ?>
                    <?php
                    $work_post = get_sub_field('work');
                    if (!$work_post) {
                        continue;
                    }
                    $work_post_id = $work_post->ID;
                    $client_name = '';
                    $client_slogan = '';
                    $preview_video = get_field('preview_video', $work_post_id);
                    $has_preview_video = !empty($preview_video) && (!empty($preview_video['video_mp4']) || !empty($preview_video['video_webm']));
                    if (!empty($preview_video['client_name'])) {
                        $client_name = $preview_video['client_name'];
                    }
                    if (!empty($preview_video['client_slogan'])) {
                        $client_slogan = $preview_video['client_slogan'];
                    }
                    $flex_rows = get_field('projects_flexible_content', $work_post_id);
                    if (is_array($flex_rows)) {
                        foreach ($flex_rows as $flex_row) {
                            if (!empty($flex_row['acf_fc_layout']) && $flex_row['acf_fc_layout'] === 'project_hero') {
                                if (!$client_name && !empty($flex_row['client_name'])) {
                                    $client_name = $flex_row['client_name'];
                                }
                                if (!$client_slogan && !empty($flex_row['client_slogan'])) {
                                    $client_slogan = $flex_row['client_slogan'];
                                }
                                break;
                            }
                        }
                    }

                    if (!$first_meta_set) {
                        $first_client_name = $client_name;
                        // debug($first_client_name);
                        $first_client_slogan = $client_slogan;
                        $first_meta_set = true;
                    }
                    ?>

                    <div class="homepage-work__slide" data-client-name="<?php echo esc_attr($client_name); ?>" data-client-slogan="<?php echo esc_attr($client_slogan); ?>">
                        <a class="homepage-work__link d-block text-decoration-none" href="<?php echo esc_url(get_permalink($work_post_id)); ?>" aria-label="<?php echo esc_attr(get_the_title($work_post_id)); ?>">
                            <div class="homepage-work__media">
                                <?php ?>

                                <?php if ($has_preview_video) : ?>
                                    <?php
                                    $poster_image = $preview_video['poster_image'];
                                    $video_mp4 = $preview_video['video_mp4'];
                                    $video_webm = $preview_video['video_webm'];
                                    ?>

                                    <?php if ($video_mp4 || $video_webm) : ?>
                                        <video width="<?php echo $video_mp4 ? $video_mp4['width'] : ''; ?>" height="<?php echo $video_mp4 ? $video_mp4['height'] : ''; ?>" class="video video-desktop lozad" playsinline autoplay loop muted<?php if ($poster_image) : ?> data-poster="<?php echo esc_url($poster_image['sizes']['sd']); ?>"<?php endif; ?>>
                                            <?php if ($video_mp4) : ?>
                                                <source data-src="<?php echo esc_url($video_mp4['url']); ?>" type="video/mp4">
                                            <?php endif; ?>
                                            <?php if ($video_webm) : ?>
                                                <source data-src="<?php echo esc_url($video_webm['url']); ?>" type="video/webm">
                                            <?php endif; ?>
                                        </video>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <?php if (have_rows('projects_flexible_content', $work_post_id)) : ?>
                                        <?php while (have_rows('projects_flexible_content', $work_post_id)) : the_row(); ?>
                                            <?php if (get_row_layout() == 'project_hero') : ?>
                                                <?php
                                                $desktop_image = get_sub_field('desktop_image');
                                                $desktop_poster_image = get_sub_field('desktop_poster_image');
                                                $desktop_video_mp4 = get_sub_field('desktop_video_mp4');
                                                $desktop_video_webm = get_sub_field('desktop_video_webm');

                                                $mobile_video = get_sub_field('mobile_video');
                                                $mobile_poster_image = get_sub_field('mobile_poster_image');
                                                $mobile_video_mp4 = get_sub_field('mobile_video_mp4');
                                                $mobile_video_webm = get_sub_field('mobile_video_webm');

                                                if (!$client_name) {
                                                    $client_name = get_sub_field('client_name');
                                                }
                                                if (!$client_slogan) {
                                                    $client_slogan = get_sub_field('client_slogan');
                                                }
                                                ?>

                                                <?php if (get_sub_field('image_or_video') == 'image' && $desktop_image) : ?>
                                                    <div class="background lozad" data-background-image-set="url('<?php echo esc_url($desktop_image['sizes']['lg']); ?>') 1x, url('<?php echo esc_url($desktop_image['sizes']['lg_retina']); ?>') 2x"></div>
                                                <?php endif; ?>

                                                <?php if (get_sub_field('image_or_video') == 'video') : ?>
                                                    <?php if ($desktop_video_mp4 || $desktop_video_webm) : ?>
                                                        <video width="<?php echo $desktop_video_mp4 ? $desktop_video_mp4['width'] : ''; ?>" height="<?php echo $desktop_video_mp4 ? $desktop_video_mp4['height'] : ''; ?>" class="video video-desktop lozad<?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted<?php if ($desktop_poster_image) : ?> data-poster="<?php echo esc_url($desktop_poster_image['sizes']['sd']); ?>"<?php endif; ?>>
                                                            <?php if ($desktop_video_mp4) : ?>
                                                                <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
                                                            <?php endif; ?>
                                                            <?php if ($desktop_video_webm) : ?>
                                                                <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                                                            <?php endif; ?>
                                                        </video>
                                                    <?php endif; ?>

                                                    <?php if ($mobile_video == 1 && ($mobile_video_mp4 || $mobile_video_webm)) : ?>
                                                        <video width="<?php echo $mobile_video_mp4 ? $mobile_video_mp4['width'] : ''; ?>" height="<?php echo $mobile_video_mp4 ? $mobile_video_mp4['height'] : ''; ?>" class="video video-mob lozad d-flex d-md-none" playsinline autoplay loop muted<?php if ($mobile_poster_image) : ?> data-poster="<?php echo esc_url($mobile_poster_image['sizes']['sd']); ?>"<?php endif; ?>>
                                                            <?php if ($mobile_video_mp4) : ?>
                                                                <source data-src="<?php echo esc_url($mobile_video_mp4['url']); ?>" type="video/mp4">
                                                            <?php endif; ?>
                                                            <?php if ($mobile_video_webm) : ?>
                                                                <source data-src="<?php echo esc_url($mobile_video_webm['url']); ?>" type="video/webm">
                                                            <?php endif; ?>
                                                        </video>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <?php break; ?>
                                            <?php endif; ?>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="homepage-work__footer d-flex align-items-center justify-content-between flex-wrap gap-4 mt-4">
            <div class="homepage-work__meta">
                <?php if ($first_client_name) : ?>
                    <p class="homepage-work__client heading -heading-xlarge text-uppercase m-0 pb-10px"><?php echo esc_html($first_client_name); ?></p>
                <?php endif; ?>
                <?php if ($first_client_slogan) : ?>
                    <p class="homepage-work__slogan text -text-medium m-0"><?php echo esc_html($first_client_slogan); ?></p>
                <?php endif; ?>
            </div>
            <div class="homepage-work__arrows d-flex ms-auto"></div>
        </div>
    <?php endif; ?>
</section>
