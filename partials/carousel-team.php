<?php $title = get_sub_field('title'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $rows = get_sub_field('team'); ?>

<section class="w-100 carousel-team page-gutter logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
    <div data-aos="fade-in">
        <?php if ($title) : ?>
            <header class="header pb-40px text-center">
                <h4 class="heading -heading-xlarge -unset -cooper fw-400 p-0 "><?php echo $title; ?></h4>
            </header>
        <?php endif; ?>
        <div class="w-100 d-inline-block">

            <div class="carousel carousel-pics">
                <div class="slick-team-video">
                <?php if ($rows) : ?>
                    <?php foreach ($rows as $row) { ?>
                        <?php $team_member = $row['team_member']; ?>
                        <?php $post_id = $team_member->ID; ?>
                        <?php $profile_image = get_field('profile_image', $post_id); ?>
                        <?php $video_mp4 = get_field('video_mp4', $post_id); ?>
                        <?php $video_webm = get_field('video_webm', $post_id); ?>
                        <div class="carousel-item">
                            <video width="<?php echo $video_mp4['width'] ?>" height="<?php echo $video_mp4['height'] ?>" preload="metadata" class="client-video lozad" playsinline loop muted data-poster="<?php echo esc_url($profile_image['url']); ?>" alt="<?php echo esc_attr($profile_image['alt']); ?>" >
                            <source data-src="<?php echo esc_url($video_mp4['url']); ?>">
                            </video>
                        </div>
                    <?php } ?>
                <?php else : ?>
                    <?php $queryTeamCarousel = new WP_Query( [
                        'post_type'      => 'team',
                        'nopaging'       => true,
                        'posts_per_page' => '-1',
                        'orderby'        => 'rand',
                        'publish' => true,
                    ] ); ?>
                    <?php if ( $queryTeamCarousel->have_posts() ) : ?>
                        <?php while ( $queryTeamCarousel->have_posts() ) : $queryTeamCarousel->the_post(); ?>

                        <?php $post_id = get_the_ID(); ?>

                        <?php $profile_image = get_field('profile_image', $post_id); ?>
                        <?php $video_mp4 = get_field('video_mp4', $post_id); ?>
                        <?php $video_webm = get_field('video_webm', $post_id); ?>

                        <div class="carousel-item">
                            <video width="<?php echo $video_mp4['width'] ?>" height="<?php echo $video_mp4['height'] ?>" preload="metadata" class="client-video lozad" playsinline loop muted data-poster="<?php echo esc_url($profile_image['url']); ?>" alt="<?php echo esc_attr($profile_image['alt']); ?>" >
                            <source data-src="<?php echo esc_url($video_mp4['url']); ?>">
                            </video>
                        </div>
                        
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                <?php endif; ?>
                </div> 
            </div>

            <?php if ($rows): ?>   
                <main class="carousel">
                    <div class="slick-team-info">

                        <?php foreach ($rows as $row) { ?>
                            <?php $team_member = $row['team_member']; ?>
                            <?php $post_id = $team_member->ID; ?>
                            <?php $name = get_field('name', $post_id); ?>
                            <?php $role = get_field('role', $post_id); ?>
                            <?php $linkedin_url = get_field('linkedin_profile', $post_id); ?>
                

                            <div class="carousel-item">
                                <?php if ($name) : ?>
                                    <p class="employeeName text-orange"><?php echo $name; ?></p>
                                <?php endif; ?>
                                <?php if ($role) : ?>
                                    <p class="job-role text"><?php echo $role; ?></p>
                                <?php endif; ?>
                                <?php if ($linkedin_url) : ?>
                                    <a href="<?php echo $linkedin_url; ?>" target="_blank" class="socialLink LandourText -LandourText-smal LandourText-light fw-normal" aria-label="saintnicks social" target="_blank">LinkedIn</a>
                                <?php endif; ?>
                            </div>
                        <?php 
                            }
                        ?>

                    </div>
                </main>
            <?php else : ?>
                <main class="carousel">
                    <div class="slick-team-info">
                        
                        <?php if ( $queryTeamCarousel->have_posts() ) : ?>
                            <?php while ( $queryTeamCarousel->have_posts() ) : $queryTeamCarousel->the_post(); ?>

                            <?php $post_id = get_the_ID(); ?>

                            <?php $name = get_field('name', $post_id); ?>
                            <?php $role = get_field('role', $post_id); ?>
                            <?php $linkedin_url = get_field('linkedin_profile', $post_id); ?>

                            <?php // debug($linkedin_url); ?>

                            <div class="carousel-item">
                                <?php if ($name) : ?>
                                    <p class="employeeName text-orange"><?php echo $name; ?></p>
                                <?php endif; ?>
                                <?php if ($role) : ?>
                                    <p class="job-role"><?php echo $role; ?></p>
                                <?php endif; ?>
                                <?php if ($linkedin_url) : ?>
                                    <a href="<?php echo $linkedin_url; ?>" target="_blank" class="socialLink LandourText -LandourText-smal LandourText-light fw-normal" aria-label="saintnicks social" target="_blank">LinkedIn</a>
                                <?php endif; ?>
                            </div>
                            
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>

                    </div>
                </main>
            <?php endif; ?>
        </div>

    
        <?php $link = get_sub_field( 'link' ); ?>

        <?php if ($link) : ?>
        <div class="pt-40px d-flex justify-content-start">
            <a class="button-with-arrow " href="<?php echo $link['url']; ?>">
                <span class="arrow"></span>
                <p href="<?php echo $link['url']; ?>" class="headline"><?php echo $link['title']; ?></p>
            </a>
        </div>
        <?php endif; ?>

    </div>
</section>