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

	// ----------------Карточка товара---------------

	// Функции масштабируют картинку в карточке товара как в шаблоне путём обёртки её в контейнер с нужным классом
	function wayup_wrap_for_image_open()
	{
		echo '<div class="products__img">';
	}
	function wayup_wrap_for_image_close()
	{
		echo '</div>';
	}

	// Перемещаем закрытие ссылки на продукт в один из предыдущих хуков, чтобы кликабельна была только картинка
	add_action('woocommerce_before_shop_loop_item', 'wayup_wrap_for_image_open', 5);
	add_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_link_close', 15);
	add_action('woocommerce_before_shop_loop_item_title', 'wayup_wrap_for_image_close', 20);
	remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5);

	// Стилизация названия в карточке товара
	add_action('woocommerce_shop_loop_item_title', function () {
		echo '<div class="products__bottom">';
	}, 5);
	add_action('woocommerce_after_shop_loop_item', function () {
		echo '</div>';
	}, 15);

	// Вывод данных о товаре в карточке товара
	function wayup_product_data()
	{
		global $product;
		$rating_count = $product->get_rating_count();
		$average      = $product->get_average_rating();
?>
		<div class="products__detail">
			<a href="<?php the_permalink(); ?>" class="products__name"><?php esc_html_e(get_the_title(), 'wayup'); ?></a>
			<div class="price">
				<?php
				// Смена формата вывода цены с "цифра" - "пробел" - "знак валюты" на обратный порядок без пробела
				add_filter('woocommerce_price_format', function () {
					return '%1$s%2$s';
				});
				echo $product->get_price_html('%1$s%2$s'); ?>
				<?php echo wc_get_rating_html($average, $rating_count); ?>
			</div>
		</div>
<?php
	}

	// Вывод плашки статуса в карточке товара (метабокс) "NEW"
	function wayup_show_status()
	{
		global $product;
		if (get_post_meta(get_the_ID(), 'wayup_status_button_text', true)) {
			$style = '';
			if (get_post_meta(get_the_ID(), 'wayup_status_button_color', true)) {
				$style = 'style="background:' . get_post_meta(get_the_ID(), 'wayup_status_button_color', true) . ';"';
			}
			if ($product->is_on_sale()) {
				$style = 'style="background:' . get_post_meta(get_the_ID(), 'wayup_status_button_color', true) . '; left: 80px;"';
			}
			echo '<span class="new-item" ' . $style . '>' . get_post_meta(get_the_ID(), 'wayup_status_button_text', true) . '</span>';
		}
	}
	add_action('woocommerce_before_shop_loop_item_title', 'wayup_show_status', 9);

	// Удаляем функцию вывода названия товара из хука woo для замены её тем, что в функции wayup_product_data()
	remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
	add_action('woocommerce_shop_loop_item_title', 'wayup_product_data', 10);

	// Удаляем вывод рейтинга и цены хуком woo
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
}
