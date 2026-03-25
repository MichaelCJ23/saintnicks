<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $oembedsRepeater = get_sub_field('oembeds'); ?>
<?php $alignment = get_sub_field( 'alignment' ); ?>

<?php $max_width = get_sub_field( 'max_width' ); ?>

<?php if ( have_rows( 'oembeds' ) ) : ?>
    
    <?php $count = count( $oembedsRepeater ); ?>

    <section data-aos="fade-up" class="project-oembed logo page-gutter<?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
        <div class="d-flex flex-wrap justify-content-center <?php if ($max_width == 0 ) : ?>container-med<?php else : ?>w-100<?php endif; ?> mx-auto" <?php if ($max_width == 1 ) : ?>style="max-width: 1300px;"<?php endif; ?>>

            <?php while ( have_rows( 'oembeds' ) ) : the_row(); ?>
                 
                <?php $oembed = get_sub_field( 'oembed' ); ?>
                <?php $caption = get_sub_field( 'caption' ); ?>

                <?php
if ($oembed) {
    $embed_html = wp_oembed_get($oembed);

    if (strpos($embed_html, 'youtube') !== false) {
        $embed_type = 'YouTube';
    } elseif (strpos($embed_html, 'tiktok') !== false) {
        $embed_type = 'TikTok';
    } elseif (strpos($embed_html, 'vimeo') !== false) {
        $embed_type = 'Vimeo';
    } else {
        $embed_type = 'Unknown';
    }
} ?>

                <?php debug($oembed); ?>

                <figure class="text-center <?php if($count > 1): ?>col-12 col-md-5 px-10px<?php else : ?>col-12<?php endif ?>">
                    <div class="iframe-container" width="323" height="736">
                        <?php
                            // Load value.
                            $oembed  = get_sub_field('oembed');

                            // Use preg_match to find iframe src.
                            preg_match('/src="(.+?)"/', $oembed, $matches);
                            $src = $matches[1];

                            // Add extra parameters to src and replace HTML.
                            $params = array(
                                'controls'  => 1,
                                'hd'        => 1,
                                'autohide'  => 1
                            );
                            $new_src = add_query_arg($params, $src);
                            $oembed = str_replace($src, $new_src, $oembed);

                            // Add extra attributes to iframe HTML.
                            $attributes = 'class="lozad" frameborder="0"';
                            $oembed = preg_replace('~<iframe[^>]*\K(?=src)~i','data-',$oembed);
                            $oembed = str_replace('></iframe>', ' ' . $attributes . '></iframe>', $oembed);

                            // Display customized HTML.
                            echo $oembed;
                            $count++;
                        ?>
                    </div>
                    <?php if($caption): ?>
                        <figcaption><?php echo $caption; ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endwhile; ?>
        </div>
    </section>
<?php endif; ?>



