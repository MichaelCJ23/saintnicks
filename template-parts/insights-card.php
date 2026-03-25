<?php $categories =  get_the_terms($post->ID, 'category'); ?>


<article data-aos="fade-in" data-aos-offset="0" id="post-<?php the_ID(); ?>" class="insights-card">
	<div class="border-top border-black pt-10px -bg-zoom">
		<?php if ( have_rows( 'hero' ) ) : ?>
			<?php while ( have_rows( 'hero' ) ) : the_row(); ?>
				<?php $mobile_image = get_sub_field( 'mobile_image' ); ?>
				<?php if ( $mobile_image ) : ?>
					<a class="w-100 " href="<?php the_permalink(); ?>" target="_self">
						<div class="w-100 bg-image-cover aspect-ratio-box-1-1 lozad" data-background-image-set="<?php echo esc_url( $mobile_image['sizes']['sd']); ?>" role="img" aria-label="<?php echo esc_attr( $mobile_image['alt'] ); ?>"></div>
					</a>
				<?php endif; ?>
			<?php endwhile; ?>
		<?php endif; ?>
		
		<div class="py-20px">
			<ul class="list-unstyled list-inline m-0">
				<?php foreach ( $categories as $category ): ?>
					<li class="list-inline-item m-0 heading -heading-small p-0 ">
						<a class=" fw-300" href="<?php echo get_category_link($category); ?>">
							<span class="text-uppercase"><?php echo $category->name; ?></span>
						</a>
					</li>
					<span class="m-0 px-10px text-orange">/</span>
				<?php endforeach; ?>
				<li class="list-inline-item m-0 heading -heading-small p-0 fw-300">
					<?php echo get_the_date('d-m-y'); ?>
				</li>
				<span class="m-0 px-10px text-orange">/</span>
				

				<?php $read_time = get_field( 'read_time' ); ?>

				<?php if($read_time): ?>
					<li class="list-inline-item m-0 position-relative heading -heading-small p-0 fw-300">
						<?php if($read_time > 1): ?>
							<?php echo $read_time; ?> MINS
						<?php else: ?>
							<?php echo $read_time; ?> MIN
						<?php endif; ?>
					</li>

				<?php endif; ?>
			</ul>
		</div>
		
		<main class="body">
			<a href="<?php the_permalink(); ?>" class="title heading -heading-medium fw-700 -unset text-decoration-none">
				<?php echo the_title(); ?>
			</a>
			<?php $intro = get_field( 'intro', $post->ID ); ?>
			<div class="description">
				<p><?php echo $intro; ?>&#8230;</p>
			</div>
		</main>
	</div>
</article>
