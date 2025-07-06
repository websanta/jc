<?php
get_header();
?>

<section class="inner features tabs">
	<div class="wrapper">
		<h2 class="cases__title secondary-title"><span>Наши</span><br>кейсы</h2>
		<div class="tabs__wrap">
			<p class="tabs__descr">Кейсы – это описание конкретной ситуации или случая в определённой сфере юридической практики. Вы можете ознакомиться с конкретными ситуациями, с которыми сталкивались юристы компании JC</p>
			<ul class="tabs__caption">
				<?php
				$case_types = get_terms(
					array(
						'taxonomy'   => 'feature-type',
						'hide-empty' => false
					)
				);
				$i = 0;
				$active = '';
				foreach ($case_types as $type) {
					if ($i == 0) {
						$active = 'active';
					} else {
						$active = '';
					}
					echo '
					<li class="' . $active . '">' . $type->name . '</li>
					';
					$i++;
				}
				?>
			</ul>
		</div>
		<?php
		$j = 0;
		$active = '';
		foreach ($case_types as $category) {
			if ($j == 0) {
				$active = 'active';
			} else {
				$active = '';
			}
		?>
			<div class="tabs__content <?php esc_attr_e($active, 'wayup'); ?>">
				<?php
				$args = array(
					'post_type'      => 'feature',
					'posts_per_page' => 5,
					'orderby' => 'time',
					'order' => 'ASC',
					'tax_query'      => array(
						array(
							'taxonomy' => 'feature-type',
							'field'    => 'slug',
							'terms'    => $category->slug
						)
					)
				);
				$cases_query = new WP_Query($args);
				if ($cases_query->have_posts()) :
					while ($cases_query->have_posts()) : $cases_query->the_post();
				?>
						<div class="cases__item">
							<div class="cases__block">
								<h3 class="cases__heading"><?php the_title(); ?></h3>
								<a href="<?php the_permalink(); ?>" class="cases__link link-more">
									Читать больше
									<svg width="18" height="20">
										<use xlink:href="#nav-right" />
									</svg>
								</a>
							</div>
							<div class="cases__img">
								<?php the_post_thumbnail(); ?>
							</div>
						</div>
				<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		<?php
			$j++;
		}
		?>

	</div>
</section>

<!-- if (have_posts()) :

	while (have_posts()) : the_post();

		the_title();


	endwhile;

else :

	echo ('Нет кейсов');

endif; -->

<?php
get_footer();
