<?php $logo_colour = get_sub_field('logo_colour'); ?>
<?php $oembedsRepeater = get_sub_field('oembeds'); ?>
<?php $alignment = get_sub_field( 'alignment' ); ?>

<?php $embed_width = get_sub_field( 'embed_width' ); ?>

<?php if ( have_rows( 'oembeds' ) ) : ?>
    
    <?php $count = count( $oembedsRepeater ); ?>

    <section data-aos="fade-up" class="article-oembed logo <?php if ( $logo_colour == 1 ) : ?>logo-light<?php endif; ?>">
        <div class="d-flex flex-wrap justify-content-center <?php if ( $embed_width == 1) : ?>columns <?php else : ?>w-100 <?php endif; ?>">

            <?php while ( have_rows( 'oembeds' ) ) : the_row(); ?>
                 
                <?php $oembed = trim(get_sub_field( 'oembed' )); ?>
                <?php $caption = get_sub_field( 'caption' ); ?>

                <?php $oembed_url = get_sub_field( 'oembed', false, false ); ?>
                
                <?php
                // Check if we have a valid URL in the field
                if ($oembed_url) {
                    if (strpos($oembed_url, 'youtube.com') !== false || strpos($oembed_url, 'youtu.be') !== false) {
                        $embed_type = '-youtube-embed';
                    } elseif (strpos($oembed_url, 'tiktok.com') !== false) {
                        $embed_type = '-tiktok-embed';
                    } elseif (strpos($oembed_url, 'vimeo.com') !== false) {
                        $embed_type = '-vimeo-embed';
                    } else {
                        $embed_type = '-unknown';
                    }
                }
                ?>

                <figure class="text-center <?php if($count > 1): ?>col-10 col-md-5 px-10px<?php else : ?>col-10 col-lg-8 <?php endif ?>">
                    <div class="iframe-container <?php echo $embed_type; ?>" width="323" height="736">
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



