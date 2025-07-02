<?php
global $wayup_options;
?>

<!-- Footer -->
<footer class="footer">
	<div class="wrapper">
		<div class="footer__block">
			<a href="index.html" class="logo noise">
				<p class="logo__icon"><?php esc_html_e(bloginfo('name'), 'wayup'); ?></p>
				<p class="logo__desc"><?php esc_html_e(bloginfo('description'), 'wayup'); ?></p>
			</a>
			<ul class="social">
				<?php
				$social_links = $wayup_options['social_links'];
				foreach ($social_links as $social => $link) {
					$label = '';
					$class = '';
					$svg = '';
					if ($social == 'VK link') {
						$label = '<span>Vk</span>';
						$class = 'social__icon_vk';
						$svg = '
							<svg width="21" height="18">
								<use xlink:href="#vk"/>
							</svg>
						';
					} else if ($social == 'FB link') {
						$label = '<span>Fb</span>';
						$class = 'social__icon_fb';
						$svg = '
							<svg width="14" height="17">
								<use xlink:href="#facebook"/>
							</svg>
						';
					} else if ($social == 'TW link') {
						$label = '<span>Tw</span>';
						$class = 'social__icon_tw';
						$svg = '
							<svg width="18" height="15">
								<use xlink:href="#twitter"/>
							</svg>
						';
					} else if ($social == 'IG link') {
						$label = '';
						$class = 'social__icon_inst';
						$svg = '
							<svg width="16" height="16">
								<use xlink:href="#instagram"/>
							</svg>
						';
					}
				?>
					<?php if (!empty($link)) { ?>
						<li class="social__item">
							<?php echo $label ?>
							<a class="social__icon <?php esc_attr_e($class, 'wayup') ?>" target='_blank' href="<?php echo esc_url($link, 'wayup') ?>">
								<?php echo $svg ?>
							</a>
						</li>
					<?php } ?>
				<?php } ?>
			</ul>
			<?php if (!empty($wayup_options['footer_info'])) { ?>
				<div class="footer__special"><?php echo $wayup_options['footer_info']; ?></div>
			<?php } ?>
		</div>
		<nav class="guide">
			<?php if (!empty($wayup_options['footer_section_1'])) { ?>
				<p class="guide__title"><?php esc_html_e($wayup_options['footer_section_1'], 'wayup'); ?></p>
			<?php } ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-footer-1',
					'menu_id'        => 'footer-navigation-one',
				)
			);
			?>
		</nav>
		<div class="serv">
			<?php if (!empty($wayup_options['footer_section_2'])) { ?>
				<p class="serv__title"><?php esc_html_e($wayup_options['footer_section_2'], 'wayup'); ?></p>
			<?php } ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-footer-2',
					'menu_id'        => 'footer-navigation-two',
				)
			);
			?>
		</div>
		<div class="contact">
			<?php if (!empty($wayup_options['footer_section_3'])) { ?>
				<p class="contact__title"><?php esc_html_e($wayup_options['footer_section_3'], 'wayup'); ?></p>
			<?php } ?>
			<ul class="contact__list">
				<?php if (!empty($wayup_options['footer_address'])) { ?>
					<li class="contact__item">
						<svg width="20" height="25">
							<use xlink:href="#pin" />
						</svg>
						<p class="contact__text contact__text_address"><?php esc_html_e($wayup_options['footer_address'], 'wayup'); ?></p>
					</li>
				<?php } ?>
				<?php if (!empty($wayup_options['footer_phone'])) { ?>
					<li class="contact__item">
						<svg width="21" height="21">
							<use xlink:href="#phone" />
						</svg>
						<div class="contact__phones">
							<?php foreach ($wayup_options['footer_phone'] as $phone) { ?>
								<?php if (!empty($phone)) { ?>
									<a href="tel:<?php esc_attr_e($phone, 'wayup'); ?>" class="contact__text contact__text_phone"><?php esc_html_e($phone, 'wayup'); ?></a>
								<?php } ?>
							<?php } ?>
						</div>
					</li>
				<?php } ?>
				<?php if (!empty($wayup_options['footer_email'])) { ?>
					<li class="contact__item">
						<svg width="25" height="19">
							<use xlink:href="#mail" />
						</svg>
						<p class="contact__text contact__text_mail"><?php esc_html_e($wayup_options['footer_email'], 'wayup'); ?></p>
					</li>
				<?php } ?>
			</ul>
		</div>
		<div class="subscribe">
			<?php if (!empty($wayup_options['footer_subscribe_title'])) { ?>
				<p class="subscribe__title"><?php esc_html_e($wayup_options['footer_subscribe_title'], 'wayup'); ?></p>
			<?php } ?>
			<?php //if (!empty($wayup_options['footer_subscribe_shortcode'])) {
			?>
			<!-- <p class="subscribe__form"><?php //do_shortcode($wayup_options['footer_subscribe_shortcode'], 'wayup');
																			?></p> -->
			<?php //}
			?>
			<form action="#" class="subscribe__form" id="popupSubscribe">
				<input type="text" name="email" class="subscribe__input" autocomplete="email" placeholder="Ваш email">
				<button class="subscribe__btn btn" data-submit>Подписаться</button>
			</form>
			<div class="control">
				<div class="language">
					<ul>
						<li class="lang-item active">
							<a href="#">Ru</a>
						</li>
						<li class="lang-item">
							<a href="#">En</a>
						</li>
					</ul>
				</div>

				<!-- Auth block -->
				<?php
				if ('yes' === get_option('woocommerce_enable_myaccount_registration')) {
					if (is_user_logged_in()) { ?>
						<div class="control__wrap">
							<?php if (!is_page(get_option('woocommerce_myaccount_page_id'))) { ?>
								<a href="<?php echo wc_get_page_permalink('myaccount'); ?>" class="control__enter">
									<svg class="control__icon" width="19" height="17">
										<use xlink:href="#login" />
									</svg>
									Личный кабинет
								</a>
							<?php } ?>
							<a href="<?php echo wp_logout_url(home_url()); ?>" class="control__reg noise">Выйти</a>
						</div>
					<?php } else { ?>
						<div class="control__wrap">
							<a href="#enter" class="control__enter popup-link-1">
								<svg class="control__icon" width="19" height="17">
									<use xlink:href="#login" />
								</svg>
								Вход
							</a>
							<a style="display: none;" href="cabinet.html" class="control__enter control__enter_cab">
								<svg class="control__icon" width="16" height="16">
									<use xlink:href="#user" />
								</svg>
								Личный кабинет
							</a>
							<a href="#reg" class="control__reg noise popup-link-2">Регистрация</a>
						</div>
				<?php }
				} ?>

			</div>
		</div>
		<?php if (!empty($wayup_options['footer_copyrights'])) { ?>
			<div class="footer__copy"><?php echo $wayup_options['footer_copyrights']; ?></div>
		<?php } ?>
	</div>
</footer><!-- End footer -->

<?php wp_footer(); ?>

<!-- MODAL WINDOWS-->
<?php
if (is_singular('product')) {
	get_template_part('template-parts/order-popup');
}

// Auth modal windows - if WooCommerce auth is active
if ('yes' === get_option('woocommerce_enable_myaccount_registration')) {
	get_template_part('template-parts/auth');
}
?>

</body>

</html>