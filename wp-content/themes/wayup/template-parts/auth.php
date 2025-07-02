<!-- Login -->
<div id="enter" class="login mfp-hide">
	<h4 class="login__title modal-title">Войдите в свой аккаунт</h4>
	<p class="login__question modal-text">Еще нет учетной записи? <span><a href="#reg" class="popup-link-2 link-more">Зарегистрируйтесь сейчас</a></span>, это займет не более минуты</p>
	<form action="#" id="log" class="log">

		<span class="modal-сaution">Такого аккаунта не существует</span>
		<span class="modal-сaution">Неверный E-mail или пароль</span>

		<div class="log__group">
			<label>Email</label>
			<input type="email" name="email_mod" class="log__input">
		</div>

		<div class="log__group show-pass">
			<label>Пароль</label>
			<input id="password" type="password" name="password_mod" class="log__input">
			<span class="log__eye password-eye" data-target="#password">
				<svg width="34" height="22">
					<use xlink:href="#eye" />
				</svg>
			</span>
		</div>
		<div class="log__wrap">
			<div class="log__group check">
				<input id="check" type="checkbox" name="remember" value="remember">
				<label for="check">Запомнить пароль</label>
			</div>
			<a href="#recovery" class="popup-link-1 log__forget">Забыли пароль?</a>
		</div>
		<div class="log__btn">
			<input id="entry" type="submit" data-submit value="Войти" class="btn" />
		</div>
	</form>
	<div class="var">
		<p class="var__text">Или войдите в систему с помощью</p>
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

<!-- Forget password -->
<div id="recovery" class="recovery mfp-hide">
	<div class="forget">
		<p class="forget__title modal-subtitle">Забыли пароль?</p>
		<p class="forget__text modal-text">Введите ваш Email. Вам будет выслан проверочный код. После получения кода подтверждения вы сможете выбрать новый пароль для своей учетной записи.</p>
		<form action="#" id="recover" class="log">

			<span class="modal-сaution">Пароль был отправлен на ваш Email</span>
			<span class="modal-сaution">Пользователя с таким Email не существует</span>

			<div class="log__group">
				<label>Email</label>
				<input type="email" name="email_mod" class="log__input">
			</div>
			<div class="log__btn">
				<input id="pass" type="submit" data-submit value="Отправить пароль" class="btn" />
			</div>
		</form>
		<a href="#enter" class="popup-link-1 link-more">
			<svg width="18" height="20">
				<use xlink:href="#nav-right" />
			</svg>
			Назад
		</a>
	</div>
	<!---------------------- Сonfirmation code ---------------------->
	<div class="confirm">
		<p class="confirm__title  modal-subtitle">Введите код подтверждения</p>

		<form action="#" id="key" class="log">

			<span class="modal-сaution">Неверный код</span>

			<div class="log__group">
				<label>Код подтверждения</label>
				<input type="text" name="confirm" class="log__input">
			</div>
			<div class="log__btn">
				<input id="confirm" type="submit" data-submit value="Подтвердить" class="btn" />
			</div>
		</form>
		<a href="#enter" class="popup-link-1 link-more">
			<svg width="18" height="20">
				<use xlink:href="#nav-right" />
			</svg>
			Назад
		</a>
	</div>

	<!---------------------- New password ---------------------->
	<div class="new-pass">
		<p class="new-pass__title  modal-subtitle">Придумайте новый пароль</p>
		<p class="new-pass__text modal-text">Пароль должен содержать не менее 9 символов</p>

		<form action="#" id="create" class="log">

			<span class="modal-сaution">Вы успешно сменили пароль</span>

			<div class="log__group show-pass">
				<label>Новый пароль</label>
				<input id="new-pass" type="password" name="password_mod" class="log__input">
				<span class="log__eye password-eye" data-target="#new-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>
			<div class="log__group show-pass">
				<label>Подтвердите пароль</label>
				<input id="confirm-pass" type="password" name="password_mod" class="log__input">
				<span class="log__eye password-eye" data-target="#confirm-pass">
					<svg width="34" height="22">
						<use xlink:href="#eye" />
					</svg>
				</span>
			</div>
			<div class="log__wrap">
				<div class="log__btn">
					<input type="submit" id="conf" data-submit value="Подтвердить" class="btn" />
				</div>
				<a href="#enter" class="popup-link-1 log__enter">Войти</a>
			</div>
		</form>
		<a href="#enter" class="popup-link-1 link-more">
			<svg width="18" height="20">
				<use xlink:href="#nav-right" />
			</svg>
			Назад
		</a>
	</div>

</div>

<!-- Registration -->
<div id="reg" class="reg mfp-hide">
	<h4 class="reg__title modal-title">Регистрация нового аккаунта</h4>
	<p class="reg__question modal-text">Уже есть аккаунт? <span><a href="#enter" class="popup-link-1 link-more">Войдите</a></span></p>

	<form action="#" id="regist" class="log">

		<span class="modal-сaution">Пароль должен содержать не менее 9 символов</span>
		<span class="modal-сaution">Пользователь с таким адресом электронной почты уже существует</span>

		<div class="log__group">
			<label>Имя</label>
			<input type="text" name="name_mod" class="log__input">
		</div>
		<div class="log__group">
			<label>Email</label>
			<input type="email" name="email_mod" class="log__input">
		</div>
		<div class="log__group">
			<label>Телефон</label>
			<input type="tel" name="tel_mod" class="log__input">
		</div>
		<div class="log__group show-pass">
			<label>Пароль</label>
			<input id="reg-pass" type="password" name="password_mod" class="log__input">
			<span class="log__eye password-eye" data-target="#reg-pass">
				<svg width="34" height="22">
					<use xlink:href="#eye" />
				</svg>
			</span>
		</div>
		<div class="log__wrap">

			<div class="log__btn">
				<input id="do-reg" type="submit" data-submit value="Зарегистрироваться" class="btn" />
			</div>
			<div class="log__group check">
				<input id="rem" type="checkbox" name="remember" value="remember">
				<label for="rem">Запомнить пароль</label>
			</div>
		</div>
	</form>
	<div class="var">
		<p class="var__text">Или войдите в систему с помощью</p>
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