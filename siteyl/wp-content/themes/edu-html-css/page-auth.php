<?php
/**
 * Template Name: Вход и регистрация
 *
 * Личный кабинет, вход и регистрация учеников и учителя.
 *
 * @package edu-html-css
 */

get_header();

$is_logged_in = is_user_logged_in();
$current_user = wp_get_current_user();
$mode         = isset( $_GET['auth'] ) ? sanitize_key( wp_unslash( $_GET['auth'] ) ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$mode         = in_array( $mode, array( 'login', 'register' ), true ) ? $mode : 'login';
$error_code   = isset( $_GET['edu_auth_error'] ) ? sanitize_key( wp_unslash( $_GET['edu_auth_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$notice_code  = isset( $_GET['edu_auth_notice'] ) ? sanitize_key( wp_unslash( $_GET['edu_auth_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$error_text   = $error_code ? edu_html_css_auth_error_message( $error_code ) : '';
$notice_text  = $notice_code ? edu_html_css_auth_notice_message( $notice_code ) : '';
$redirect_to  = edu_html_css_auth_redirect_target( home_url( '/' ) );

$prefill_login = isset( $_GET['edu_auth_login'] ) ? sanitize_text_field( wp_unslash( $_GET['edu_auth_login'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$prefill_name  = isset( $_GET['edu_auth_name'] ) ? sanitize_text_field( wp_unslash( $_GET['edu_auth_name'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$prefill_group = isset( $_GET['edu_auth_group'] ) ? sanitize_text_field( wp_unslash( $_GET['edu_auth_group'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$name       = $is_logged_in ? edu_html_css_auth_user_name( $current_user->ID ) : '';
$group      = $is_logged_in ? edu_html_css_auth_user_group( $current_user->ID ) : '';
$role_label = $is_logged_in ? edu_html_css_auth_role_label( $current_user ) : '';
$initials   = $is_logged_in ? edu_html_css_auth_initials( $name ) : '';
?>
<div class="container auth-page">
	<div class="auth-shell">
		<aside class="auth-aside">
			<span class="auth-aside__mark" aria-hidden="true"><?php echo edu_html_css_icon( 'graduation' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<p class="auth-aside__eyebrow">Учебный портал</p>
			<h2 class="auth-aside__title">Личный кабинет ученика</h2>
			<p class="auth-aside__text">Войдите в аккаунт, чтобы тренажёр в конце урока автоматически подставлял ваши ФИО и учебную группу. Данные всегда можно поправить прямо в форме проверки знаний.</p>
			<ul class="auth-aside__list">
				<li>Единый профиль ученика</li>
				<li>Автозаполнение формы тренажёра</li>
				<li>Быстрый доступ к курсам HTML и CSS</li>
			</ul>
			<p class="auth-aside__note">Учитель входит под учётной записью администратора и получает кнопку перехода в панель управления.</p>
		</aside>

		<section class="auth-card" aria-labelledby="auth-title">
			<?php if ( $error_text ) : ?>
				<div class="auth-alert auth-alert--error" role="alert"><?php echo esc_html( $error_text ); ?></div>
			<?php endif; ?>

			<?php if ( $notice_text ) : ?>
				<div class="auth-alert auth-alert--success" role="status"><?php echo esc_html( $notice_text ); ?></div>
			<?php endif; ?>

			<?php if ( $is_logged_in ) : ?>
				<div class="auth-account">
					<div class="auth-account__head">
						<span class="auth-account__avatar" aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
						<div class="auth-account__intro">
							<p class="auth-eyebrow">Личный кабинет</p>
							<h1 class="auth-account__name" id="auth-title"><?php echo esc_html( $name ); ?></h1>
							<span class="auth-account__role"><?php echo esc_html( $role_label ); ?></span>
						</div>
					</div>

					<dl class="auth-account__meta">
						<div>
							<dt>Логин</dt>
							<dd><?php echo esc_html( $current_user->user_login ); ?></dd>
						</div>
						<?php if ( $current_user->user_email ) : ?>
							<div>
								<dt>Email</dt>
								<dd><?php echo esc_html( $current_user->user_email ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $group ) : ?>
							<div>
								<dt>Учебная группа</dt>
								<dd><?php echo esc_html( $group ); ?></dd>
							</div>
						<?php endif; ?>
						<div>
							<dt>Роль</dt>
							<dd><?php echo esc_html( $role_label ); ?></dd>
						</div>
					</dl>

					<div class="auth-account__actions">
						<?php if ( current_user_can( 'manage_options' ) ) : ?>
							<a class="button button--primary" href="<?php echo esc_url( admin_url() ); ?>">Перейти в панель управления</a>
						<?php else : ?>
							<a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Продолжить обучение</a>
						<?php endif; ?>
						<a class="button button--secondary" href="<?php echo esc_url( edu_html_css_get_course_url( 'html' ) ); ?>">Курс HTML</a>
						<a class="button button--ghost" href="<?php echo esc_url( edu_html_css_get_logout_url() ); ?>">Выйти</a>
					</div>

					<p class="auth-account__hint">ФИО и учебная группа автоматически подставляются в блок проверки знаний в конце урока. Если данные изменились, их можно отредактировать в форме тренажёра.</p>
				</div>
			<?php else : ?>
				<div class="auth-head">
					<p class="auth-eyebrow">Доступ к порталу</p>
					<h1 class="auth-title" id="auth-title">Вход и регистрация</h1>
					<p class="auth-lead">Войдите в аккаунт ученика или создайте новый. Учитель использует учётную запись администратора WordPress.</p>
				</div>

				<div class="auth-tabs" role="tablist" aria-label="Вход и регистрация">
					<a class="auth-tab<?php echo 'login' === $mode ? ' is-active' : ''; ?>" href="<?php echo esc_url( edu_html_css_get_auth_url( 'login', $redirect_to ) ); ?>" role="tab" aria-selected="<?php echo 'login' === $mode ? 'true' : 'false'; ?>" aria-controls="auth-panel-login" data-auth-tab="login">Вход</a>
					<a class="auth-tab<?php echo 'register' === $mode ? ' is-active' : ''; ?>" href="<?php echo esc_url( edu_html_css_get_auth_url( 'register', $redirect_to ) ); ?>" role="tab" aria-selected="<?php echo 'register' === $mode ? 'true' : 'false'; ?>" aria-controls="auth-panel-register" data-auth-tab="register">Регистрация</a>
				</div>

				<div class="auth-panel" id="auth-panel-login" role="tabpanel" data-auth-panel="login"<?php echo 'login' !== $mode ? ' hidden' : ''; ?>>
					<form class="auth-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="edu_auth_login">
						<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">
						<?php wp_nonce_field( 'edu_auth_login', 'edu_auth_nonce' ); ?>
						<input type="text" name="edu_auth_hp" class="auth-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

						<div class="auth-field">
							<label for="auth-login">Логин или email</label>
							<input type="text" id="auth-login" name="identifier" value="<?php echo esc_attr( $prefill_login ); ?>" autocomplete="username" maxlength="100" placeholder="ivanov или ivanov@example.ru" required>
						</div>

						<div class="auth-field">
							<label for="auth-password">Пароль</label>
							<div class="auth-password">
								<input type="password" id="auth-password" name="password" autocomplete="current-password" placeholder="Введите пароль" required>
								<button type="button" class="auth-password__toggle" data-toggle-password aria-controls="auth-password" aria-pressed="false">Показать</button>
							</div>
						</div>

						<label class="auth-check">
							<input type="checkbox" name="remember" value="1" checked>
							<span>Запомнить меня на этом устройстве</span>
						</label>

						<button type="submit" class="button button--primary button--block auth-submit">Войти</button>
						<p class="auth-hint">Нет аккаунта? Откройте вкладку «Регистрация» — это займёт меньше минуты.</p>
					</form>
				</div>

				<div class="auth-panel" id="auth-panel-register" role="tabpanel" data-auth-panel="register"<?php echo 'register' !== $mode ? ' hidden' : ''; ?>>
					<form class="auth-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="edu_auth_register">
						<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">
						<?php wp_nonce_field( 'edu_auth_register', 'edu_auth_nonce' ); ?>
						<input type="text" name="edu_auth_hp" class="auth-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

						<div class="auth-field">
							<label for="auth-name">ФИО</label>
							<input type="text" id="auth-name" name="full_name" value="<?php echo esc_attr( $prefill_name ); ?>" autocomplete="name" maxlength="190" placeholder="Иванов Иван Иванович" required>
						</div>

						<div class="auth-field">
							<label for="auth-group">Учебная группа</label>
							<input type="text" id="auth-group" name="student_group" value="<?php echo esc_attr( $prefill_group ); ?>" autocomplete="organization" maxlength="100" placeholder="ИС-21" required>
						</div>

						<div class="auth-field">
							<label for="auth-register-login">Логин или email</label>
							<input type="text" id="auth-register-login" name="identifier" value="<?php echo esc_attr( $prefill_login ); ?>" autocomplete="username" maxlength="100" placeholder="ivanov или ivanov@example.ru" required>
							<p class="auth-hint">Если указать email, вход будет возможен по email. Логин — 3–60 символов.</p>
						</div>

						<div class="auth-field">
							<label for="auth-register-password">Пароль</label>
							<div class="auth-password">
								<input type="password" id="auth-register-password" name="password" autocomplete="new-password" minlength="6" placeholder="Не менее 6 символов" required>
								<button type="button" class="auth-password__toggle" data-toggle-password aria-controls="auth-register-password" aria-pressed="false">Показать</button>
							</div>
						</div>

						<div class="auth-field">
							<label for="auth-register-password-confirm">Повторите пароль</label>
							<input type="password" id="auth-register-password-confirm" name="password_confirm" autocomplete="new-password" minlength="6" placeholder="Повторите пароль" required>
						</div>

						<button type="submit" class="button button--primary button--block auth-submit">Зарегистрироваться</button>
						<p class="auth-hint">Новый аккаунт получает роль «Ученик». Учебная группа сохраняется в профиле и используется тренажёром.</p>
					</form>
				</div>
			<?php endif; ?>
		</section>
	</div>
</div>
<?php
get_footer();
