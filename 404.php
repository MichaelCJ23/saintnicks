<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package saintnicks
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	/*
 Template Name: 404
*/
	?>
	<?php get_header(); ?>

	<main>
		<?php get_template_part( 'page-404' ); //don't put extension(.php) ?>

	</main>

	<?php get_footer(); ?>

</main><!-- #main -->

<?php
get_footer();
