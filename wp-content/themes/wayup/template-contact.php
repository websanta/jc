<?php

/**
 * Template name: Шаблон: Контакты
 */
get_header();
?>

<?php while (have_posts()) : the_post(); ?>

	<section class="inner contacts">
		<div class="wrapper">
			<div class="detail">
				<p class="detail__title"><?php if (get_metadata('post', get_the_ID(), 'wayup_contact_title_left', true)) {
																		esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_title_left', true));
																	} ?></p>
				<ul class="contact">
					<?php if (get_metadata('post', get_the_ID(), 'wayup_contact_address', true)) { ?>
						<li class="contact__item">
							<div class="contact__icon">
								<svg width="19" height="24">
									<use xlink:href="#pin" />
								</svg>
							</div>
							<p class="contact__text contact__text_address">
								<?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_address', true)); ?>
							</p>
						</li>
					<?php } ?>
					<?php if (get_metadata('post', get_the_ID(), 'wayup_contact_phone2', true) || get_metadata('post', get_the_ID(), 'wayup_contact_phone2', true)) { ?>
						<li class="contact__item">
							<div class="contact__icon">
								<svg width="17" height="17">
									<use xlink:href="#phone" />
								</svg>
							</div>
							<div class="contact__phones">
								<a href="tel: <?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_phone1', true)); ?>" class="contact__text contact__text_phone">
									<?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_phone1', true)); ?>
								</a>
								<a href="tel: <?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_phone2', true)); ?>" class="contact__text contact__text_phone">
									<?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_phone2', true)); ?>
								</a>
							</div>
						</li>
					<?php } ?>
					<?php if (get_metadata('post', get_the_ID(), 'wayup_contact_email', true)) { ?>
						<li class="contact__item">
							<div class="contact__icon">
								<svg width="23" height="17">
									<use xlink:href="#mail" />
								</svg>
							</div>
							<p class="contact__text contact__text_mail">
								<?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_email', true)); ?>
							</p>
						</li>
					<?php } ?>
				</ul>
				<?php if (get_metadata('post', get_the_ID(), 'wayup_contact_calendar', true)) { ?>
					<div class="detail__time">
						<svg width="35" height="35">
							<use xlink:href="#time" />
						</svg>
						<p>
							<?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_calendar', true)); ?>
						</p>
					</div>
				<?php } ?>
			</div>

			<div class="inner__form log" id="popupOrder">
				<?php if (get_metadata('post', get_the_ID(), 'wayup_contact_title_right', true)) { ?>
					<p class="log__title">
						<?php esc_html_e(get_metadata('post', get_the_ID(), 'wayup_contact_title_right', true)); ?>
					</p>
				<?php } ?>
				<?php if (get_the_content()) { ?>
					<div class="log__subtitle">
						<?php the_content(); ?>
					</div>
				<?php } ?>
				<?php
				if (get_metadata('post', get_the_ID(), 'wayup_contact_shortcode', true)) {
					echo do_shortcode(get_metadata('post', get_the_ID(), 'wayup_contact_shortcode', true));
				}
				?>
			</div>
		</div>
	</section>
	<section class="map">
		<?php
		if (get_metadata('post', get_the_ID(), 'wayup_contact_map', true)) {
			echo do_shortcode('[yamap center="' . get_metadata('post', get_the_ID(), 'wayup_contact_map', true) . '" height="740px" zoom="18" type="yandex#map" controls="typeSelector;zoomControl" scrollzoom="0"][yaplacemark coord="' . get_metadata('post', get_the_ID(), 'wayup_contact_map', true) . '" icon="islands#blueRailwayIcon" color="#ff751f" name="Placemark"][/yamap]');
		}
		?>
	</section>

<?php endwhile; ?>

<?php
get_footer();
