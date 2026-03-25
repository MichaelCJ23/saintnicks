<?php $title = get_sub_field('title'); ?>
<?php $primary_link = get_sub_field('primary_link'); ?>
<?php $secondary_link = get_sub_field('secondary_link'); ?>
<?php $description = get_sub_field('description'); ?>

<section class="content-spotlight py-60px py-md-100px">
    <div class="container-xl">
        <div class="row">
            <div class="col-12 col-lg-5" data-aos="fade-in">
                <h2 class="heading -heading-xxxlarge"><?php echo $title ?></h2>
                <div class="d-flex flex-wrap pb-30px pb-lg-0px" style="gap: 20px;">
                <?php if ($primary_link) : ?>
                    <div class="d-flex justify-content-start">
                        <a class="button-with-arrow" href="<?php echo $primary_link['url']; ?>">
                            <span class="arrow"></span>
                            <p href="<?php echo $primary_link['url']; ?>" class="headline"><?php echo $primary_link['title']; ?></p>
                        </a>
                    </div>
                <?php endif; ?>
                <?php if ($secondary_link) : ?>
                    <div class="d-flex justify-content-start">
                        <a class="button-with-arrow" href="<?php echo $secondary_link['url']; ?>">
                            <span class="arrow"></span>
                            <p href="<?php echo $secondary_link['url']; ?>" class="headline"><?php echo $secondary_link['title']; ?></p>
                        </a>
                    </div>
                <?php endif; ?>
                </div>
            </div>
            <div class="col-12 col-lg-7 wysiwyg text -text-medium" data-aos="fade-in">
                <?php the_sub_field('description'); ?>
            </div>
        </div>
    </div>
</section>