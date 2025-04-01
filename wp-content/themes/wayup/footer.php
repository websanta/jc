<?php
global $wayup_options;
?>

<!-- Footer -->
<footer class="footer">
	<div class="wrapper">
		<div class="footer__block">
			<a href="index.html" class="logo noise">
				<p class="logo__icon">JC</p>
				<p class="logo__desc">legal Advisory Services</p>
			</a>
			<ul class="social">
				<li class="social__item">
					<span>Vk</span>
					<a class="social__icon social__icon_vk" href="#">
						<svg width="21" height="18">
							<use xlink:href="#vk" />
						</svg>
					</a>
				</li>
				<li class="social__item">
					<span>Fb</span>
					<a class="social__icon social__icon_fb" href="#">
						<svg width="14" height="17">
							<use xlink:href="#facebook" />
						</svg>
					</a>
				</li>
				<li class="social__item">
					<span>Tw</span>
					<a class="social__icon social__icon_tw" href="#">
						<svg width="18" height="15">
							<use xlink:href="#twitter" />
						</svg>
					</a>
				</li>
				<li class="social__item">
					<a class="social__icon social__icon_inst" href="#">
						<svg width="16" height="16">
							<use xlink:href="#instagram" />
						</svg>
					</a>
				</li>
			</ul>
			<p class="footer__special">Разработано специально для коучинга WAYUP</p>
		</div>
		<nav class="guide">
			<p class="guide__title">Карта сайта</p>
			<ul>
				<li class="active"><a href="#">Главная</a></li>
				<li><a href="index.html">О компании</a></li>
				<li><a href="cases.html">Кейсы</a></li>
				<li><a href="reviews.html">Отзывы</a></li>
				<li><a href="news.html">Новости</a></li>
			</ul>
		</nav>
		<div class="serv">
			<p class="serv__title">Услуги</p>
			<ul>
				<li><a href="service.html">Корпоративная практика, M&A</a></li>
				<li><a href="service.html">Информационные технологии / TMT</a></li>
				<li><a href="service.html">Интеллектуальная собственность</a></li>
				<li><a href="service.html">Government <br>Relations</a></li>
				<li><a href="service.html">Интернет-бизнес и цифровая экономика</a></li>
				<li><a href="#">Коммерческая практика</a></li>
			</ul>
		</div>
		<div class="contact">
			<p class="contact__title">Контакты</p>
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
									<a href="tel:<?php esc_html_e($phone, 'wayup'); ?>" class="contact__text contact__text_phone"><?php esc_html_e($phone, 'wayup'); ?></a>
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
			<p class="subscribe__title">Подписаться на рассылку новостей</p>
			<form action="#" class="subscribe__form" id="popupSubscribe">
				<input type="text" name="email" class="subscribe__input" placeholder="Ваш email">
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
			</div>
		</div>
		<p class="footer__copy">©2007-2018 Все права защищены</p>
	</div>
</footer><!-- End footer -->

<?php wp_footer(); ?>

</body>

</html>