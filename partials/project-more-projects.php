<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="project-more-projects logo logo-light">

    <?php $prev_post = get_previous_post(); ?>
    <?php $next_post = get_next_post(); ?>

            <?php if ($next_post) : { ?>
                    <?php if (have_rows('projects_flexible_content', $next_post->ID)) : ?>
                        <?php while (have_rows('projects_flexible_content', $next_post->ID)) : the_row(); ?>
                            <?php if (get_row_layout() == 'project_hero') : ?>
                                <?php $desktop_image = get_sub_field('desktop_image', $next_post->ID); ?>
                                <?php $desktop_poster_image = get_sub_field('desktop_poster_image', $next_post->ID); ?>
                                <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4', $next_post->ID); ?>
                                <?php $desktop_video_webm = get_sub_field('desktop_video_webm', $next_post->ID); ?>

                                <a href="<?php echo get_permalink($next_post->ID) ?>" class="prev lozad background text-decoration-none" <?php if (get_sub_field('image_or_video') == 'image') : ?>data-background-image-set="<?php echo esc_url($desktop_image['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w" <?php endif; ?>>

                                    <div class="hero-text background -project">
                                        <!-- <h1 class="heading -heading-small">Project</h1> -->
                                        <h2 class="heading -heading-xlarge fw-700"><?php echo $next_post->post_title; ?></h2>
                                        <p class="heading -heading-xlarge description fw-300 pb-10px"><?php echo get_sub_field('client_slogan', $next_post->ID) ?></h1>
                                        <div class="arrow-link">
                                            <p class="arrow -white -left -disabled" aria-label="See previous project"></p>
                                        </div>
                                    </div>
                                    <?php if (get_sub_field('image_or_video') == 'video') : ?>
                                        <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                                            <source data-src="<?php echo esc_url($desktop_video_m4v['url']); ?>" type="video/mp4">
                                            <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                                        </video>
                                    <?php endif; ?>
                                    </a>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                <?php } ?>
            <?php else : ?>
                <?php if (have_rows('see_all_projects_block', 'option')) : ?>
                    <?php while (have_rows('see_all_projects_block', 'option')) : the_row(); ?>
                        <?php $post_bg_image = get_sub_field('post_bg_image');
                            $focal_point = get_sub_field('focal_point');
                            $focalPointArrary = preg_split("/\,/", $focal_point);
                            $hotspotX = $focalPointArrary[0];
                            $hotspotY = $focalPointArrary[1];
                            $post_link = get_sub_field('post_link', 'option'); 
                        ?>

                        <a href="<?php echo $post_link; ?>" class="prev lozad background text-decoration-none" data-background-image-set="<?php echo esc_url($post_bg_image['url']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w" style="background-position: <?php echo $hotspotX; ?> <?php echo $hotspotY; ?>!important;">
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <div class="hero-text -project background">
                        <?php if (have_rows('see_all_projects_block', 'option')) : ?>
                            <?php while (have_rows('see_all_projects_block', 'option')) : the_row(); ?>
                                <?php $title = get_sub_field('title'); ?>
                                <?php $post_heading = get_sub_field('post_heading'); ?>
                                <?php $post_description = get_sub_field('post_description'); ?>

                                <?php if ($post_heading) : ?>
                                    <h2 class="heading -heading-xlarge fw-700"><?php echo $post_heading; ?></h2>
                                    <?php endif; ?>
                                    <?php if ($post_description) : ?>
                                    <p class="heading -heading-xlarge description fw-300 pb-10px"><?php echo $post_description; ?></p>
                                    <?php endif; ?>
                                    <div class="arrow-link">
                                        <p class="arrow -white -left -disabled" aria-label="See all WORK"></p>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                    </div>
                                    </a>
                    <?php endif; ?>

                    <?php if ($prev_post) : { ?>
            <?php if (have_rows('projects_flexible_content', $prev_post->ID)) : ?>
                <?php while (have_rows('projects_flexible_content', $prev_post->ID)) : the_row(); ?>
                    <?php if (get_row_layout() == 'project_hero') : ?>
                        <?php $desktop_image = get_sub_field('desktop_image', $prev_post->ID); ?>
                        <?php $desktop_poster_image = get_sub_field('desktop_poster_image', $prev_post->ID); ?>
                        <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4', $prev_post->ID); ?>
                        <?php $desktop_video_webm = get_sub_field('desktop_video_webm', $prev_post->ID); ?>
                        <a href="<?php echo get_permalink($prev_post->ID) ?>" class="next lozad background text-decoration-none" <?php if (get_sub_field('image_or_video') == 'image') : ?>data-background-image-set="<?php echo esc_url($desktop_image['sizes']['hd']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w" <?php endif; ?>>
                            <div class="hero-text -next -project background">
                                <!-- <h1 class="heading -heading-small">Project</h1> -->
                                <h2 class="heading -heading-xlarge fw-700"><?php echo $prev_post->post_title; ?></h2>
                                <p class="heading -heading-xlarge description fw-300"><?php echo get_sub_field('client_slogan', $prev_post->ID) ?></p>
                                <div class="arrow-link">
                                    <p class="arrow -white -disabled" aria-label="See next project"></p>
                                </div>
                            </div>
                            <?php if (get_sub_field('image_or_video') == 'video') : ?>
                                <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                                    <source data-src="<?php echo esc_url($desktop_video_m4v['url']); ?>" type="video/mp4">
                                    <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                                </video>
                            <?php endif; ?>
                            </a>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        <?php } ?>
    <?php else : ?>
        <?php if (have_rows('see_all_projects_block', 'option')) : ?>
            <?php while (have_rows('see_all_projects_block', 'option')) : the_row(); ?>
                <?php
                $focal_point = get_sub_field('focal_point');
                $focalPointArrary = preg_split("/\,/", $focal_point);
                $hotspotX = $focalPointArrary[0];
                $hotspotY = $focalPointArrary[1];
                $post_link = get_sub_field('post_link', 'option'); 
                ?>
                <?php $post_bg_image = get_sub_field('post_bg_image'); ?>
                <a href="<?php echo $post_link; ?>" class="next lozad background text-decoration-none" data-background-image-set="<?php echo esc_url($post_bg_image['url']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w" style="background-position: <?php echo $hotspotX; ?> <?php echo $hotspotY; ?>!important;">
                <?php endwhile; ?>
            <?php endif; ?>
            <div class="hero-text -next -project background">
                <?php if (have_rows('see_all_projects_block', 'option')) : ?>
                    <?php while (have_rows('see_all_projects_block', 'option')) : the_row(); ?>
                        <?php $title = get_sub_field('title'); ?>
                        <?php $post_heading = get_sub_field('post_heading'); ?>
                        <?php $post_description = get_sub_field('post_description'); ?>
                        <?php $post_link = get_sub_field('post_link'); ?>

                        <?php if ($post_heading) : ?>
                            <h2 class="heading -heading-xlarge fw-700"><?php echo $post_heading; ?></h2>
                            <?php endif; ?>
                            <?php if ($post_description) : ?>
                            <p class="heading -heading-xlarge description fw-300"><?php echo $post_description; ?></p>
                            <?php endif; ?>
                            <div class="arrow-link">
                                <p class="arrow -white -disabled" aria-label="See all Work"></p>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
            </div>
                            </a>
            <?php endif; ?>
</section>