<?php

/**
 * Display single product reviews (comments)
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product-reviews.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

defined('ABSPATH') || exit;

global $product;

if (! comments_open()) {
	return;
}

?>

<div class="clients">
	<div id="reviews" class="woocommerce-Reviews">
		<div id="comments">

			<?php if (have_comments()) : ?>
				<ol class="commentlist">
					<?php wp_list_comments(apply_filters('woocommerce_product_review_list_args', array('callback' => 'woocommerce_comments'))); ?>
				</ol>
				<?php
				if (get_comment_pages_count() > 1 && get_option('page_comments')) :
					echo '<nav class="woocommerce-pagination">';
					paginate_comments_links(
						apply_filters(
							'woocommerce_comment_pagination_args',
							array(
								'prev_text' => is_rtl() ? '&rarr;' : '&larr;',
								'next_text' => is_rtl() ? '&larr;' : '&rarr;',
								'type'      => 'list',
							)
						)
					);
					echo '</nav>';
				endif;
				?>
			<?php else : ?>
				<p class="woocommerce-noreviews"><?php esc_html_e('There are no reviews yet.', 'wayup'); ?></p>
			<?php endif; ?>
		</div>

		<?php if (get_option('woocommerce_review_rating_verification_required') === 'no' || wc_customer_bought_product('', get_current_user_id(), $product->get_id())) : ?>

			<form action="<?php echo home_url() ?>/wp-comments-post.php" method="post" class="log clients__form review-form" id="commentform">

				<p class="log__title"><?php esc_html_e('Leave your review', 'wayup'); ?></p>

				<?php
				$commenter    = wp_get_current_commenter();
				$comment_form = array(
					/* translators: %s is product title */
					'title_reply'         => have_comments() ? esc_html__('Add a review', 'wayup') : sprintf(esc_html__('Be the first to review &ldquo;%s&rdquo;', 'wayup'), get_the_title()),
					/* translators: %s is product title */
					'title_reply_to'      => esc_html__('Leave a Reply to %s', 'wayup'),
					'class_container'     => 'comment-respond log__wrap',
					'title_reply_before'  => '<span id="reply-title" class="comment-reply-title" role="heading" aria-level="3">',
					'title_reply_after'   => '</span>',
					'comment_notes_before' => '',
					'comment_notes_after' => '',
					'logged_in_as'        => '',
					'comment_field'       => '',
				);

				$name_email_required = (bool) get_option('require_name_email', 1);
				$fields              = array(
					'author' => array(
						'label'        => esc_html__('Name', 'wayup'),
						'type'         => 'text',
						'value'        => $commenter['comment_author'],
						'required'     => $name_email_required,
						'autocomplete' => 'name',
					),
					'email'  => array(
						'label'        => esc_html__('Email', 'wayup'),
						'type'         => 'email',
						'value'        => $commenter['comment_author_email'],
						'required'     => $name_email_required,
						'autocomplete' => 'email',
					),
				);

				$comment_form['fields'] = array();

				foreach ($fields as $key => $field) {
					$field_html  = '<div class="log__group comment-form-' . esc_attr($key) . '">';
					$field_html .= '<label for="rewiew_field_' . esc_attr($key) . '">' . esc_html($field['label']);
					$field_html .= '</label><input id="rewiew_field_' . esc_attr($key) . '" name="' . esc_attr($key) . '" type="' . esc_attr($field['type']) . '" class="log__input" autocomplete="' . esc_attr($field['autocomplete']) . '" value="' . esc_attr($field['value']) . '" size="30" ' . ($field['required'] ? 'required' : '') . ' /></div>';

					$comment_form['fields'][$key] = $field_html;
				}

				$account_page_url = wc_get_page_permalink('myaccount');
				if ($account_page_url) {
					/* translators: %s opening and closing link tags respectively */
					$comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf(esc_html__('You must be %1$slogged in%2$s to post a review.', 'wayup'), '<a href="' . esc_url($account_page_url) . '">', '</a>') . '</p>';
				}

				$comment_form['comment_field'] = '<div class="comment-form-comment log__group log__group_textarea">
				<label for="rewiew_field_comment">' . esc_html__('Your review', 'wayup') . '</label>
				<textarea id="rewiew_field_comment" class="log__input" type="text" name="comment" required></textarea>
				</div>
				<p class="log__line"><span>*</span>Поля обязательные для заполнения</p>';

				if (wc_review_ratings_enabled()) {
					$comment_form['comment_field'] .= '
						<div class="log__rate rating">
							<span>' . esc_html__('Choose product rating', 'wayup') . '</span>
							<div class="rating__choice" id="rate-choice" required>
								<div class="rating__group">
									<input type="radio" value="1" name="rating">
									<label></label>
								</div>
								<div class="rating__group">
									<input type="radio" value="2" name="rating">
									<label></label>
								</div>
								<div class="rating__group">
									<input type="radio" value="3" name="rating">
									<label></label>
								</div>
								<div class="rating__group">
									<input type="radio" value="4" name="rating">
									<label></label>
								</div>
								<div class="rating__group">
									<input type="radio" value="5" name="rating" checked="checked">
									<label></label>
								</div>
							</div>
						</div>
						';
				}

				comment_form(apply_filters('woocommerce_product_review_comment_form_args', $comment_form));
				?>
			</form>

		<?php else : ?>
			<!-- Уведомление вместо формы отзыва, если для отзыва необходимо купить товар -->
			<p class="woocommerce-verification-required"><?php esc_html_e('Only logged in customers who have purchased this product may leave a review.', 'woocommerce'); ?></p>
		<?php endif; ?>

	</div>
</div>