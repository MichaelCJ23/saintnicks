<?php get_header(); ?>

<?php
global $post;
?>

<section class="restricted-content">
    <div id="form-container">
        <!-- Contact Form 7 shortcode -->
        <div class="vh-100 d-flex justify-content-center align-items-center text-center page-gutter">
            <div class="form">
                <?php echo do_shortcode('[contact-form-7 id="2fd6e51" title="ISP Email Collection"]'); ?>
            </div>
        </div>
    </div>

    <div id="hidden-content-placeholder" data-post-id="<?php echo esc_attr(get_the_ID()); ?>">
    <!-- This will be dynamically populated after form submission -->
        <div id="loaderContainer" class="vh-100 d-flex justify-content-center align-items-center">
            <?php include(locate_template('/partials/loader.php')); ?>
        </div>
    </div>

</section>

<?php get_footer(); ?>

<style>
    .restricted-content {
        position: relative;
    }

    .restricted-content #form-container {
        background-color: #ff5c27;
        position: absolute; 
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 1;
        height: 100vh;
    }

    #hidden-content-placeholder {
        opacity: 1;
    }
</style>