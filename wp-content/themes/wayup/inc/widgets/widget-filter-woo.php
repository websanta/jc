<?php

class Wayup_Filter_Woo_Widget extends WP_Widget
{

	/**
	 * General Setup
	 */
	public function __construct()
	{

		/* Widget settings. */
		$widget_ops = array(
			'classname' => 'wayup_filter_woo_widget',
			'description' => 'Виджет фильтра товаров по цене'
		);
		/* Widget control settings. */
		$control_ops = array(
			// 'width'		=> 500,
			// 'height'	=> 450,
			'id_base'	=> 'wayup_filter_woo_widget'
		);
		/* Create the widget. */
		parent::__construct('wayup_filter_woo_widget', 'Wayup Woo | Фильтр по цене', $widget_ops, $control_ops);
	}

	/**
	 * Display Widget
	 * @param array $args
	 * @param array $instance
	 */
	public function widget($args, $instance)
	{
		extract($args);

		$title = $instance['title'];

		// Display Widget
?>
		<div class="sortby wayup_sortby" data-minprice="" data-maxprice="">
			<h5 class="sortby__title"><?php esc_html_e($title, 'wayup'); ?></h5>
			<div id="slider-range"></div>
			<p class="sortby__price">
				<label for="amount">Цена：</label>
				<input type="text" id="price">
			</p>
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
			'title'		=> 'Сортировать по цене'
		);
		$instance = wp_parse_args((array) $instance, $defaults);

	?>
		<p>
			<label for="<?php echo $this->get_field_id('title'); ?>">Заголовок</label>
			<input type="text" class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" value="<?php echo $instance['title']; ?>" />
		</p>

<?php
	}
}
