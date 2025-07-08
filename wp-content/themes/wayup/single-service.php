<?php
get_header();
global $wayup_options;
?>

<!-- Service -->
<section class="inner service">
	<div class="wrapper">

		<?php while (have_posts()) : the_post(); ?>
			<?php
			$price = get_metadata('post', get_the_ID(), 'wayup_service_cost', true);
			?>
			<div class="inner__content">
				<h2 class="inner__title inner-title"><span><?php the_title(); ?></h2>
				<div class="inner__img blue-noise">
					<?php echo get_the_post_thumbnail(get_the_ID(), 'full') ?>
					<p class="inner__short"><?php echo wayup_get_attachment(get_post_thumbnail_id(get_the_ID()))['description']; ?></p>
					<span class="inner__price"><?php esc_html_e($wayup_options['servicecurrency'], 'wayup');
																			esc_html_e($price, 'wayup'); ?></span>
				</div>
				<div class="inner__text">
					<?php the_content(); ?>
					<a href="<?php echo home_url('/') . 'order/?price=' . $price . '&title=' . get_the_title() . '&content=' . get_the_content(); ?>" class="inner__btn btn">Заказать</a>
				</div>
			</div>

		<?php endwhile; ?>

		<!-- Slider -->
		<div class="cases">
			<h4 class="cases__cap">
				<?php
				if (!empty($wayup_options['caseslabel'])) {
					esc_html_e($wayup_options['caseslabel']);
				} else {
					esc_html_e('See our last cases');
				}
				?>
			</h4>
			<div class="cases__slider">
				<?php
				$args = array(
					'post_type'      => 'feature',
					'posts_per_page' => 4,
				);
				$cases = new WP_Query($args);
				if ($cases->have_posts()) :
					while ($cases->have_posts()) : $cases->the_post();
				?>
						<div class="cases__slide">
							<div class="cases__item">
								<div class="cases__block">
									<h3 class="cases__heading"><?php the_title(); ?></h3>
									<a href="<?php the_permalink(); ?>" class="cases__link link-more">
										<?php esc_html_e('Read more', 'wayup'); ?>
										<svg width="18" height="20">
											<use xlink:href="#nav-right" />
										</svg>
									</a>
								</div>
								<div class="cases__img">
									<?php echo get_the_post_thumbnail(get_the_ID(), 'feature-thumb'); ?>
								</div>
							</div>
						</div>
				<?php
					endwhile;
				else :
					echo '<div>Нет кейсов в базе</div>';
				endif;
				wp_reset_postdata();
				?>
			</div>
		</div>

	</div>
</section><!-- End slider -->

<?php
get_footer();
