<?php

/**
 * template name: Cart Template
 */
get_header();
?>

<section class="single cart">
	<div class="wrapper">

		<?php
		echo do_shortcode('[woocommerce_cart]');
		?>

	</div>
</section>

<?php
get_footer();
