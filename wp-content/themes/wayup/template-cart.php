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
		// while (have_posts()) : the_post();
		// endwhile; // End of the loop.
		?>

	</div>
</section>

<?php
get_footer();
