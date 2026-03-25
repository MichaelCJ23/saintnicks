<?php get_header(); ?>

	<?php include(locate_template('/partials/newsletter-sign-up.php')); ?>

    <?php if (have_rows('insights_flexible_content')) : ?>
		<article class="py-120px">
			<?php while (have_rows('insights_flexible_content')) : the_row(); ?>
				<?php if (get_row_layout() == 'article_wysiwyg') : ?>
					<?php include(locate_template('/partials/article-wysiwyg.php')); ?>
				<?php endif; ?>
			<?php endwhile; ?>
		</article>
	<?php else : ?>
		<?php // No layouts found 
        ?>
	<?php endif; ?>

	<?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>

<?php get_footer(); ?>
