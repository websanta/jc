<!-- Login -->
<div id="enter" class="login mfp-hide">
	<h4 class="login__title modal-title"><?php esc_html_e('Login to your account', 'wayup'); ?></h4>
	<p class="login__question modal-text"><?php esc_html_e('Don\'t have an account yet?', 'wayup'); ?> <span><a href="#reg" class="popup-link-2 link-more"><?php esc_html_e('Register now', 'wayup'); ?></a></span><?php esc_html_e(', it will take no more than a minute', 'wayup'); ?></p>

	<form id="log" class="log" method="post" novalidate>

		<!-- <span class="modal-сaution">Такого аккаунта не существует</span>
		<span class="modal-сaution">Неверный E-mail или пароль</span> -->

		<div class="log__group">
			<label for="username"><?php esc_html_e('Email or Login', 'wayup'); ?></label>
			<input id="username" type="text" name="username" class="log__input" autocomplete="username" value="<?php echo (! empty($_POST['username'])) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" required aria-required="true">
		</div>

		<div class="log__group show-pass">
			<label for="password"><?php esc_html_e('Password', 'wayup'); ?></label>
			<input id="password" type="password" name="password" class="log__input" autocomplete="current-password" required aria-required="true">
			<span class="log__eye password-eye" data-target="#password">
				<svg width="34" height="22">
					<use xlink:href="#eye" />
				</svg>
			</span>
		</div>

		<div class="log__wrap">
			<div class="log__group check">
				<input id="check" type="checkbox" name="rememberme" value="forever">
				<label for="check"><?php esc_html_e('Remember me', 'wayup'); ?></label>
			</div>
			<a href="#recovery" class="popup-link-1 log__forget"><?php esc_html_e('Forgot password?', 'wayup'); ?></a>
		</div>

		<div class="log__btn">
			<?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>
			<input id="entry" name="login" type="submit" value="<?php echo esc_attr__('Login', 'wayup'); ?>" class="btn" />
		</div>

	</form>

	<div class="var">
		<p class="var__text"><?php esc_html_e('Or sign in with', 'wayup'); ?></p>
		<ul class="var__list">
			<li>
				<a href="#" class="var__link var__link_goo">
					<svg width="14" height="14">
						<use xlink:href="#google" />
					</svg>
				</a>
			</li>
			<li>
				<a href="#" class="var__link var__link_vk">
					<svg width="18" height="18">
						<use xlink:href="#vk" />
					</svg>
				</a>
			</li>
			<li>
				<a href="#" class="var__link var__link_fb">
					<svg width="16" height="16">
						<use xlink:href="#facebook" />
					</svg>
				</a>
			</li>
		</ul>
	</div>
</div>

<!-- Forgot password -->
<div id="recovery" class="recovery mfp-hide">
	<div class="forget">
		<p class="forget__title modal-subtitle"><?php esc_html_e('Forgot password?', 'wayup'); ?></p>
		<p class="forget__text modal-text"><?php esc_html_e('Enter your Email. You will be sent a verification code. After receiving the verification code, you will be able to choose a new password for your account.', 'wayup'); ?></p>
		<form action="#" id="recover" class="log">

			<span class="modal-сaution"><?php esc_html_e('The password has been sent to your email.', 'wayup'); ?></span>
			<span class="modal-сaution"><?php esc_html_e('User with such email does not exist', 'wayup'); ?></span>

			<div class="log__group">
				<label for="email_mod">Email</label>
				<input id="email_mod" type="email" name="email_mod" class="log__input">
			</div>
			<div class="log__btn">
				<input id="pass" type="submit" data-submit value="<?php echo esc_attr__('Send password', 'wayup'); ?>" class="btn" />
			</div>
		</form>
		<a href="#enter" class="popup-link-1 link-more">
			<svg width="18" height="20">
				<use xlink:href="#nav-right" />
			</svg>
			<?php esc_html_e('back', 'wayup'); ?>
		</a>
	</div>
	<!---------------------- Сonfirmation code ---------------------->
	<div class="confirm">
		<p class="confirm__title  modal-subtitle"><?php esc_html_e('Enter the confirmation code', 'wayup'); ?></p>

		<form action="#" id="key" class="log">

			<span class="modal-сaution"><?php esc_html_e('Invalid code', 'wayup'); ?></span>

			<div class="log__group">
				<label for="confirm_code"><?php esc_html_e('Verification code', 'wayup'); ?></label>
				<input id="confirm_code" type="text" name="confirm" class="log__input">
			</div>
			<div class="log__btn">
				<input id="confirm" type="submit" data-submit value="<?php echo esc_attr__('Confirm', 'wayup'); ?>" class="btn" />
			</div>
		</form>
		<a href="#enter" class="popup-link-1 link-more">
			<svg width="18" height="20">
				<use xlink:href="#nav-right" />
			</svg>
			<?php esc_html_e('back', 'wayup'); ?>
		</a>
	</div>

	<!---------------------- New password ---------------------->
	<div class="new-pass">
		<p class="new-pass__title  modal-subtitle"><?php esc_html_e('Create a new password', 'wayup'); ?></p>
		<p class="new-pass__text modal-text"><?php esc_html_e('Password must be at least 9 characters long', 'wayup'); ?></p>

		<form action="#" id="create" class="log">

			<span class="modal-сaution"><?php esc_html_e('You have successfully changed your password', 'wayup'); ?></span>

			<div class="log__group show-pass">
				<label for="new-pass"><?php esc_html_e('New password', 'wayup'); ?></label>
				<input id="new-pass" type="password" name="password_mod" class="log__input">
				<span class="log__eye password-eye" data-target="#new-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>
			<div class="log__group show-pass">
				<label for="confirm-pass"><?php esc_html_e('Confirm password', 'wayup'); ?></label>
				<input id="confirm-pass" type="password" name="password_mod" class="log__input">
				<span class="log__eye password-eye" data-target="#confirm-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>
			<div class="log__wrap">
				<div class="log__btn">
					<input type="submit" id="conf" data-submit value="<?php echo esc_attr__('Confirm', 'wayup'); ?>" class="btn" />
				</div>
				<a href="#enter" class="popup-link-1 log__enter"><?php esc_html_e('Login', 'wayup'); ?></a>
			</div>
		</form>
		<a href="#enter" class="popup-link-1 link-more">
			<svg width="18" height="20">
				<use xlink:href="#nav-right" />
			</svg>
			<?php esc_html_e('back', 'wayup'); ?>
		</a>
	</div>

</div>

<!-- Registration -->
<div id="reg" class="reg mfp-hide">
	<h4 class="reg__title modal-title"><?php esc_html_e('Registering a new account', 'wayup'); ?></h4>
	<p class="reg__question modal-text"><?php esc_html_e('Already have an account?', 'wayup'); ?> <span><a href="#enter" class="popup-link-1 link-more"><?php esc_html_e('Login', 'wayup'); ?></a></span></p>

	<form id="regist" class="log" method="post">
		<div class="log__group">
			<div class="log__group">
				<label for="billing_first_name"><?php esc_html_e('Name', 'wayup'); ?></label>
				<input id="billing_first_name" type="text" name="billing_first_name" class="log__input" autocomplete="username" value="<?php echo (! empty($_POST['billing_first_name'])) ? esc_attr(wp_unslash($_POST['billing_first_name'])) : ''; ?>" required aria-required="true">
			</div>

			<div class="log__group">
				<label for="email"><?php esc_html_e('Email', 'wayup'); ?></label>
				<input id="email" type="email" name="email" class="log__input" autocomplete="email" value="<?php echo (! empty($_POST['email'])) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>" required aria-required="true">
			</div>

			<div class="log__group">
				<label for="billing_phone"><?php esc_html_e('Phone', 'wayup'); ?></label>
				<input id="billing_phone" type="tel" name="billing_phone" class="log__input" value="<?php echo (! empty($_POST['billing_phone'])) ? esc_attr(wp_unslash($_POST['billing_phone'])) : ''; ?>" required aria-required="true">
			</div>

			<div class="log__group show-pass">
				<label for="reg_password"><?php esc_html_e('Password', 'wayup'); ?></label>
				<input id="reg_password" type="password" name="password" class="log__input" autocomplete="new-password" required aria-required="true">
				<span class="log__eye password-eye" data-target="#reg-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>
		</div>

		<div class="log__wrap">
			<div class="log__btn">
				<?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>
				<input id="do-reg" name="register" type="submit" value="<?php echo esc_attr__('Register', 'wayup'); ?>" class="btn" />
			</div>
			<div class="log__group check">
				<input id="rem" type="checkbox" name="rememberme" value="forever">
				<label for="rem"><?php esc_html_e('Remember me', 'wayup'); ?></label>
			</div>
		</div>

		<!-- <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
			<label for="reg_username"><?php //esc_html_e('Username', 'woocommerce');
																?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php //esc_html_e('Required', 'woocommerce');
																																																														?></span></label>
			<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php //echo (! empty($_POST['username'])) ? esc_attr(wp_unslash($_POST['username'])) : '';
																																																																												?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine
																																																																																														?>
		</p> -->

		<!-- <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
			<label for="reg_email"><?php //esc_html_e('Email address', 'wayup');
															?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php //esc_html_e('Required', 'woocommerce');
																																																													?></span></label>
			<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php //echo (! empty($_POST['email'])) ? esc_attr(wp_unslash($_POST['email'])) : '';
																																																																								?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine
																																																																																										?>
		</p> -->

		<!-- <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
			<label for="reg_phone"><?php //esc_html_e('Phone', 'wayup');
															?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php //esc_html_e('Required', 'woocommerce');
																																																													?></span></label>
			<input type="tel" class="woocommerce-Input woocommerce-Input--text input-text" name="billing_phone" id="reg_phone" autocomplete="email" value="<?php //echo (! empty($_POST['phone'])) ? esc_attr(wp_unslash($_POST['phone'])) : '';
																																																																											?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine
																																																																																													?>
		</p> -->

		<!-- <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
			<label for="reg_password"><?php //esc_html_e('Password', 'wayup');
																?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php //esc_html_e('Required', 'woocommerce');
																																																														?></span></label>
			<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
		</p> -->

		<!-- <p><?php //esc_html_e('A link to set a new password will be sent to your email address.', 'woocommerce'); 
						?></p>

		<p class="woocommerce-form-row form-row">
			<?php //wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); 
			?>
			<button type="submit" class="woocommerce-Button woocommerce-button button<?php //echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); 
																																								?> woocommerce-form-register__submit" name="register" value="<?php //esc_attr_e('Register', 'woocommerce'); 
																																																																																																																																						?>"><?php //esc_html_e('Register', 'woocommerce'); 
																																																																																																																																																															?></button>
		</p> -->

	</form>

	<div class="var">
		<p class="var__text"><?php esc_html_e('Or sign in with', 'wayup'); ?></p>
		<ul class="var__list">
			<li>
				<a href="#" class="var__link var__link_goo">
					<svg width="14" height="14">
						<use xlink:href="#google" />
					</svg>
				</a>
			</li>
			<li>
				<a href="#" class="var__link var__link_vk">
					<svg width="18" height="18">
						<use xlink:href="#vk" />
					</svg>
				</a>
			</li>
			<li>
				<a href="#" class="var__link var__link_fb">
					<svg width="16" height="16">
						<use xlink:href="#facebook" />
					</svg>
				</a>
			</li>
		</ul>
	</div>
</div>