<?php
get_header();
global $wayup_options;
?>

<section class="inner clients">
	<div class="wrapper">
		<h2 class="clients__title secondary-title"><span><?php esc_html_e($wayup_options['testylabel1'], 'wayup'); ?></span><br><?php esc_html_e($wayup_options['testylabel2'], 'wayup'); ?></h2>

		<?php
		if (get_query_var('paged')) {
			$paged = get_query_var('paged');
		} elseif (get_query_var('page')) { // 'page' is used instead of 'paged' on Static Front Page
			$paged = get_query_var('page');
		} else {
			$paged = 1;
		}

		// $paged = (get_query_var('paged')) ? absint(get_query_var('paged')) : 1;

		$args = array(
			// 'posts_per_page' => $wayup_options['testimonial_posts'],
			// 'posts_per_archive_page' => 5,
			'post_type' => 'testimonials',
			'paged' => $paged,
		);

		$the_query = new WP_Query($args);
		if ($the_query->have_posts()) :
			while ($the_query->have_posts()) : $the_query->the_post(); ?>

				<div class="clients__box">
					<div class="clients__photo">
						<div class="clients__img">
							<?php the_post_thumbnail(get_the_ID(), 'testimonial-thumb'); ?>
						</div>
						<?php
						// Метабокс, созданный вручную
						// $fb = get_metadata('post', get_the_ID(), 'wayup_social_link', true);

						// Метабокс, созданный плагином ACF
						$fb = get_field('acf_social_link');
						?>
						<?php if (!empty($fb)) { ?>
							<a href="<?php echo esc_url($fb, 'wayup'); ?>" class="clients__link">
								<svg width="14" height="17">
									<use xlink:href="#facebook" />
								</svg>
							</a>
						<?php } ?>
					</div>
					<div class="clients__say">
						<p class="clients__name"><?php the_title(); ?></p>
						<div class="clients__text">
							<?php the_content(); ?>
						</div>
					</div>
					<?php
					// Метабокс, созданный вручную
					// $date = get_metadata('post', get_the_ID(), 'wayup_testy_date', true);

					// Метабокс, созданный плагином ACF
					$date = get_field('acf_testimonial_date');
					?>
					<?php if (!empty($date)) { ?>
						<div class="add-time">
							<svg width="13" height="13">
								<use xlink:href="#time" />
							</svg>
							<p class="add-time__date"><?php esc_html_e($date, 'wayup'); ?></p>
						</div>
					<?php } ?>
				</div>

			<?php endwhile; ?>
			<?php if ($the_query->max_num_pages > 1) { ?>
				<nav class="pagination">
					<div class="nav-links">
						<?php
						// Вывод левой стрелки для первой страницы пагинации
						if (get_query_var('paged') == 0) { ?>
							<span class="prev page-numbers"></span>
						<?php } ?>
						<?php
						$big = 999999999;
						echo paginate_links(array(
							'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
							'format'    => '?paged=%#%',
							'current'   => max(1, get_query_var('paged')),
							'total'     => $the_query->max_num_pages,
							'prev_text' => '',
							'next_text' => '',
						)); ?>
						<?php
						// Вывод правой стрелки для последней страницы пагинации
						if (get_query_var('paged') == $the_query->max_num_pages) { ?>
							<span class="next page-numbers"></span>
						<?php } ?>
					</div>
				</nav>
			<?php } ?>
		<?php
		else :
			echo '<div>Нет отзывов</div>';
		endif;
		wp_reset_postdata();
		?>

		<div class="clients__form-block">
			<div class="log clients__form review-form">
				<?php
				echo do_shortcode($wayup_options['testimonial_form_shortcode']);
				?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
