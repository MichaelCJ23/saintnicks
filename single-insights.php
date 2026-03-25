<?php get_header(); ?>

	<?php include(locate_template('/partials/newsletter-sign-up.php')); ?>

	<?php if ( have_rows( 'hero' ) ) : ?>
		<?php while ( have_rows( 'hero' ) ) : the_row(); ?>
			<?php include(locate_template('/partials/article-hero.php')); ?>
		<?php endwhile; ?>
	<?php endif; ?>
	
	<?php if ( have_rows( 'insights_flexible_content' ) ): ?>
		<article class="">

			<?php while ( have_rows( 'insights_flexible_content' ) ) : the_row(); ?>
				<?php if ( get_row_layout() == 'article_intro' ) : ?>
					<?php include(locate_template('/partials/article-intro.php')); ?>
				<?php elseif ( get_row_layout() == 'article_horizontal_line' ) : ?>
					<?php include(locate_template('/partials/article-horizontal-line.php')); ?>
				<?php elseif ( get_row_layout() == 'article_wysiwyg' ) : ?>
					<?php include(locate_template('/partials/article-wysiwyg.php')); ?>
				<?php elseif ( get_row_layout() == 'article_full_width_image' ) : ?>
					<?php include(locate_template('/partials/article-full-width-image.php')); ?>
				<?php elseif ( get_row_layout() == 'article_background_image_with_text' ) : ?>
					<?php include(locate_template('/partials/article-background-image-with-text.php')); ?>
				<?php elseif ( get_row_layout() == 'article_oembed' ) : ?>
					<?php include(locate_template('/partials/article-oembed.php')); ?>
				<?php elseif ( get_row_layout() == 'article_two_column' ) : ?>
					<?php include(locate_template('/partials/article-two-column.php')); ?>
				<?php elseif ( get_row_layout() == 'article_raw_html' ) : ?>
					<?php include(locate_template('/partials/article-raw-html.php')); ?>
				<?php elseif ( get_row_layout() == 'article_caption' ) : ?>
					<?php include(locate_template('/partials/article-caption.php')); ?>
				<?php elseif ( get_row_layout() == 'pdf_download_form' ) : ?>
					<!-- PDF DOWNLOAD TBC -->
					<?php include(locate_template('/partials/PDF-download-form.php')); ?>
				<?php elseif ( get_row_layout() == 'image_grid' ) : ?>
					<?php include(locate_template('/partials/article-image-grid.php')); ?>
				<?php elseif ( get_row_layout() == 'trend_report_-_hosted' ) : ?>
					<?php include(locate_template('/partials/trend-report-hosted.php')); ?>
				<?php endif; ?>
			<?php endwhile; ?>
			
		</article>
	<?php else: ?>
		<?php // No layouts found ?>
	<?php endif; ?>

	<?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>
	<?php include(locate_template('/partials/article-more-insights.php')); ?>
	<?php include(locate_template('/partials/article-social-share.php')); ?>

<?php get_footer(); ?>
