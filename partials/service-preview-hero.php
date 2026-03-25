<?php
$term = get_queried_object();
$title = get_field('title', 'option');
?>

<?php $logo_colour = get_sub_field('logo_colour'); ?>

<section class="service-preview-hero logo">
			<header data-aos="fade-in" class="content">
				<?php $hero_icon = get_field('hero_icon', $term_id_prefixed) ?>
				<?php if($hero_icon): ?>
				<div class="lottie-animation mx-auto <?php the_sub_field('hero_icon') ?>">
					<lottie-player id="heroIcon" src="<?php echo get_template_directory_uri() ?>/json/lottie/_heading-icons/<?php the_field('hero_icon', $term_id_prefixed)?>.json"></lottie-player>
				</div>
				<?php endif; ?>
				
				<?php // if ($subtitle) : ?>
					<!-- <h2 class="heading -heading-small fw-light"><?php // the_field( 'subtitle', $term_id_prefixed ); ?></h2> -->
				<?php // endif; ?>

				<?php // if ($title) : ?>
					<!-- <h1 class="heading -heading-large -unset fw-light pb-60px">
						<?php // echo $term->name; ?>
					</h1> -->
				<?php //endif; ?>

				<?php if ($subtitle) : ?>
					<h1 class="heading -heading-large -unset fw-600 pb-60px">
						<?php the_field( 'subtitle', $term_id_prefixed ); ?>
					</h1>
				<?php endif; ?>

				<div class="text pt-60px border-top -grey">
					<?php echo $term->description ?>
				</div>

			</header>
</section>