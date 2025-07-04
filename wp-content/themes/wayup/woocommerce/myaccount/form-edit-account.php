<?php

/**
 * Edit account form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-edit-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

defined('ABSPATH') || exit;

/**
 * Hook - woocommerce_before_edit_account_form.
 *
 * @since 2.6.0
 */
do_action('woocommerce_before_edit_account_form');
?>

<form action="" method="post" enctype="multipart/form-data" id="displayMessage" class="cabinet__form">

	<?php do_action('woocommerce_edit_account_form_start'); ?>

	<div class="avatar">
		<div class="avatar__img">
			<img src="<?php echo esc_url(get_avatar_url(get_current_user_id(), array('size' => 200))); ?>" alt="<?php echo esc_attr('Personal photo', 'wayup'); ?>">
			<a href="https://gravatar.com/" title="<?php echo esc_attr('Change avatar', 'wayup'); ?>" class="avatar__delete"></a>
		</div>
		<div class="avatar__load">
			<a href="https://gravatar.com/" title="<?php echo esc_attr('Change avatar', 'wayup'); ?>">
				<button id="avatar-btn" type="button">
					<svg>
						<use xlink:href="#camera" />
					</svg>
					<?php esc_html_e('Change avatar', 'wayup'); ?>
				</button>
			</a>
			<!-- <input id="avatar-img" type="file" name="photo"> -->
		</div>
	</div>

	<div class="edit">
		<span class="modal-сaution"><?php esc_html_e('Personal data successfully changed', 'wayup'); ?></span>
		<div class="edit__block">
			<div class="edit__group">
				<label for="account_first_name"><?php esc_html_e('First name', 'wayup'); ?></label>
				<input id="account_first_name" type="text" name="account_first_name" class="edit__input" autocomplete="given-name" value="<?php echo esc_attr($user->first_name); ?>" aria-required="true">
			</div>
			<div class="edit__group">
				<label for="account_last_name"><?php esc_html_e('Last name', 'wayup'); ?></label>
				<input id="account_last_name" type="text" name="account_last_name" class="edit__input" autocomplete="family-name" value="<?php echo esc_attr($user->last_name); ?>">
			</div>
			<div class="edit__group">
				<label for="account_display_name"><?php esc_html_e('Display name', 'wayup'); ?></label>
				<input id="account_display_name" type="text" name="account_display_name" class="edit__input" aria-describedby="account_display_name_description" value="<?php echo esc_attr($user->display_name); ?>" aria-required="true">
			</div>
			<div class="edit__group">
				<label for="account_email"><?php esc_html_e('Email', 'wayup'); ?></label>
				<input id="account_email" type="email" name="account_email" class="edit__input" autocomplete="email" value="<?php echo esc_attr($user->user_email); ?>" aria-required="true">
			</div>
			<div class="edit__group">
				<label for="account_phone"><?php esc_html_e('Phone', 'wayup'); ?></label>
				<input id="account_phone" type="tel" name="billing_phone" class="edit__input" value="<?php echo esc_attr(get_user_meta(get_current_user_id(), 'billing_phone', true)); ?>">
			</div>

			<?php do_action('woocommerce_edit_account_form_fields'); ?>

			<div class="edit__group show-pass">
				<label for="password_current"><?php esc_html_e('Current password', 'wayup'); ?></label>
				<input id="password_current" type="password" name="password_current" class="edit__input" autocomplete="off">
				<span class="edit__eye password-eye" data-target="#edit-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>

			<div class="edit__group show-pass">
				<label for="password_1"><?php esc_html_e('New password', 'wayup'); ?></label>
				<input id="password_1" type="password" name="password_1" class="edit__input" autocomplete="off">
				<span class="edit__eye password-eye" data-target="#edit-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>

			<div class="edit__group show-pass">
				<label for="password_2"><?php esc_html_e('Confirm new password', 'wayup'); ?></label>
				<input id="password_2" type="password" name="password_2" class="edit__input" autocomplete="off">
				<span class="edit__eye password-eye" data-target="#edit-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>

			<?php do_action('woocommerce_edit_account_form'); ?>

			<div class="edit__btn">
				<?php wp_nonce_field('save_account_details', 'save-account-details-nonce'); ?>
				<input type="submit" id="save-edit" name="save_account_details" value="<?php echo esc_attr('Save', 'wayup'); ?>" class="btn" />
				<input type="hidden" name="action" value="save_account_details" />
			</div>
			<?php //do_action('woocommerce_save_account_details', get_current_user_id());
			?>
			<?php do_action('woocommerce_edit_account_form_end'); ?>

		</div>
	</div>

</form>

<?php do_action('woocommerce_after_edit_account_form'); ?>