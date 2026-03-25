<?php $services = get_sub_field('services'); ?>

<section class="project-showcase logo logo-light">
    <div class="row g-0">
        <?php foreach ($services as $service_post) { ?>
            <?php $service = $service_post['service']; ?>
             <?php
                $preview_video = get_field('preview_video', $service->ID);
                $has_preview_video = !empty($preview_video['video_mp4']) || !empty($preview_video['video_webm'] || !empty($preview_video['poster_image']));
            ?>

            <div class="project-showcase__wrapper col-12 col-md-4 lozad">
                <div class="project-showcase__overlay">
                    <div class="project-showcase__information p-40px w-100">
                        <?php if (have_rows('projects_flexible_content', $service->ID)) : ?>
                            <?php while (have_rows('projects_flexible_content', $service->ID)) : the_row(); ?>
                                <?php if (get_row_layout() == 'project_hero') : ?>
                                <?php $client_name = get_sub_field('client_name'); ?>
                                <?php $client_slogan = get_sub_field('client_slogan'); ?>

                                <div class="pb-20px">
                                    <h1 class="heading -heading-xlarge -unset text-white pb-10px"><?php echo $client_name; ?></h1>
                                    <p class="text -text-small text-white"><?php echo $client_slogan; ?></p>
                                </div>
                                <?php endif; ?>
                            <?php endwhile;?>
                        <?php endif; ?>
                        <div class="d-flex justify-content-start">
                            <a class="button-with-arrow" href="<?php the_permalink($service->ID) ?>">
                                <span class="arrow -white"></span>
                                <p class="text-white headline">Read More</p>
                            </a>
                        </div>
                    </div>
                </div>
                <?php if ($has_preview_video) : ?>
                    <?php $poster_image = $preview_video['poster_image']; ?>
                    <?php $video_mp4 = $preview_video['video_mp4']; ?>
                    <?php $video_webm = $preview_video['video_webm']; ?>
                    <?php $client_slogan = $preview_video['client_slogan']; ?>
                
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
                    <?php if (have_rows('projects_flexible_content', $service->ID)) : ?>
                        <?php while (have_rows('projects_flexible_content', $service->ID)) : the_row(); ?>
                            <?php if (get_row_layout() == 'project_hero') : ?>
                                <?php $desktop_poster_image = get_sub_field('desktop_poster_image'); ?>
                                <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4'); ?>
                                <?php $desktop_video_webm = get_sub_field('desktop_video_webm'); ?>

                                <?php $desktop_image = get_sub_field('desktop_image'); ?>

                                <?php if (get_sub_field('image_or_video') == 'image') : ?><div class="background lozad" data-background-image-set="<?php echo esc_url($desktop_image['sizes']['fhd']); ?>" data-srcset="<?php echo esc_url($desktop_image['sizes']['sd']); ?> 853w, <?php echo esc_url($desktop_image['sizes']['hd']); ?> 1280w, <?php echo esc_url($desktop_image['sizes']['fhd']); ?> 1920w"></div><?php endif; ?>
                                <?php if (get_sub_field('image_or_video') == 'video') : ?>
                                    <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad<?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['hd']); ?>">
                                        <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
                                        <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                                    </video>
                                    <?php if ($mobile_video == 1) : ?>
                                        <video width="<?php echo $mobile_video_mp4['width'] ?>" height="<?php echo $mobile_video_mp4['height'] ?>" class="video video-mob lozad d-flex d-md-none" playsinline autoplay loop muted data-poster="<?php echo esc_url($mobile_poster_image['sizes']['hd']); ?>">
                                            <source data-src="<?php echo esc_url($mobile_video_mp4['url']); ?>" type="video/mp4">
                                            <source data-src="<?php echo esc_url($mobile_video_webm['url']); ?>" type="video/webm">
                                        </video>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php } ?>
    </div>
    <div class="p-40px bg-orange">
        <a class="arrow-link -black text-decoration-none" href="/work/?service=brand" target="_self" aria-label="See all Work">
            <div class="arrow -black pr-15px"></div>
            
            <p class="LandourText -LandourText-small LandourText-bold">See our work</p>
        </a>
    </div>
</section>