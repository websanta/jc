<?php

class Wayup_Categories_Woo_Widget extends WP_Widget
{

	/**
	 * General Setup
	 */
	public function __construct()
	{

		/* Widget settings. */
		$widget_ops = array(
			'classname' => 'wayup_categories_woo_widget',
			'description' => 'Виджет фильтра товаров по категории'
		);
		/* Widget control settings. */
		$control_ops = array(
			// 'width'		=> 500,
			// 'height'	=> 450,
			'id_base'	=> 'wayup_categories_woo_widget'
		);
		/* Create the widget. */
		parent::__construct('wayup_categories_woo_widget', 'Wayup Woo | Фильтр по категории', $widget_ops, $control_ops);
	}

	/**
	 * Display Widget
	 * @param array $args
	 * @param array $instance
	 */
	public function widget($args, $instance)
	{
		if (! is_shop() && ! is_product_taxonomy()) {
			return;
		}

		if (! WC()->query->get_main_query()->post_count) {
			return;
		}

		extract($args);

		$title = $instance['title'];

		// Display Widget
?>
		<div class="categories side-nav log">
			<h5 class="categories__title"><?php esc_html_e($title, 'wayup'); ?></h5>
			<div id="st-accordion" class="st-accordion">
				<ul>
					<?php
					$parent_categories = get_terms(
						'product_cat',
						array(
							'hierarchical' => true,
							'hide_empty'   => false,
							'orderby'      => 'term_order', // порядок сортировки как в админке
							'parent'       => 0
						)
					);
					foreach ($parent_categories as $parent_category) {
						if ($parent_category->name !== 'Uncategorized') {
					?>
							<li class="wayup_filter_check">
								<a href="#"><?php esc_html_e($parent_category->name, 'wayup'); ?></a>
								<div class="st-content cat-list">
									<?php
									$child_categories = get_terms(
										'product_cat',
										array(
											'hierarchical' => true,
											'hide_empty'   => false,
											'parent'       => $parent_category->term_id
										)
									);
									foreach ($child_categories as $child_category) { ?>
										<div class="log__group check">
											<input id="term_<?php esc_html_e($child_category->term_id, 'wayup'); ?>" type="checkbox" name="category" value="<?php esc_html_e($child_category->term_id, 'wayup'); ?>">
											<label for="term_<?php esc_html_e($child_category->term_id, 'wayup'); ?>"><?php esc_html_e($child_category->name, 'wayup'); ?></label>
										</div>
									<?php
									}
									?>
								</div>
							</li>
					<?php
						}
					}
					?>
				</ul>
			</div>
		</div>
	<?php
	}

	/**
	 * Update Widget
	 * @param array $new_instance
	 * @param array $old_instance
	 * @return array
	 */
	public function update($new_instance, $old_instance)
	{
		$instance = $old_instance;

		$instance['title'] = strip_tags($new_instance['title']);

		return $instance;
	}

	/**
	 * Widget Settings
	 * @param array $instance
	 */
	public function form($instance)
	{
		//default widget settings.
		$defaults = array(
			'title' => __('Product categories', 'wayup')
		);
		$instance = wp_parse_args((array) $instance, $defaults);

	?>
		<p>
			<label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Rating', 'wayup') ?></label>
			<input type="text" class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" value="<?php echo esc_attr($instance['title']); ?>" />
		</p>

<?php
	}
}
