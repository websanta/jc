<?php

/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Wayup
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('search-item ' . get_post_type()); ?>>
	<header class="entry-header">
		<h2 class="entry-title">
			<a href="<?php the_permalink(); ?>" rel="bookmark">
				<?php
				// Выделяем искомую фразу в заголовке
				$title = get_the_title();
				$search_query = get_search_query();
				echo preg_replace("/(" . preg_quote($search_query) . ")/i", '<span class="search-highlight">$1</span>', $title);
				?>
			</a>
		</h2>

		<div class="entry-meta">
			<span class="post-date"><?php echo get_the_date(); ?></span>
			<span class="post-type-badge">
				<?php echo get_post_type_object(get_post_type())->labels->singular_name; ?>
			</span>
		</div>
	</header>

	<div class="entry-summary">
		<?php
		// Выделяем искомую фразу в тексте
		$excerpt = get_the_excerpt();
		echo preg_replace("/(" . preg_quote($search_query) . ")/i", '<span class="search-highlight">$1</span>', $excerpt);
		?>
	</div>
</article>