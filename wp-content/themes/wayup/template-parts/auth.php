<!-- Login -->
<div id="enter" class="login mfp-hide">
	<h4 class="login__title modal-title"><?php esc_html_e('Login to your account', 'wayup'); ?></h4>
	<p class="login__question modal-text"><?php esc_html_e('Don\'t have an account yet?', 'wayup'); ?> <span><a href="#reg" class="popup-link-2 link-more"><?php esc_html_e('Register now', 'wayup'); ?></a></span><?php esc_html_e(', it will take no more than a minute', 'wayup'); ?></p>

	<form id="loginform" class="log" method="post" novalidate>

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
			<input id="entry" name="login" type="submit" class="btn" value="<?php echo esc_attr__('Login', 'wayup'); ?>" />
			<!-- Google reCAPTCHA -->
			<div id="loginform-recaptcha"></div>
			<!-- ЗАГРУЗКА reCAPTCHA API -->
			<script>
				function initLoginRecaptcha() {
					grecaptcha.render('loginform-recaptcha', {
						sitekey: '6LddrYcrAAAAAF26OE-b7Z351y-sEXgEK278DB2W',
						theme: 'light',
						callback: function() {
							window.enableSubmit();
						}
					});
				}
			</script>
		</div>

	</form>

	<div class="var">
		<p class="var__text"><?php esc_html_e('Or sign in with', 'wayup'); ?></p>
		<div id="tg-btn-login-container" style="display:none;">
			<div id="tg-login-button">
				<?php
				if (function_exists('wptelegram_login')) {
					wptelegram_login(array(
						'show_user_avatar' => 0,
						'button_style' => 'medium'
					));
				}
				?>
			</div>
		</div>
		<ul class="var__list">
			<li>
				<a href="https://websanta.ru/jc/wp-login.php?loginSocial=google" class="var__link var__link_goo" data-plugin="nsl" data-action="connect" data-redirect="current" data-provider="google" data-popupwidth="600" data-popupheight="600">
					<svg width="14" height="14">
						<use xlink:href="#google" />
					</svg>
				</a>
			</li>
			<li id="tg_btn_login_enter"></li>
			<!-- <li>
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
			</li> -->
		</ul>
	</div>
</div>

<!-- Forgot password -->
<div id="recovery" class="recovery mfp-hide">
	<div class="forget">
		<p class="forget__title modal-subtitle"><?php esc_html_e('Forgot password?', 'wayup'); ?></p>
		<p class="forget__text modal-text"><?php esc_html_e('Enter your Email. You will be sent a verification code. After receiving the verification code, you will be able to choose a new password for your account.', 'wayup'); ?></p>

		<form action="<?php echo esc_url(home_url('/my-account')); ?>" method="post" id="recover" class="log">

			<div class="log__group">
				<label for="email_mod"><?php esc_html_e('Email', 'wayup'); ?></label>
				<input id="email_mod" type="email" name="user_login" class="log__input" autocomplete="username" required aria-required="true">
			</div>

			<div class="log__btn">
				<?php wp_nonce_field('lost_password', 'woocommerce-lost-password-nonce'); ?>
				<input type="hidden" name="wc_reset_password" value="true" />
				<input id="pass" type="submit" value="<?php echo esc_attr__('Reset password', 'wayup'); ?>" class="btn" />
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

	<form id="registerform" class="log" method="post">

		<div class="log__group">
			<div class="log__group">
				<label for="billing_first_name"><?php esc_html_e('Name', 'wayup'); ?></label>
				<input id="billing_first_name" type="text" name="billing_first_name" class="log__input" autocomplete="username" value="<?php echo (! empty($_POST['billing_first_name'])) ? esc_attr(wp_unslash($_POST['billing_first_name'])) : ''; ?>" required aria-required="true">
			</div>

			<div class="log__group">
				<label for="user_email"><?php esc_html_e('Email', 'wayup'); ?></label>
				<input id="user_email" type="email" name="email" class="log__input" autocomplete="email" value="<?php echo (! empty($_POST['email'])) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>" required aria-required="true">
			</div>

			<div class="log__group">
				<label for="billing_phone_popup_reg"><?php esc_html_e('Phone', 'wayup'); ?></label>
				<input id="billing_phone_popup_reg" type="tel" name="billing_phone" class="log__input" value="<?php echo (! empty($_POST['billing_phone'])) ? esc_attr(wp_unslash($_POST['billing_phone'])) : ''; ?>" required aria-required="true">
			</div>

			<div class="log__group show-pass">
				<label for="reg_password"><?php esc_html_e('Password', 'wayup'); ?></label>
				<input id="reg_password" type="password" name="password" class="log__input" autocomplete="new-password" required aria-required="true">
				<span class="log__eye password-eye" data-target="#password">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>
		</div>

		<div class="log__wrap">
			<div class="log__group check">
				<input id="rem" type="checkbox" name="rememberme" value="forever">
				<label for="rem"><?php esc_html_e('Remember me', 'wayup'); ?></label>
			</div>
		</div>

		<div class="log__btn">
			<?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>
			<input id="do-reg" class="btn" name="register" type="submit" value="<?php echo esc_attr__('Register', 'wayup'); ?>" />
			<!-- Google reCAPTCHA -->
			<div id="registerform-recaptcha"></div>
			<!-- ЗАГРУЗКА reCAPTCHA API -->
			<script>
				function initRegisterRecaptcha() {
					grecaptcha.render('registerform-recaptcha', {
						sitekey: '6LddrYcrAAAAAF26OE-b7Z351y-sEXgEK278DB2W',
						theme: 'light',
						callback: function() {
							window.enableSubmit();
						}
					});
				}
			</script>
		</div>
	</form>

	<div class="var">
		<p class="var__text"><?php esc_html_e('Or sign in with', 'wayup'); ?></p>
		<div id="tg-btn-register-container" style="display:none;">
			<div id="tg-register-button">
				<?php
				if (function_exists('wptelegram_login')) {
					wptelegram_login(array(
						'show_user_avatar' => 0,
						'button_style' => 'medium'
					));
				}
				?>
			</div>
		</div>
		<ul class="var__list">
			<li>
				<a href="https://websanta.ru/jc/wp-login.php?loginSocial=google" class="var__link var__link_goo" data-plugin="nsl" data-action="connect" data-redirect="current" data-provider="google" data-popupwidth="600" data-popupheight="600">
					<svg width="14" height="14">
						<use xlink:href="#google" />
					</svg>
				</a>
			</li>
			<li id="tg_btn_register_enter"></li>
			<!-- <li>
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
			</li> -->
		</ul>
	</div>
</div>