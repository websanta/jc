<?php
get_header();
global $wayup_options;
?>

<section class="inner events">
	<div class="wrapper">
		<div class="news">
			<h2 class="news__title secondary-title">
				<span><?php esc_html_e($wayup_options['newstitle1'], 'wayup'); ?></span>
				<br><?php esc_html_e($wayup_options['newstitle2'], 'wayup'); ?>
			</h2>

			<?php
			if (get_query_var('paged')) {
				$paged = get_query_var('paged');
			} elseif (get_query_var('page')) { // 'page' is used instead of 'paged' on Static Front Page
				$paged = get_query_var('page');
			} else {
				$paged = 1;
			}

			$args = array(
				'post_type' => 'news',
				// 'posts_per_page' => $wayup_options['newspostsperpage'],
				'paged' => $paged,
			);
			$the_query = new WP_Query($args);

			if ($the_query->have_posts()) :
				while ($the_query->have_posts()) : $the_query->the_post(); ?>

					<article class="news__item">
						<div class="news__wrap">
							<div class="news__img blue-noise">
								<?php the_post_thumbnail(get_the_ID(), 'news-thumb'); ?>
								<ul class="tags-list">
									<?php
									$news_categories = wp_get_post_terms(get_the_ID(), 'news-category');
									foreach ($news_categories as $category) {
									?>
										<li><a href="<?php echo get_term_link($category); ?>"><?php esc_html_e($category->name, 'wayup'); ?></a></li>
									<?php
									}
									?>
								</ul>
							</div>
							<div class="news__side">
								<div class="add-time">
									<svg width="13" height="13">
										<use xlink:href="#time" />
									</svg>
									<p class="add-time__date"><?php echo get_the_date(); ?></p>
								</div>
								<div class="rate"></div>
								<div class="share">
									<p class="share__title">
										<svg width="15" height="15">
											<use xlink:href="#link" />
										</svg>
										Поделиться:
									</p>
									<ul class="social">
										<li class="social__item">
											<span>Vk</span>
											<a data-social="vkontakte" onclick="window.open(this.href, 'Share on VK', 'width=600,height=300'); return false" class="social__icon social__icon_vk" href="<?php echo wayup_get_share('vk', get_the_permalink(), get_the_title()); ?>">
												<svg width="21" height="18">
													<use xlink:href="#vk" />
												</svg>
											</a>
										</li>
										<li class="social__item">
											<span>Fb</span>
											<a data-social="facebook" onclick="window.open(this.href, 'Share on Facebook', 'width=600,height=300'); return false" class="social__icon social__icon_fb" href="<?php echo wayup_get_share('fb', get_the_permalink(), get_the_title()); ?>">
												<svg width="14" height="17">
													<use xlink:href="#facebook" />
												</svg>
											</a>
										</li>
										<li class="social__item">
											<span>Tw</span>
											<a data-social="twitter" onclick="window.open(this.href, 'Share on Twitter', 'width=600,height=300'); return false" class="social__icon social__icon_tw" href="<?php echo wayup_get_share('twi', get_the_permalink(), get_the_title()); ?>">
												<svg width="18" height="15">
													<use xlink:href="#twitter" />
												</svg>
											</a>
										</li>
									</ul>
								</div>
								<a href="<?php the_permalink(); ?>" class="news__link link-more">
									Читать больше
									<svg width="18" height="20">
										<use xlink:href="#nav-right" />
									</svg>
								</a>
							</div>
						</div>
						<h5 class="news__heading"><?php the_title(); ?></h5>
						<p class="news__text"><?php the_excerpt(); ?></p>
					</article>

			<?php
				endwhile;
			else :
				echo '<div>Нет новостей</div>';
			endif;
			wp_reset_postdata();
			?>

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

		</div>

		<?php get_sidebar(); ?>
	</div>
</section>

<?php
get_footer();
