<?php
global $product;
?>
<!------------------ One click order ----------------------->
<div id="one-click" class="click mfp-hide">
	<div id="popupOrder" class="click__form log order-form">
		<div class="click__half">
			<p class="click__head">Купить в один клик</p>
			<p class="click__text">Оставьте свои контакнтые данные и мы свяжемся с вами в ближайшее время для уточнения заказа</p>
			<div class="log__group">
				<label for="popup_oneclick_buy_name">Имя</label>
				<input id="popup_oneclick_buy_name" type="text" name="name" autocomplete="name" class=" log__input">
			</div>
			<div class="log__group">
				<label for="popup_oneclick_buy_phone">Телефон</label>
				<input id="popup_oneclick_buy_phone" type="tel" name="tel" autocomplete="tel" class="log__input">
			</div>
			<div class="log__btn">
				<input id="ordered" type="submit" data-submit value="<?php esc_html_e('Submit', 'wayup') ?>" class="btn" />
			</div>
		</div>
		<div class="click__half">
			<p class="click__info">Информация о заказе</p>
			<div class="result">
				<div class="result__block">
					<a href="<?php the_permalink(); ?>" class="result__image">
						<?php the_post_thumbnail(); ?>
					</a>
					<div class="result__desc">
						<a href="<?php the_permalink(); ?>" class="result__title"><?php the_title(); ?></a>
						<div class="result__price">
							<?php
							// Смена формата вывода цены с "цифра" - "пробел" - "знак валюты" на обратный порядок без пробела
							add_filter('woocommerce_price_format', function () {
								return '%1$s%2$s';
							}); ?>
							<?php if ($product->is_on_sale()) : ?>
								<?php echo wc_price($product->get_sale_price()); ?>
							<?php else : ?>
								<?php echo wc_price($product->get_regular_price()); ?>
							<?php endif; ?>
						</div>

						<div class="quantity">
							<span class="minus_popup" data-link="<?php the_permalink(); ?>?add-to-cart=<?php echo $product->get_id(); ?>" data-price="<?php echo $product->get_price(); ?>">-</span>
							<?php
							woocommerce_quantity_input(
								array(
									'min_value'   => apply_filters('woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product),
									'max_value'   => apply_filters('woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product),
									'input_value' => isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
								)
							);
							do_action('woocommerce_after_add_to_cart_quantity');
							?>
							<span class="plus_popup" data-link="<?php the_permalink(); ?>?add-to-cart=<?php echo $product->get_id(); ?>" data-price="<?php echo $product->get_price(); ?>">+</span>
						</div>

						<div class="result__cost">
							<span>Итого:</span>
							<span class="currency-symbol"><?php echo esc_html(get_woocommerce_currency_symbol()); ?></span>
							<span id="total_popup_price">
								<?php echo $product->is_on_sale() ? $product->get_sale_price() : $product->get_regular_price(); ?>
							</span>
						</div>
						<a id="add_popup_cart" href="<?php wc_get_cart_url(); ?>?add-to-cart=<?php echo $product->get_id(); ?>" class="click__link link-more">
							<svg width="18" height="20">
								<use xlink:href="#nav-right" />
							</svg>
							Перейти в корзину
						</a>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Order -->
<div id="taken" class="sub mfp-hide">
	<p class="sub__thank">Спасибо!</p>
	<p class="sub__text">Ваша заявка принята. Наши специалисты свяжутся с вами в ближайшее время.</p>
</div>