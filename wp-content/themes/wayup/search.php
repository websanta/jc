<?php

/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Wayup
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="search__main wrapper">
		<h1 class="page-title">
			<?php
			printf(
				esc_html__('Результаты поиска: %s', 'wayup'),
				'<span>' . get_search_query() . '</span>'
			);
			?>
		</h1>

		<?php if (have_posts()) : ?>
			<div class="search-results">
				<?php
				// Модифицируем запрос для включения кастомных типов
				function extend_search($query)
				{
					if ($query->is_search && ! is_admin()) {
						$query->set('post_type', array('post', 'page', 'product', 'custom_post_type')); // Укажите нужные типы
					}
					return $query;
				}
				add_filter('pre_get_posts', 'extend_search');

				// Цикл вывода результатов
				while (have_posts()) : the_post();
					get_template_part('template-parts/content', 'search');
				endwhile;

				// Пагинация
				the_posts_pagination(array(
					'prev_text' => '«',
					'next_text' => '»',
				));
				?>
			</div>
		<?php else : ?>
			<div class="no-results">
				<p><?php esc_html_e('Ничего не найдено.', 'textdomain'); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
