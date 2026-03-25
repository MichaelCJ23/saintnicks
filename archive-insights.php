<?php 
	$subtitle = get_field('subtitle', 'option');
	$title = get_field('title', 'option');
?>
<?php $logo_colour = get_sub_field('logo_colour'); ?>

<?php get_header(); ?>

<main class="w-100 d-flex justify-content-center logo">
	<div class="page-gutter">
		<header data-aos="fade-in" class="text-center pb-30px pt-120px pt-sm-80px pt-xl-100px">
			<?php // if($subtitle): ?>
				<!-- <h1  class="heading -heading-small fw-300 lh-sm"><?php // echo $subtitle; ?></h1> -->
			<?php // endif; ?>

			<?php if($title): ?>
				<h2 class="textFit px-15px w-100 heading -heading-large -unset fw-400"><?php echo $title; ?></h2>
			<?php endif; ?>

			<nav class="w-100 d-flex justify-content-start px-15px pt-30px">
				<ul class="list-inline m-0 d-flex flex-wrap align-content-center">
					<li class="list-inline-item m-0">
						<a href="/insights-category/competitive-insights/" class="text-uppercase heading -heading-small text-decoration-underline small lh-1 fw-300">INSIGHT</a>
					</li>
					<span class="align-self-center text-uppercase heading -heading-small text-decoration-none small lh-1 px-5px text-orange">/</span>
					<li class="list-inline-item m-0">
						<a href="/insights-category/opinion/" class="text-uppercase heading -heading-small text-decoration-underline small lh-1 m-0 p-0 fw-300">OPINION</a>
					</li>
					<span class="align-self-center text-uppercase heading -heading-small text-decoration-none small lh-1 px-5px text-orange">/</span>
					<li class="list-inline-item m-0">
						<a href="/insights-category/setting-trends/" class="text-uppercase heading -heading-small text-decoration-underline small lh-1 fw-300">TREND</a>
					</li>
					<span class="align-self-center text-uppercase heading -heading-small text-decoration-none small lh-1 px-5px text-orange	">/</span>
					<li class="list-inline-item m-0">
						<a href="/insights-category/agency-news/" class="text-uppercase heading -heading-small text-decoration-underline small lh-1 fw-300">NEWS</a>
					</li>
				</ul>
			</nav>
		</header>
		<?php if ( have_posts() ) : ?>
			<main id="articles" class="w-100 d-flex flex-wrap pb-60px pb-md-80px">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php include(locate_template('/template-parts/insights-card.php')); ?>
				<?php endwhile; ?>

				<?php include(locate_template('/partials/loader.php')); ?>
				
			</main>
		<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif;?>

	</div>

	<?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>
</main>	

<?php get_footer(); ?>


