<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package saintnicks
 */

?>

	<?php include(locate_template('/partials/site-footer.php')); ?>

</div><!-- #page -->

<?php wp_footer(); ?>

<!-- metricool -->
<script>function loadScript(a){var b=document.getElementsByTagName("head")[0],c=document.createElement("script");c.type="text/javascript",c.src="https://tracker.metricool.com/resources/be.js",c.onreadystatechange=a,c.onload=a,b.appendChild(c)}loadScript(function(){beTracker.t({hash:"962a6de6e531af8f5ee3be8cc2a7bcdc"})});</script>

</body>
</html>
