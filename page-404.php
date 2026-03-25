<?php
/*
 Template Name: 404
*/
?>
<?php get_header(); ?>

<main>
    <?php $three_d_model_link = get_sub_field('3d_model_link'); ?>

    <section id="3dmodel" class="three-d-model position-relative logo logo-light">
        <iframe id="v3d-container" src="https://v3d.net/vi8"></iframe>
        <div class="info-container position-absolute text-center">
            <div>
                <p class="heading -heading-small text-white text-center">Looks like you've gone a little further than expected</p>
            </div>

            <a class="text-white" href="<?php echo get_home_url(); ?>">Return to safety</a>
        </div>

    </section>

    <script src="https://saintnicks2022/wp-content/themes/saintnicks/node_modules/verge3d/build/v3d.js"></script>
    <script>

    </script>
</main>

<?php get_footer(); ?>

<style>
    body {
        background-color: #000000;
    }
</style>