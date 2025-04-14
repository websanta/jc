<?php
get_header();
global $wayup_options;
?>

<section class="inner services tabs">
	<div class="wrapper">
		<h2 class="services__title secondary-title">
			<span>
				<?php
				if (!empty($wayup_options['servicearchivetitle1'])) {
					esc_html_e($wayup_options['servicearchivetitle1'], 'wayup');
				}
				?>
			</span>
			<br>
			<?php
			if (!empty($wayup_options['servicearchivetitle2'])) {
				esc_html_e($wayup_options['servicearchivetitle2'], 'wayup');
			}
			?>
		</h2>
		<div class="tabs__wrap">

			<p class="tabs__descr">
				<?php
				if (!empty($wayup_options['servicearchivedesc'])) {
					echo $wayup_options['servicearchivedesc'];
				}
				?>
			</p>
			<!-- Cases titles -->
			<ul class="tabs__caption">
				<?php
				$service_types = get_terms(
					array(
						'taxonomy'   => 'service-type',
						'hide-empty' => false
					)
				);
				$i = 0;
				$active = '';
				foreach ($service_types as $type) {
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
		foreach ($service_types as $category) {
			if ($j == 0) {
				$active = 'active';
			} else {
				$active = '';
			}
		?>
			<div class="tabs__content <?php esc_attr_e($active, 'wayup'); ?>">
				<ul class="services__list">
					<?php
					$args = array(
						'post_type'      => 'service',
						'posts_per_page' => -1,
						'orderby' => 'time',
						'order' => 'ASC',
						'tax_query'      => array(
							array(
								'taxonomy' => 'service-type',
								'field'    => 'slug',
								'terms'    => $category->slug
							)
						)
					);
					$services = new WP_Query($args);
					if ($services->have_posts()) :
						while ($services->have_posts()) : $services->the_post();
							$price = get_metadata('post', get_the_ID(), 'wayup_service_cost', true);
							if (get_metadata('post', get_the_ID(), 'wayup_service_icon', true)) {
								$service_icon_style = get_metadata('post', get_the_ID(), 'wayup_service_icon', true);
							} else {
								$service_icon_style = 'stat';
							}
					?>
							<li class="services__item services__item_<?php esc_attr_e($service_icon_style, 'wayup'); ?>">
								<h3 class="services__heading"><?php the_title(); ?></h3>
								<p class="services__descr"><?php the_excerpt(); ?></p>
								<p class="services__price"><?php echo $wayup_options['servicecurrency'];
																						echo $price; ?></p>
								<a href="<?php the_permalink(); ?>" class="services__order btn">Подробнее</a>
								<div class="services__bg services__bg_<?php esc_attr_e($service_icon_style, 'wayup'); ?>"></div>
							</li>
					<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</ul>
			</div>
		<?php
			$j++;
		}
		?>

	</div>

</section>

<?php
// if (have_posts()) :

// 	while (have_posts()) : the_post();

// 		the_title();

// 	endwhile;

// else :

// 	echo ('Нет услуг');

// endif;
get_footer();
