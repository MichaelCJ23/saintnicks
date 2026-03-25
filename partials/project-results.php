<?php $title = get_sub_field('title'); ?>
<?php $body_copy = get_sub_field('body_copy'); ?>
<?php $quotee_name = get_sub_field('quotee_name'); ?>
<?php $quotee_company = get_sub_field('quotee_company'); ?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php $fit_content = get_sub_field('fit_content'); ?>

<section class="project-results logo <?php if ( $fit_content == 1) : ?> -fit-content<?php endif; ?>">
    <div class="result container-xl d-flex flex-wrap justify-content-center" data-aos="fade-in">
        <div class="col-12 col-lg-8 px-0">
            <?php if ($title) : ?>
                <p class="heading -heading-small fw-normal"><?php echo $title; ?></p>
            <?php endif; ?>
            <div class="statement pb-15px">
                <?php echo $body_copy; ?>
            </div>
            <?php if ($quotee_name) : ?>
                <p class="fw-bold pb-5px"><?php echo $quotee_name; ?></p>
            <?php endif; ?>
            <?php if ($quotee_company) : ?>
                <p class="<?php if (!$quotee_name) : ?>fw-bold<?php endif; ?>"><?php echo $quotee_company; ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>