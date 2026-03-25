<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="location-map logo container-xl">

    <?php if (have_rows('map_item')) : ?>
        <?php $count = 1; ?>
        <?php while (have_rows('map_item')) : the_row(); ?>
            <?php $office_name = get_sub_field('office_name'); ?>
            <?php $office_address = get_sub_field('office_address'); ?>
            <?php $directions_link_url = get_sub_field('directions_link_url'); ?>
            <?php
            $location = get_sub_field('location_co-ordinates');
            ?>
            <div class="map-item container-map">
                <div id="map<?php echo $count; ?>" class="map map-coordinates-<?php echo $count; ?>" data-lat-<?php echo $count; ?>="<?php echo $location['lat'] ?>" data-lng-<?php echo $count; ?>="<?php echo $location['lng'] ?>"></div>
                <div class="info">
                    <?php if ($office_name) : ?>
                        <p class="fw-bold"><?php echo $office_name; ?></p>
                    <?php endif; ?>
                    <?php if ($office_address) : ?>
                        <?php echo $office_address; ?>
                    <?php endif; ?>
                    <?php if ($directions_link_url) : ?>
                        <div class="arrow-link">
                            <a class="arrow -dark-grey" aria-label="Directions to saintnicks" target="_blank" href="<?php echo $directions_link_url['url'] ?>">
                            </a>
                            <a class="heading -heading-small fw-normal" target="_blank" href="<?php echo $directions_link_url['url'] ?>"><?php echo $directions_link_url['title'] ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php $count++; ?>
        <?php endwhile; ?>
    <?php endif; ?>
</section>