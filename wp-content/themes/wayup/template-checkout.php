<?php

/**
 * template name: Checkout Template
 */
get_header();
?>

<section class="single pay">
	<div class="wrapper">

		<?php
		echo do_shortcode('[woocommerce_checkout]');
		?>

	</div>
</section>

<?php
get_footer();
