<?php

/**
 * Template name: Шаблон: Главная
 */
get_header();
global $wayup_options;
?>

<!-- Help -->
<section class="help">
	<div class="wrapper">
		<div class="help__block">
			<h2 class="help__title secondary-title"><span>Кому мы</span> помогаем</h2>
			<p class="help__descr">Мы фокусируемся на юридических вопросах, актуальных для успешного современного бизнеса</p>
			<a href="contacts.html#callback" class="help__btn btn popup-link">Получить консультацию</a>
		</div>
		<ul class="help__list">
			<li class="help__item">
				<div class="help__icon help__icon_rocket"></div>
				<h4 class="help__heading">Стартапам</h4>
				<p class="help__par">Когда вы будете готовы вывести свой стартап на новый уровень, мы можем оказать вам юридические&nbsp;услуги, чтобы<br>помочь вам расти</p>
			</li>
			<li class="help__item">
				<div class="help__icon help__icon_monitor"></div>
				<h4 class="help__heading">Фрилансеру</h4>
				<p class="help__par">Начать независимый бизнес проще, чем когда-либо. Неважно подрабатываете вы или работаете самостоятельно, мы можем помочь вам сделать все правильно</p>
			</li>
			<li class="help__item">
				<div class="help__icon help__icon_brain"></div>
				<h4 class="help__heading">Малому бизнесу</h4>
				<p class="help__par">Мы поможем направить ваш бизнес в правильном направлении. Окажем услуги в области договорного, трудового права, недвижимости и многое другое </p>
			</li>
		</ul>
	</div>
</section><!-- End help -->

<!-- Choice -->
<section class="choice">
	<div class="wrapper">
		<div class="choice__wrap">
			<h2 class="choice__title secondary-title"><span>Почему мы –</span><br>правильный выбор для вас</h2>
			<div class="choice__descr">
				<p>JC - это юридическая фирма с полным спектром услуг, специализирующаяся на стартапах, фрилансерах и малом бизнесе.</p>
				<p>Мы придерживаемся принципа, что первоклассный юрисконсульт должен быть доступен для компаний всех размеров, у нас инновационный подход к традиционной культуре юридической фирмы.</p>
				<p>Будь то новое бизнес-предприятие, инвестиционный раунд, стратегическое партнерство или сложный корпоративный спор, <span>мы здесь, чтобы помочь вам построить и поддержать свою мечту.</span></p>
			</div>
			<a href="about.html" class="choice__btn noise">
				Читать больше о компании
				<svg width="18" height="20">
					<use xlink:href="#nav-right" />
				</svg>
			</a>
		</div>
	</div>
</section><!-- End choice -->

<!-- Connect -->
<section class="connect">
	<div class="connect__decor"></div>
	<div class="wrapper">
		<div class="connect__wrap">
			<h3 class="connect__title">Свяжитесь с нами, чтобы узнать, как&nbsp;мы можем помочь вашему бизнесу</h3>
			<a href="contacts.html#callback" class="connect__btn btn-white popup-link">Связаться с нами</a>
		</div>
		<div class="connect__img"></div>
	</div>
</section><!-- End connect -->

<!-- Cases -->
<section class="cases tabs">
	<div class="wrapper">
		<h2 class="cases__title secondary-title"><span>Наши</span><br>кейсы</h2>
		<div class="tabs__wrap">
			<p class="tabs__descr">Кейсы – это описание конкретной ситуации или случая в определённой сфере юридической практики. Вы можете ознакомиться с конкретными ситуациями, с которыми сталкивались юристы компании JC</p>
			<!-- Cases titles -->
			<ul class="tabs__caption">
				<?php
				$case_types = get_terms(
					array(
						'taxonomy'   => 'feature-type',
						// 'orderby' => 'time',
						// 'order' => 'ASC',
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
			<!-- Cases content one-->
			<div class="tabs__content <?php esc_attr_e($active, 'wayup'); ?>">
				<?php
				$args = array(
					'post_type'      => 'feature',
					'posts_per_page' => -1,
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
				<!-- <div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Вывод денег через текущие платежи</h3>
					<a href="case.html" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case2.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Урегулирование налогового спора</h3>
					<a href="case.html" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case3.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Представление интересов компании PPD</h3>
					<a href="case.html" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case4.jpg" alt="Изображение">
				</div>
			</div> -->
			</div><!-- End cases content one-->
		<?php
			$j++;
		}
		?>


		<!-- <div class="tabs__content">
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Представление интересов компании PPD</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case4.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Вывод денег через текущие платежи</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case2.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Взыскание задолженности с дебитора</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case1.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Урегулирование налогового спора</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case3.jpg" alt="Изображение">
				</div>
			</div>
		</div>

		<div class="tabs__content">
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Вывод денег через текущие платежи</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case2.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Взыскание задолженности с дебитора</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case1.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Представление интересов компании PPD</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case4.jpg" alt="Изображение">
				</div>
			</div>
			<div class="cases__item">
				<div class="cases__block">
					<h3 class="cases__heading">Урегулирование налогового спора</h3>
					<a href="#" class="cases__link link-more">
						Читать больше
						<svg width="18" height="20">
							<use xlink:href="#nav-right" />
						</svg>
					</a>
				</div>
				<div class="cases__img">
					<img src="img/case3.jpg" alt="Изображение">
				</div>
			</div>
		</div> -->

		<a href="#" class="cases__more link-more">
			Показать больше кейсов
			<svg width="18" height="20">
				<use xlink:href="#nav-right" />
			</svg>
		</a>

	</div>

</section><!-- End cases -->

<!-- Clients -->
<section class="clients">
	<div class="wrapper">
		<h2 class="clients__title secondary-title"><span>За нас говорят</span><br>наши клиенты</h2>
		<div class="сlients__slider">

			<?php
			$args = array(
				'post_type' => 'testimonials',
				'posts_per_page' => -1
			);

			$testimonials_query = new WP_Query($args);
			if ($testimonials_query->have_posts()) :
				while ($testimonials_query->have_posts()) : $testimonials_query->the_post();
			?>

					<div class="clients__slide">
						<div class="clients__box">
							<div class="clients__photo">
								<div class="clients__img">
									<?php the_post_thumbnail(get_the_ID(), 'testimonial-thumb'); ?>
								</div>
								<?php $fb = get_field('acf_social_link'); ?>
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
							<?php $date = get_field('acf_testimonial_date'); ?>
							<?php if (!empty($date)) { ?>
								<div class="add-time">
									<svg width="13" height="13">
										<use xlink:href="#time" />
									</svg>
									<p class="add-time__date"><?php esc_html_e($date, 'wayup'); ?></p>
								</div>
							<?php } ?>
						</div>
					</div>

			<?php endwhile;
			else :
				echo '<div>Нет отзывов</div>';
			endif;
			wp_reset_postdata();
			?>

		</div>
	</div>
</section><!-- End clients -->

<!-- Services -->
<section class="services">
	<div class="wrapper">
		<div class="services__wrap">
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
			<a href="/services/" class="services__btn btn">Все услуги</a>
		</div>
		<ul class="services__list">
			<?php
			$args = array(
				'post_type'      => 'service',
				'posts_per_page' => 3,
				'orderby' => 'time',
				'order' => 'ASC',
			);
			$services_query = new WP_Query($args);
			if ($services_query->have_posts()) :
				while ($services_query->have_posts()) : $services_query->the_post();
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
</section><!-- End services -->

<!-- News -->
<section class="news">
	<div class="wrapper">
		<h2 class="news__title secondary-title"><span>Актуальные</span><br>новости</h2>
		<div class="news__slider">
			<?php
			$args = array(
				'post_type' => 'news',
				'posts_per_page' => -1,
			);
			$news_query = new WP_Query($args);
			if ($news_query->have_posts()) :
				while ($news_query->have_posts()) : $news_query->the_post();
			?>
					<div class="news__slide">
						<div class="news__item">
							<div class="add-time">
								<svg width="13" height="13">
									<use xlink:href="#time" />
								</svg>
								<p class="add-time__date"><?php echo get_the_date(); ?></p>
							</div>
							<h5 class="news__heading"><?php the_title(); ?></h5>
							<p class="news__text"><?php the_excerpt(); ?></p>
							<a href="<?php the_permalink(); ?>" class="news__link link-more">
								Читать больше
								<svg width="18" height="20">
									<use xlink:href="#nav-right" />
								</svg>
							</a>
						</div>
						<div class="news__img blue-noise">
							<?php the_post_thumbnail(get_the_ID(), 'news-thumb'); ?>
						</div>
					</div>
			<?php
				endwhile;
			else :
				echo '<div>Нет новостей</div>';
			endif;
			wp_reset_postdata();
			?>
		</div>

		<a href="/news/" class="news__btn btn">Все новости</a>
	</div>
</section><!-- End news -->

<?php
get_footer();
