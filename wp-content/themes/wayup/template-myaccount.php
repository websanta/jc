<?php

/**
 * Template name: Шаблон: Личный кабинет
 */

get_header();
?>

<section class="cabinet">
	<div class="wrapper">

		<?php
		while (have_posts()) :
			the_post();

			the_content();

		endwhile;
		?>

	</div>
</section>

<?php
get_footer();
