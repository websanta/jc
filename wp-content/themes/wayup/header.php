<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Wayup
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>

	<!-- Подключение svg -->
	<div class="svg-placeholder" style="display: none;"></div>
	<script>
		document.querySelector('.svg-placeholder').innerHTML = SVG_SPRITE;
	</script>
</head>

<body <?php body_class(); ?>>
	<?php
	global $wayup_options;
	$class_header = '';
	$style_for_header = '';
	if (is_front_page()) {
		$class_header = 'header-home';
		$style_for_header = 'style="background: #fff url(' . $wayup_options['header-bg']['url'] . ') no-repeat center top/ cover;"';
	} else {
		$class_header = 'header-inner';
		// $class_header = '';
	}
	?>
	<!-- Header -->
	<header class="header <?php esc_attr_e($class_header, 'wayup'); ?>" <?php echo $style_for_header; ?>>

		<div class="heading">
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
			<div class="heading__block">
				<?php
				if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
					global $woocommerce;
				?>
					<a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="heading__bag">
						<svg width="17" height="20">
							<use xlink:href="#bag" />
						</svg>
						<span class="heading__bag-count"><?php echo esc_html($woocommerce->cart->cart_contents_count); ?></span>
					</a>
				<?php } ?>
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

		<div class="navigation">
			<div class="logo noise">
				<p class="logo__icon"><?php esc_html_e(bloginfo('name'), 'wayup'); ?></p>
				<p class="logo__desc"><?php esc_html_e(bloginfo('description'), 'wayup'); ?></p>
			</div>

			<div class="navigation__wrap">
				<?php if (!empty($wayup_options['header_phone'])) { ?>
					<a href="tel:<?php esc_html_e($wayup_options['header_phone'], 'wayup'); ?>" class="call popup-link-1">
						<div class="call__icon btn">
							<svg width="22" height="22">
								<use xlink:href="#phone-solid" />
							</svg>
						</div>
						<div class="call__block">
							<p class="call__text"><?php esc_html_e($wayup_options['header_phone_label'], 'wayup'); ?></p>
							<p class="call__number"><?php esc_html_e($wayup_options['header_phone'], 'wayup'); ?></p>
						</div>
					</a>
				<?php } ?>

				<!-- Main menu -->
				<nav id="nav-wrap" class="menu">

					<a class="mobile-btn" href="#nav-wrap" title="<?php esc_attr_e('Show navigation', 'wayup'); ?>"><?php esc_html_e('Show navigation', 'wayup'); ?></a>
					<a class="mobile-btn" href="#" title="<?php esc_attr_e('Hide navigation', 'wayup'); ?>"><?php esc_html_e('Hide navigation', 'wayup'); ?></a>

					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-header',
							'menu_id'        => 'nav',
							'menu_class'     => 'menu__list',
							'container'      => '',
						)
					);
					?>
				</nav><!-- End main menu -->

				<div class="widget widget_search">
					<?php echo get_search_form(); ?>
				</div>
			</div>

		</div>
		<?php if (is_front_page()) { ?>
			<div class="offer">
				<div class="wrapper">
					<div class="offer__slider">
						<?php $slider = $wayup_options['home_header_slider'];
						foreach ($slider as $slide) { ?>
							<div class="offer__slide">
								<p class="offer__text"><?php esc_html_e($slide['title'], 'wayup'); ?></p>
								<?php echo $slide['description']; ?>
								<a href="<?php echo esc_url($slide['url'], 'wayup'); ?>" class="offer__btn btn popup-link"><?php esc_html_e('Бесплатная консультация', 'wayup'); ?></a>
							</div>
						<?php } ?>
					</div>

					<?php if (!empty($wayup_options['header_video'])) { ?>
						<a class="offer__video popup-with-zoom-anim popup-youtube" href="<?php echo esc_url($wayup_options['header_video'], 'wayup'); ?>" rel="nofollow">
							<?php if (!empty($wayup_options['header_video'])) { ?>
								<p class="offer__time"><?php esc_html_e($wayup_options['header_time'], 'wayup'); ?></p>
							<?php } ?>
							<div class="offer__play"></div>
							<?php if (!empty($wayup_options['header_video_title'])) { ?>
								<p class="offer__watch"><?php esc_html_e($wayup_options['header_video_title'], 'wayup'); ?></p>
							<?php } ?>
						</a>
					<?php } ?>
				</div>
			</div>
		<?php } else { ?>
			<div class="caption">
				<div class="wrapper">
					<h1 class="caption__title">
						<?php
						// Вывод названия post type в заголовке страницы для single page
						if (is_single()) {
							$current_post_type = get_post_type(get_the_ID());
							$post_type_object = get_post_type_object($current_post_type);
							echo $post_type_object->labels->singular_name;
						} else if (is_tax()) {
							$current_post_type = get_post_type(get_the_ID());
							$post_type_object = get_post_type_object($current_post_type);
							echo $post_type_object->labels->name;
						} else {
							wp_title('');
						}
						?>
					</h1>
					<?php echo wayup_get_breadcrumbs(); ?>
				</div>
			</div>
		<?php } ?>

	</header><!-- End header -->