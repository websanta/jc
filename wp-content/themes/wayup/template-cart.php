<?php

/**
 * template name: Cart Template
 */
get_header();
?>

<section class="single cart">
	<div class="wrapper">

		<?php
		wc_get_template('cart/cart.php');
		?>

	</div>
</section>

<?php
get_footer();
