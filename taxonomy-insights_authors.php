<?php get_header(); ?>

<?php include(locate_template('/template-parts/newsletter-sign-up-modal.php')); ?>

<?php
	// Define taxonomy prefix eg category
	// Use term for all taxonomies
	$taxonomy_prefix = 'insights_authors';

	// Define term ID
	// Replace NULL with ID of term to be queried eg '123'
	$term_id = get_queried_object()->term_id;

	// Example: Get the term ID in a term archive template
	// $term_id = get_queried_object_id();

	// Define prefixed term ID
	$term_id_prefixed = $taxonomy_prefix .'_'. $term_id;
?>

<?php $profile_pic = get_field( 'profile_pic', $term_id_prefixed ); ?>

<main class="insights-authors-heading w-100 d-flex justify-content-center <?php if ( $logo_colour == 'white' ) : ?>logo-light<?php endif; ?>">
	<div class="col-10">
		
	<?php $term = get_queried_object();  ?>
	<?php $logo_colour = get_sub_field('logo_colour'); ?>

		<section data-aos="fade-in" class=" py-120px py-sm-60px py-md-80px py-xl-100px d-flex justify-content-center logo">
			<div class=" col-12 col-md-10 col-xl-8">

				<header class="w-100 text-center pb-40px">
					<a class="text-uppercase m-0 heading -heading-small pb-30px d-block" href="/insights/">See All Insights</a>
				</header>

				<main class="d-flex flex-wrap align-items-center justify-content-center" data-aos="fade-in">
					<?php if ( $profile_pic ) : ?>
					<div data-aos="fade-in" data-aos-duration="1000" width="<?php echo $profile_pic['width'] ?>" height="<?php echo $profile_pic['height'] ?>"  class="lozad" data-background-image="<?php echo esc_url( $profile_pic['url'] ); ?>" aria-label="<?php echo esc_attr( $profile_pic['alt'] ); ?>" style="width:120px; height: 120px; background-size: cover; background-position: center; border-radius: 50%;">
					</div>
					<?php endif; ?>

					<div class=" text-left pl-20px" data-aos="fade-in" data-aos-duration="1000" data-aos-delay="400">
						<header class="pb-10px">
							<p class="heading -heading-small -unset ">Written by</p>
						</header>
						<main class="d-flex pb-10px">
							<h1 class="heading -heading-medium -unset fw-light m-0 p-0">
								<strong class="fw-bold"><?php echo $term->name; ?></strong>&nbsp;/&nbsp;<?php the_field( 'job_title', $term_id_prefixed ); ?>
							</h1>
						</main>
						
						<?php $linkedin = get_field( 'linkedin', $term_id_prefixed ); ?>
						<?php if ( $linkedin ) : ?>

							<footer>
								<a class="socialLink -link-small" href="<?php echo esc_url( $linkedin['url'] ); ?>"  target="<?php echo esc_attr( $linkedin['target'] ); ?>"><?php echo esc_html( $linkedin['title'] ); ?></a>
							</footer>
						<?php endif; ?>
						
					</div>
				</main>

			</div>
		</section>
        
		
		<?php if (have_posts()): query_posts($query_string.'&posts_per_page=-1') ?>
			<main id="articles" class="w-100 d-flex flex-wrap pb-60px pb-md-80px">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php include(locate_template('/template-parts/insights-card.php')); ?>
				<?php endwhile; ?>
			</main>
		<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif;?>

	</div>
</main>	

<?php get_footer(); ?>