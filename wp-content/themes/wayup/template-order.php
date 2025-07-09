<?php

/**
 * Template name: Шаблон: Заказ
 */

get_header();
$cost = '0';
$title = 'Не выбрано';
$content = 'Не задано';
if (isset($_GET['price'])) {
	$cost = $_GET['price'];
}
if (isset($_GET['title'])) {
	$title = $_GET['title'];
}
if (isset($_GET['content'])) {
	$content = $_GET['content'];
}
?>

<!-- Content -->
<section class="inner order-page">
	<div class="wrapper">

		<?php while (have_posts()) : the_post(); ?>
			<div class="inner__content">
				<?php if (isset($_GET['price']) && isset($_GET['title']) && isset($_GET['content'])) { ?>
					<h2 class="inner__title inner-title"><span><?php the_title(); ?></h2>
					<div class="inner__img blue-noise">
						<?php echo get_the_post_thumbnail(get_the_ID(), 'full'); ?>
					</div>
					<div class="inner__block">
						<div class="inner__text">
							<h5 class="inner__top"><?php esc_html_e($title, 'wayup'); ?></h5>
							<?php esc_html_e($content, 'wayup'); ?>
							<span class="inner__price">$<?php esc_html_e($cost, 'wayup'); ?></span>
						</div>
						<?php
						echo do_shortcode(get_metadata('post', get_the_ID(), 'wayup_shortcode_order', true));
						?>
					</div>
				<?php } else {
					esc_html_e('Service not selected', 'wayup');
				} ?>
			</div>
		<?php endwhile; ?>

	</div>
</section><!-- End content -->

<?php
get_footer();
