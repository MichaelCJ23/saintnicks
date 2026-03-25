<?php $bg_color = get_sub_field('bg_color'); ?>
<?php $intro = get_sub_field('intro'); ?>
<?php $main_description = get_sub_field('main_description'); ?>
<?php $title = get_sub_field('title'); ?>

<section class="project-statistic-counter py-40px py-sm-120px logo <?php if ( $bg_color == 1 ) : ?>bg-black logo-light<?php endif; ?>">
    <?php if($title) : ?>
        <h2 class="heading -heading-2 <?php if ( $bg_color == 1 ) : ?>text-white<?php endif; ?> text-center pb-40px"><?php echo $title; ?></h2>
    <?php endif; ?>
    <?php if ($intro) : ?>
    <div class="container-xl mx-auto pb-60px ">
        <div class="wysiwyg <?php if ( $bg_color == 1 ) : ?>text-white<?php endif; ?> text-center px-40px px-xl-60px">
            <?php echo $intro ?>
        </div>
    </div>
    <?php endif; ?>
    <div class="d-flex flex-wrap flex-lg-nowrap justify-content-center container-xl text-center mx-auto counter">
        <?php if (have_rows('statistic')) : ?>
            <?php while (have_rows('statistic')) : the_row(); ?>

                <?php
                $title = get_sub_field('title');
                $description = get_sub_field('description');
                $start_number = get_sub_field('start_number');
                $end_number = get_sub_field('end_number');
                $unit_of_measurement = get_sub_field('unit_of_measurement');

                // Extract numeric part and non-numeric part more accurately
                // First, remove common non-numeric characters but preserve commas for thousands
                $clean_number = preg_replace('/[^0-9,.]/', '', $end_number);
                
                // Remove commas for the actual number value
                $number = str_replace(',', '', $clean_number);
                
                // Extract prefix (characters before the number)
                $prefix = '';
                $suffix = '';
                
                // Find where the number starts and ends
                if (preg_match('/^([^0-9]*)([0-9,.]*)([^0-9]*)$/', $end_number, $matches)) {
                    $prefix = trim($matches[1]);
                    $suffix = trim($matches[3]);
                }
                
                // Determine if a space is needed before the suffix
                // No space when suffix starts with '%' or '+' (e.g., '%', '% Growth', '+ items')
                $trimmed_suffix = trim($suffix);
                $starts_with_no_space = preg_match('/^[%+]/', $trimmed_suffix) === 1;
                $needs_space_before_suffix = !$starts_with_no_space;
                
                // Combine prefix and suffix, removing extra spaces
                $result = trim($prefix . $suffix);
                ?>

                <div class="content-wrapper px-0 col-6 col-xl">
                    <div class="border-container py-20px py-sm-10px px-40px px-xl-60px">
                        <?php if ($title) : ?>
                            <p class="heading -heading-small fw-400 pb-15px"><?php echo $title; ?></p>
                        <?php endif; ?>

                        <div class="w-100 d-flex justify-content-center">   
                            <p class="heading -heading-xlarge fw-700 p-0 m-0">
                                <?php if ($prefix): ?><span><?php echo $prefix; ?></span><?php endif; ?><span class="statvalue" numx="<?php echo $number; ?>" data-start="<?php echo preg_replace('/[^0-9.-]/', '', $start_number); ?>"><?php echo preg_replace('/[^0-9.-]/', '', $start_number); ?></span><?php if ($suffix): ?><span class="text-capitalize"><?php echo ($needs_space_before_suffix ? ' ' : ''); ?><?php echo $suffix; ?></span><?php endif; ?>
                            </p>
                        </div>
                        
                        <?php if ($description) : ?>
                            <p class="heading -heading-small <?php if ($title) : ?>fw-400 <?php else: ?>fw-400  <?php endif; ?> pt-10px"><?php echo $description; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
    <?php if ($main_description) : ?>
    <div class="container-xl pt-60px ">
        <div class="wysiwyg <?php if ( $bg_color == 1 ) : ?>text-white<?php endif; ?> text-center px-40px px-xl-60px">
            <?php echo $main_description ?>
        </div>
    </div>
    <?php endif; ?>
</section>