<?php
if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
	function wayup_add_woocommerce_support()
	{
		add_theme_support('woocommerce');
	}
	add_action('after_setup_theme', 'wayup_add_woocommerce_support');

	// Убираем старый сайдбар и заменяем его персональным
	remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
	add_action('woocommerce_sidebar', function () {
		get_sidebar('woocommerce');
	});

	// Удаление вывода обёртки WooCommerce
	remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
	// Удаление хлебных крошек WooCommerce
	remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

	// Удаление вывода заголовка раздела товаров
	remove_action('woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10);

	// Удаление уведомления о сортировке
	remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
}
