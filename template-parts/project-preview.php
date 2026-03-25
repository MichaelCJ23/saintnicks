 <?php
  $preview_video = get_field('preview_video');
  $has_preview_video = !empty($preview_video['video_mp4']) || !empty($preview_video['video_webm'] || !empty($preview_video['poster_image']));
?>

<section class="section--project-preview w-100 text-decoration-none d--inline-block">
    <div class="project-preview logo logo-light page-gutter">
        <?php $preview_video = get_field('preview_video'); ?>
        <?php $has_preview_video = !empty($preview_video) && (!empty($preview_video['video_mp4']) || !empty($preview_video['video_webm'])); ?>
        <?php if ($has_preview_video) : ?>
                <?php $poster_image = $preview_video['poster_image']; ?>
                <?php $video_mp4 = $preview_video['video_mp4']; ?>
                <?php $video_webm = $preview_video['video_webm']; ?>
                <?php $client_slogan = $preview_video['client_slogan']; ?>
                
                <div class="media-overlay -preview -projects-gradient"></div>
                
                <main class="d-flex flex-wrap hero-text -project" data-aos="fade-in" data-aos-offset="0">
                    <h2 class="w-100 m-0 p-0px pb-10px">
                        <a href="<?php the_permalink() ?>" class="w-100 heading -heading-xlarge p-0 text-uppercase"><?php the_title(); ?></a>
                    </h2>

                    <p class="text m-0 p-0">
                        <a href="<?php the_permalink() ?>" class="w-100 heading -heading-xlarge description"><?php echo $client_slogan; ?></a>
                    </p>

                    <?php $categories = get_the_terms($post->ID, 'service'); ?>

                    <div class="w-100 py-20px">
                        <p class="heading -heading-small focusitems p-0 m-0" data-aos="fade-in" data-aos-offset="0" data-aos-delay="100">
                            <?php if (!empty($categories)) : ?>
                                <?php foreach ($categories as $index => $category) : ?>
                                    <a href="<?php echo get_term_link($category->slug, 'service') ?>" class="text-uppercase text-decoration-none lh-sm LandourText LandourText-light" aria-label="View project service"><?php echo $category->name; ?></a>
                                    <?php if ($index < count($categories) - 1) : ?>
                                        <span class="color-orange">&nbsp;/&nbsp;</span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </p>
                    </div>
                
                    <a class="button-with-arrow" href="<?php the_permalink() ?>">
                        <div class="arrow -white"></div>
                        <p class="headline">View case study</p>
                    </a>
                </main>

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
            <?php if (have_rows('projects_flexible_content')) : ?>
            <?php while (have_rows('projects_flexible_content')) : the_row(); ?>
                <?php $image_or_video = get_sub_field('image_or_video'); ?>

                <?php $desktop_image = get_sub_field('desktop_image'); ?>

                <?php $desktop_poster_image = get_sub_field('desktop_poster_image'); ?>
                <?php $desktop_video_mp4 = get_sub_field('desktop_video_mp4'); ?>
                <?php $desktop_video_webm = get_sub_field('desktop_video_webm'); ?>

                <?php $mobile_video = get_sub_field('mobile_video'); ?>
                <?php $mobile_poster_image = get_sub_field('mobile_poster_image'); ?>
                <?php $mobile_video_mp4 = get_sub_field('mobile_video_mp4'); ?>
                <?php $mobile_video_webm = get_sub_field('mobile_video_webm'); ?>

                <?php $overlay = get_sub_field('overlay'); ?>

                <?php $client_slogan = get_sub_field('client_slogan'); ?>
                <?php if (get_row_layout() == 'project_hero') : ?>
                    
                    <div class="media-overlay -preview -projects-gradient"></div>
                    <?php if (get_sub_field('image_or_video') == 'image') : ?>
                        <div class="background lozad" data-background-image-set="url('<?php echo esc_url($desktop_image['sizes']['lg']); ?>') 1x, url('<?php echo esc_url($desktop_image['sizes']['lg_retina']); ?>') 2x"></div>
                    <?php endif; ?>
              
                    <main class="d-flex flex-wrap hero-text -project" data-aos="fade-in" data-aos-offset="0">

                        <h2 class="w-100 m-0 p-0px pb-10px">
                            <a href="<?php the_permalink() ?>" class="w-100 heading -heading-xlarge p-0 text-uppercase"><?php the_title(); ?></a>
                        </h2>

                        <p class="text m-0 p-0">
                            <a href="<?php the_permalink() ?>" class="w-100 heading -heading-xlarge description"><?php echo $client_slogan; ?></a>
                        </p>

                        <?php $categories =  get_the_terms($post->ID, 'service'); ?>

                        <div class="w-100 py-20px">
                            <p class="heading -heading-small focusitems p-0 m-0" data-aos="fade-in" data-aos-offset="0" data-aos-delay="100">
                                <?php if (!empty($categories)) : ?>
                                    <?php foreach ($categories as $index => $category) : ?>
                                        <a href="<?php echo get_term_link($category->slug, 'service') ?>" class="text-uppercase text-decoration-none lh-sm LandourText LandourText-light" aria-label="View project service"><?php echo $category->name; ?></a>
                                        <?php if ($index < count($categories) - 1) : ?>
                                            <span class="color-orange">&nbsp;/&nbsp;</span>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    
                        <a class="button-with-arrow" href="<?php the_permalink() ?>">
                            <div class="arrow -white"></div>
                            <p class="headline">View case study</p>
                        </a>
                    
                    </main>

                    <?php if (get_sub_field('image_or_video') == 'video') : ?>
                        <video width="<?php echo $desktop_video_mp4['width'] ?>" height="<?php echo $desktop_video_mp4['height'] ?>" class="video video-desktop lozad<?php if ($mobile_video == 1) : ?> d-none d-md-flex<?php endif; ?>" playsinline autoplay loop muted data-poster="<?php echo esc_url($desktop_poster_image['sizes']['sd']); ?>">
                            <source data-src="<?php echo esc_url($desktop_video_mp4['url']); ?>" type="video/mp4">
                            <source data-src="<?php echo esc_url($desktop_video_webm['url']); ?>" type="video/webm">
                        </video>
                        <?php if ($mobile_video == 1) : ?>
                            <video width="<?php echo $mobile_video_mp4['width'] ?>" height="<?php echo $mobile_video_mp4['height'] ?>" class="video video-mob lozad d-flex d-md-none" playsinline autoplay loop muted data-poster="<?php echo esc_url($mobile_poster_image['sizes']['sd']); ?>">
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
</section>
