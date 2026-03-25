<?php
$subtitle = get_field('subtitle', 'option');
$title = get_field('title', 'option');
?>

<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="project-preview-hero logo ">
	<?php if (have_rows('project_page_hero', 'option')) : ?>
		<?php while (have_rows('project_page_hero', 'option')) : the_row(); ?>
			<header data-aos="fade-in" class="content">
				<?php if (get_sub_field('subtitle')) : ?>
					<h3 class="heading -heading-small fw-300 lh-sm"><?php the_sub_field('subtitle'); ?></h3>
				<?php endif; ?>

				<?php if (get_sub_field('title')) : ?>
					<h1 class="text -text-medium fw-light p-0"><?php the_sub_field('title'); ?></h1>
				<?php endif; ?>

				<nav class="w-100 d-none d-md-flex justify-content-center <?php echo (get_sub_field('subtitle') || get_sub_field('title')) ? 'pt-30px' : ''; ?>">
					<ul class="list-inline m-0 d-flex flex-wrap align-content-center justify-content-center">
						<li class="list-inline-item m-0">
							<a data-category="" href="<?php echo get_home_url(); ?>/work" class="service-filter text-uppercase heading -heading-small small lh-1  fw-300 active ">ALL WORK</a>
						</li>
						<span class="align-self-center text-uppercase heading -heading-small text-decoration-none small lh-1 px-5px text-orange">/</span>
						<li class="list-inline-item m-0">
							<a data-category="brand" href="<?php echo get_home_url(); ?>/work?service=brand" class="service-filter text-uppercase heading -heading-small small lh-1 m-0 p-0 fw-300">BRANDING</a>
						</li>
						<span class="align-self-center text-uppercase heading -heading-small text-decoration-none small lh-1 px-5px text-orange">/</span>
						<li class="list-inline-item m-0">
							<a data-category="campaigns-comms" href="<?php echo get_home_url(); ?>/work?service=campaigns-comms" class="service-filter text-uppercase heading -heading-small small lh-1 fw-300">CAMPAIGN & COMMS</a>
						</li>
						<span class="align-self-center text-uppercase heading -heading-small text-decoration-none small lh-1 px-5px text-orange">/</span>
						<li class="list-inline-item m-0">
							<a data-category="digital" href="<?php echo get_home_url(); ?>/work?service=digital" class="service-filter text-uppercase heading -heading-small small lh-1 fw-300">DIGITAL</a>
						</li>
						<span class="align-self-center text-uppercase heading -heading-small text-decoration-none small lh-1 px-5px text-orange">/</span>
						<li class="list-inline-item m-0">
							<a data-category="business" href="<?php echo get_home_url(); ?>/work?service=business" class="service-filter text-uppercase heading -heading-small small lh-1 fw-300">BUSINESS</a>
						</li>
						
					</ul>
				</nav>

			</header>
		<?php endwhile; ?>
	<?php endif; ?>
</section>