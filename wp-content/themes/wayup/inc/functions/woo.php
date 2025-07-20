<?php
if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
	function wayup_add_woocommerce_support()
	{
		add_theme_support('woocommerce');
	}
	add_action('after_setup_theme', 'wayup_add_woocommerce_support');

	// Добавляем динамическое изменение количества товаров в иконке корзины в шапке
	add_filter('woocommerce_add_to_cart_fragments', 'wayup_header_add_to_cart_fragment');
	function wayup_header_add_to_cart_fragment($fragments)
	{
		global $woocommerce;

		ob_start();

		echo '
		<a href="' . esc_url(wc_get_cart_url()) . '" class="heading__bag">
			<svg width="17" height="20">
				<use xlink:href="#bag"/>
			</svg>
			<span class="heading__bag-count">' . esc_attr($woocommerce->cart->cart_contents_count) . '</span>
		</a>';

		$fragments['a.heading__bag'] = ob_get_clean();
		return $fragments;
	}

	// ----------------Страница магазина---------------

	// Убираем старый сайдбар и заменяем его персональным
	remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
	add_action('woocommerce_sidebar', function () {
		get_sidebar('woocommerce');
	});

	// Перемещаем свой виджет фильтрации товаров по рейтингу в раздел WooCommerce
	add_filter('woocommerce_widgets', function ($widgets) {
		$widgets[] = 'My_Custom_WC_Widget'; // название класса твоего виджета
		return $widgets;
	});

	// Удаление дефолтные стили WooCommerce
	add_filter('woocommerce_enqueue_styles', '__return_empty_array');
	// Удаление вывода обёртки WooCommerce
	remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
	// Удаление хлебных крошек WooCommerce
	remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
	// Удаление вывода заголовка раздела товаров
	remove_action('woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10);
	// Удаление уведомления о сортировке
	remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
	// Удаление уведомления о количестве товаров
	remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);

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
	function wayup_get_status()
	{
		global $product;
		if (get_post_meta(get_the_ID(), 'wayup_status_button_text', true)) {
			$style = '';
			if (get_post_meta(get_the_ID(), 'wayup_status_button_color', true)) {
				$style = 'style="background:' . get_post_meta(get_the_ID(), 'wayup_status_button_color', true) . ';"';
			}
			if ($product->is_on_sale()) {
				if (is_shop()) {
					$style = 'style="background:' . get_post_meta(get_the_ID(), 'wayup_status_button_color', true) . '; left: 80px;"';
				} elseif (is_singular()) {
					$style = 'style="background:' . get_post_meta(get_the_ID(), 'wayup_status_button_color', true) . '; margin-left: 5px;"';
				}
			}
			return '<span class="new-item" ' . $style . '>' . get_post_meta(get_the_ID(), 'wayup_status_button_text', true) . '</span>';
		}
	}
	function wayup_show_status()
	{
		echo wayup_get_status();
	}
	add_action('woocommerce_before_shop_loop_item_title', 'wayup_show_status', 9);

	// Удаляем функцию вывода названия товара из хука woo для замены её тем, что в функции wayup_product_data()
	remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
	add_action('woocommerce_shop_loop_item_title', 'wayup_product_data', 10);

	// Удаляем вывод рейтинга и цены хуком woo
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);

	// ----------------Страница товара---------------

	// Удаляем flash (статус скидки)
	remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);

	function wayup_show_discount_in_single($product)
	{
		if ($product->is_on_sale()) :
			$regular_price = (float) $product->get_regular_price(); // Regular price
			$sale_price = (float) $product->get_price(); // Active price (the "Sale price" when on-sale)
			$saving_percentage = round(100 - ($sale_price / $regular_price * 100), 0) . '%';

			return '<div class="discount">' . '-&thinsp;' . $saving_percentage . '</div>';
		endif;
	}
	function wayup_show_status_discount($product)
	{
		echo '<div class="before_single_product_img">' .
			wayup_show_discount_in_single($product) .
			wayup_get_status()
			. '</div>';
	}
	add_action('wayup_before_single_product_img', 'wayup_show_status_discount', 10, 2);

	// Вывод артикула и статуса наличия товара
	function wayup_woo_sku_custom()
	{
		global $product;
	?>
		<div class="product__article">
			<?php _e('Артикул:', 'wayup'); ?>
			<span class="product__article-value"><?php echo ($sku = $product->get_sku()) ? $sku : esc_html__('N/A', 'woocommerce'); ?></span>
		</div>
		<?php $availability = $product->get_availability(); ?>
		<div class="availability <?php if ($availability['class'] == 'in-stock') {
																echo 'true';
															}; ?>"><!-- Если у .availability нет класса .true – товара Нет в наличии -->
			<span class="true">В наличии</span>
			<span class="false">Нет в наличии</span>
		</div>
	<?php }
	add_action('woocommerce_single_product_summary', 'wayup_woo_sku_custom', 4);

	// Заменяем название и краткое описание товара на свои
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
	function wayup_template_single_title()
	{
	?>
		<h1 class="product__title"><?php the_title(); ?></h1>
	<?php
	}
	function wayup_template_single_excerpt()
	{
	?>
		<p class="product__desc"><?php if (has_excerpt()) {
																esc_html_e(get_the_excerpt(), 'wayup');
															} ?></p>
	<?php
	}
	add_action('woocommerce_single_product_summary', 'wayup_template_single_title', 5);
	add_action('woocommerce_single_product_summary', 'wayup_template_single_excerpt', 6);

	// Заменяем вывод звёздочек рейтинга на свой с SVG
	add_filter('woocommerce_product_get_rating_html', 'wayup_svg_star_rating_output', 10, 2);
	function wayup_svg_star_rating_output($html, $rating)
	{
		if ($rating <= 0) {
			return ''; // если нет рейтинга, ничего не выводим
		}

		$full_stars  = floor($rating);
		$half_star   = ($rating - $full_stars) >= 0.5 ? 1 : 0;
		$empty_stars = 5 - $full_stars - $half_star;

		ob_start();
	?>
		<div class="svg-stars" title="<?php echo esc_attr(sprintf(__('Rated %s out of 5', 'wayup'), $rating)); ?>">
			<?php
			// Вставка полной звезды
			for ($i = 0; $i < $full_stars; $i++) {
				echo '<svg class="star filled" viewBox="0 0 24 24"><use href="#star-icon" /></svg>';
			}

			// Вставка половинки
			if ($half_star) {
				echo '<span class="star-container">
					<svg class="star base" viewBox="0 0 24 24"><use href="#star-icon" /></svg>
					<svg class="star fill" viewBox="0 0 24 24"><use href="#star-icon" /></svg>
				</span>';
			}

			// Пустые звёзды
			for ($i = 0; $i < $empty_stars; $i++) {
				echo '<svg class="star empty" viewBox="0 0 24 24"><use href="#star-icon" /></svg>';
			}
			?>
			<svg style="display:none;">
				<symbol id="star-icon" viewBox="0 0 24 24">
					<path d="M12 2l2.9 6.9L22 10l-5 4.9 1.2 7.1L12 18l-6.2 4 1.2-7.1L2 10l7.1-1.1L12 2z" />
				</symbol>
			</svg>
		</div>
	<?php

		return ob_get_clean();
	}

	// Заменяем вывод цены на свой
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
	function wayup_template_single_price()
	{
		global $product;
	?>
		<div class="product__price">
			<?php
			// Смена формата вывода цены с "цифра" - "пробел" - "знак валюты" на обратный порядок без пробела
			add_filter('woocommerce_price_format', function () {
				return '%1$s%2$s';
			});
			echo $product->get_price_html('%1$s%2$s');
			?>
		</div>
	<?php
	}
	// Удаляем вывод артикула и статуса наличия товара после кнопки добавить в корзину
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);

	// Вывод кастомного элемента "Поделиться"
	function wayup_share_custom()
	{
	?>
		<div class="share">
			<p class="share__title">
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
<?php
	}

	add_action('woocommerce_share', 'wayup_share_custom', 5);

	// Удаляем вывод upsells & cross-sells
	remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
	remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

	// Удаляем вкладку "Детали"
	add_filter('woocommerce_product_tabs', 'remove_additional_info_tab', 999);
	function remove_additional_info_tab($tabs)
	{
		unset($tabs['additional_information']); // Удаляем вкладку "Детали"
		return $tabs;
	}

	// -------------- Форма отзыва --------------

	// Принудительное удаление элемента <small> перед полями формы отзыва путём output buffering
	add_action('comment_form_before', 'start_comment_buffer');
	add_action('comment_form_after', 'end_comment_buffer');
	function start_comment_buffer()
	{
		if (is_product()) { // Проверяем, что это страница товара WooCommerce
			ob_start();
		}
	}
	function end_comment_buffer()
	{
		if (is_product()) { // Проверяем, что это страница товара WooCommerce
			$output = ob_get_clean();
			$output = preg_replace('/<small[^>]*>.*?<\/small>/is', '', $output);
			echo $output;
		}
	}

	add_action('wp_enqueue_scripts', 'reload_woocommerce_scripts', 999);
	function reload_woocommerce_scripts()
	{
		if (is_product()) {
			wp_dequeue_script('wc-single-product');
			wp_enqueue_script('wc-single-product');
		}
	}

	// Добавляем поля "Телефон" и "Ссылка на соцсеть" в форму отзыва
	add_filter('woocommerce_product_review_comment_form_args', 'wayup_add_custom_review_fields');
	function wayup_add_custom_review_fields($comment_form)
	{
		if (is_product()) { // Проверяем, что это страница товара WooCommerce
			$comment_form['title_reply'] = ''; // Удаляет заголовок "Add a review" перед формой отзыва
			$comment_form['title_reply_before'] = '';
			$comment_form['title_reply_after'] = '';

			$additional_fields              = array(
				'phone' => array(
					'label'        => esc_html__('Phone', 'wayup'),
					'type'         => 'tel',
					'required'     => true,
				),
				'social'  => array(
					'label'        => esc_html__('Social link', 'wayup'),
					'type'         => 'url',
					'required'     => false,
					'placeholder' => 'https://example.com/profile',
				),
			);

			foreach ($additional_fields as $key => $field) {
				if (esc_attr($key) != 'social') {
					$field_html  = '<div class="log__group comment-form-' . esc_attr($key) . '">';
				} else {
					$field_html  = '<div class="log__group log__group_socials comment-form-' . esc_attr($key) . '">';
				}
				$field_html .= '<label for="rewiew_field_' . esc_attr($key) . '">' . esc_html($field['label']);

				$field_html .= '</label><input id="rewiew_field_' . esc_attr($key) . '" name="' . esc_attr($key) . '" type="' . esc_attr($field['type']) . '" autocomplete="tel" class="log__input" size="30" ' . ($field['required'] ? 'required' : '') . ' /></div>';

				$comment_form['fields'][$key] = $field_html;
			}
		}

		return $comment_form;
	}

	// Изменяем кнопку отправки отзыва на свою
	add_filter('woocommerce_product_review_comment_form_args', 'modify_review_form');
	function modify_review_form($args)
	{
		$args['submit_button'] = '<p class="form-submit wp-block-button log__btn">
																<input type="submit" id="submit" name="submit" class="submit btn" value="' . esc_attr__('Submit', 'wayup') . '"/>
															</p>';
		return $args;
	}

	/**
	 * Сохраняем данные из дополнительных полей
	 */
	add_action('comment_post', 'wayup_save_custom_review_fields', 10, 1);
	function wayup_save_custom_review_fields($comment_id)
	{
		if (isset($_POST['phone'])) {
			update_comment_meta($comment_id, 'phone', sanitize_text_field($_POST['phone']));
		}

		if (isset($_POST['social'])) {
			update_comment_meta($comment_id, 'social', esc_url_raw($_POST['social']));
		}
	}

	/**
	 * Валидация дополнительных полей
	 */
	add_filter('preprocess_comment', 'wayup_validate_custom_review_fields');
	function wayup_validate_custom_review_fields($commentdata)
	{
		if (isset($_POST['phone']) && !preg_match('/^[\d\s\-\+\(\)]{10,20}$/', $_POST['phone'])) {
			wp_die(__('Ошибка: Пожалуйста, введите корректный номер телефона.'));
		}

		if (isset($_POST['social']) && !empty($_POST['social']) && !filter_var($_POST['social'], FILTER_VALIDATE_URL)) {
			wp_die(__('Ошибка: Пожалуйста, введите корректную ссылку.'));
		}

		return $commentdata;
	}

	/**
	 * Перемещаем поле комментария и чекбокс на сохранение данных полей для последующих отзывов в конец формы
	 */
	add_filter('comment_form_fields', 'move_comment_field_to_bottom_in_review');
	function move_comment_field_to_bottom_in_review($fields)
	{
		if (is_product()) { // Проверяем, что это страница товара WooCommerce
			$comment_field = $fields['comment'];
			// $cookies_consent = $fields['cookies'];
			unset($fields['comment']);
			unset($fields['cookies']);
			$fields['comment'] = $comment_field;
			// $fields['cookies'] = $cookies_consent;
		}
		return $fields;
	}

	/**
	 * Показываем сохраненные данные в отзывах
	 */
	add_filter('comment_text', 'wayup_display_custom_review_fields', 10, 2);
	function wayup_display_custom_review_fields($comment_text, $comment)
	{
		if (current_user_can('manage_options')) { // Пользователь имеет права администратора

			if ($comment->comment_type === 'review') {
				$phone = get_comment_meta($comment->comment_ID, 'phone', true);
				$social = get_comment_meta($comment->comment_ID, 'social', true);

				$extra_fields = '';

				// Показываем эти два доп поля во фронте только для админа
				if ($phone && current_user_can('manage_options')) {
					$extra_fields .= '<p class="review-phone"><strong>Телефон:</strong> ' . esc_html($phone) . '</p>';
				}

				if ($social && current_user_can('manage_options')) {
					$extra_fields .= '<p class="review-social"><strong>Соцсеть:</strong> <a href="' . esc_url($social) . '" target="_blank" rel="nofollow">' . esc_html($social) . '</a></p>';
				}

				$comment_text .= $extra_fields;
			}
		}
		return $comment_text;
	}
}

// ----------------Страница корзины---------------

// Добавляем вывод уведомления о скидке
function wayup_show_discount_in_cart($cart_item)
{
	if ($cart_item['data']->is_on_sale()) :
		$regular_price = (float) $cart_item['data']->get_regular_price(); // Regular price
		$sale_price = (float) $cart_item['data']->get_price(); // Active price (the "Sale price" when on-sale)
		$saving_percentage = round(100 - ($sale_price / $regular_price * 100), 0) . '%';

		return '<div class="discount">' . '-&thinsp;' . $saving_percentage . '</div>';
	endif;
}

// Добавляем вывод статуса (HOT, TOP)
function wayup_show_status_in_cart($cart_item)
{
	$status = get_post_meta($cart_item['product_id'], 'wayup_status_button_text', true);
	if ($status) {
		$style = '';
		$color = get_post_meta($cart_item['product_id'], 'wayup_status_button_color', true);
		if ($color) {
			$style = 'style="background:' . $color . ';"';
		}
		if ($cart_item['data']->is_on_sale()) {
			$style = 'style="background:' . $color . '; margin-left: 5px;"';
		}
		return '<div class="new-item" ' . $style . '>' . $status . '</div>';
	}
}

// Добавляем вывод рейтинга перед названием товара
function wayup_show_rating_in_cart($cart_item)
{
	$product = $cart_item['data'];

	if (! is_object($product)) return;

	return wc_get_rating_html($product->get_average_rating(), $product->get_rating_count());
}

function wayup_show_before_cart_item_name($cart_item)
{
	echo '<div class="before_cart_item_name">' . wayup_show_discount_in_cart($cart_item) . wayup_show_status_in_cart($cart_item) . wayup_show_rating_in_cart($cart_item) . '</div>';
}
add_action('woocommerce_before_cart_item_name', 'wayup_show_before_cart_item_name', 10, 2);

// Добавляем кнопки увеличения и уменьшения количества товара
add_filter('woocommerce_cart_item_quantity', function ($quantity_html) {
	return '<span class="cart__quantity_minus">-</span>' . $quantity_html . '<span class="cart__quantity_plus">+</span>';
}, 10, 3);

// Убираем уведомления корзины
add_filter('woocommerce_cart_item_removed_notice_type', '__return_null');
add_filter('woocommerce_cart_item_restored_notice_type', '__return_null');
add_filter('woocommerce_cart_updated_notice_type', '__return_null');

// Заменяю вывод цены в корзине, чтобы выводилась и цена со скидкой, а не только price__now
add_filter('woocommerce_cart_item_price', 'wayup_show_original_price_in_cart', 10, 3);
function wayup_show_original_price_in_cart($price_html, $cart_item)
{
	$product = $cart_item['data'];

	if ($product->is_on_sale()) {
		$regular_price = wc_price($product->get_regular_price());
		$sale_price = wc_price($product->get_sale_price());
		$price_html = '<del class="price__old">' . $regular_price . '</del>&nbsp;&nbsp;<ins class="price__now">' . $sale_price . '</ins>';
	}

	return $price_html;
}

// ----------------Страница оформления заказа---------------

// Добавляем поле "Компания" в форму оформления заказа
add_filter('woocommerce_checkout_fields', 'wayup_restore_billing_company_field');
function wayup_restore_billing_company_field($fields)
{
	$fields['billing']['billing_company'] = array(
		'label'       => __('Company name', 'wayup'),
		'required'    => false,
		'class'       => array('form-row-wide'),
		'priority'    => 30,
	);
	return $fields;
}

// Убираем поле "Адрес 2" в форме оформления заказа
add_filter('woocommerce_checkout_fields', 'remove_billing_address_2_field');
function remove_billing_address_2_field($fields)
{
	unset($fields['billing']['billing_address_2']);
	return $fields;
}

// Изменяем названия некоторых надписей в форме оформления заказа
add_filter('gettext', 'wayup_change_checkout_inscriptions', 20, 3);
function wayup_change_checkout_inscriptions($inscription_text)
{
	if ($inscription_text === 'Номер дома и название улицы') {
		$inscription_text = __('Street, house, flat', 'wayup');
	}
	if ($inscription_text === 'Страна/регион') {
		$inscription_text = __('Country', 'wayup');
	}
	if ($inscription_text === 'Населённый пункт') {
		$inscription_text = __('City', 'wayup');
	}
	if ($inscription_text === 'Область / район') {
		$inscription_text = __('State', 'wayup');
	}
	if ($inscription_text === 'Детали') {
		$inscription_text = __('Additional information', 'wayup');
	}
	if ($inscription_text === 'Примечание к заказу') {
		$inscription_text = __('Сomments to order', 'wayup');
	}
	if ($inscription_text === 'Примечания к вашему заказу, например, особые пожелания отделу доставки.') {
		$inscription_text = __('For example, shipping notes', 'wayup');
	}
	if ($inscription_text === 'Ваш заказ') {
		$inscription_text = __('Information about order', 'wayup');
	}
	if ($inscription_text === 'Подытог') {
		$inscription_text = __('Price', 'wayup');
	}
	if ($inscription_text === 'Итого') {
		$inscription_text = __('Grand total', 'wayup');
	}
	return $inscription_text;
}

// Делаем поле "Телефон" обязательным
add_filter('woocommerce_checkout_fields', 'wayup_make_phone_field_required');
function wayup_make_phone_field_required($fields)
{
	$fields['billing']['billing_phone']['required'] = true;
	return $fields;
}

add_filter('woocommerce_checkout_after_customer_details', 'wayup_add_field_required_notification');
function wayup_add_field_required_notification()
{
	echo '<p class="log__line"><span>*</span>Поля обязательные для заполнения</p>';
}

// Удаляем вывод надписи: "Your personal data will be used to process your order..."
remove_action('woocommerce_checkout_terms_and_conditions', 'wc_checkout_privacy_policy_text', 20);

// Изменение надписи "Согласие с политикой конфиденциальности"
add_filter('woocommerce_get_terms_and_conditions_checkbox_text', function () {
	return __('I have read and agree to the', 'wayup') . ' <a href="' . home_url() . '/refund_returns/">' . __('Refund and Returns Policy', 'wayup') . '</a> ' . __('and', 'wayup') . ' <a href="' . home_url() . '/privacy-policy/">' . __('Privacy Policy', 'wayup') . '</a>';
});

// Изменение текста кнопки "Оформить заказ"
add_filter('woocommerce_order_button_text', function () {
	return 'Оформить заказ';
});

