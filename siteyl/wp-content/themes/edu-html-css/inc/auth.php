<?php
/**
 * Регистрация, вход, выход и личный кабинет учеников и учителя.
 *
 * @package edu-html-css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ключи метаданных профиля.
 */
define( 'EDU_HTML_CSS_META_NAME', 'edu_student_name' );
define( 'EDU_HTML_CSS_META_GROUP', 'edu_student_group' );

/**
 * Слаг страницы входа и регистрации.
 */
define( 'EDU_HTML_CSS_AUTH_SLUG', 'account' );

/**
 * Возвращает ID страницы входа и регистрации.
 *
 * @return int
 */
function edu_html_css_get_auth_page_id() {
	$page_id = (int) get_option( 'edu_html_css_auth_page_id' );

	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return $page_id;
	}

	$page = get_page_by_path( EDU_HTML_CSS_AUTH_SLUG, OBJECT, 'page' );

	if ( $page && 'publish' === $page->post_status ) {
		update_option( 'edu_html_css_auth_page_id', (int) $page->ID );

		return (int) $page->ID;
	}

	return 0;
}

/**
 * Создаёт страницу входа при первом обращении, если её ещё нет.
 *
 * @return void
 */
function edu_html_css_maybe_create_auth_page() {
	if ( edu_html_css_get_auth_page_id() || ! function_exists( 'edu_html_css_ensure_page' ) ) {
		return;
	}

	$existing = get_page_by_path( EDU_HTML_CSS_AUTH_SLUG, OBJECT, 'page' );

	if ( $existing && 'publish' !== $existing->post_status ) {
		wp_update_post(
			array(
				'ID'          => (int) $existing->ID,
				'post_status' => 'publish',
			)
		);
	}

	$page_id = edu_html_css_ensure_page(
		array(
			'title'         => 'Вход и регистрация',
			'slug'          => EDU_HTML_CSS_AUTH_SLUG,
			'content'       => '',
			'menu_order'    => 4,
			'page_template' => 'page-auth.php',
			'meta'          => array(
				'_edu_page_type' => 'auth',
			),
		)
	);

	if ( $page_id ) {
		update_option( 'edu_html_css_auth_page_id', (int) $page_id );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'edu_html_css_maybe_create_auth_page', 20 );

/**
 * URL страницы входа / регистрации.
 *
 * @param string $mode     login|register|пустая строка.
 * @param string $redirect Куда вернуть пользователя после входа.
 * @return string
 */
function edu_html_css_get_auth_url( $mode = 'login', $redirect = '' ) {
	$page_id = edu_html_css_get_auth_page_id();
	$base    = $page_id ? get_permalink( $page_id ) : home_url( '/' . EDU_HTML_CSS_AUTH_SLUG . '/' );

	if ( ! $base ) {
		$base = home_url( '/' );
	}

	$args = array();

	if ( in_array( $mode, array( 'login', 'register' ), true ) ) {
		$args['auth'] = $mode;
	}

	if ( $redirect ) {
		$args['redirect_to'] = $redirect;
	}

	return $args ? add_query_arg( $args, $base ) : $base;
}

/**
 * Текущий адрес страницы для возврата после входа.
 *
 * @return string
 */
function edu_html_css_auth_current_url() {
	if ( is_page() && (int) get_queried_object_id() === edu_html_css_get_auth_page_id() ) {
		return home_url( '/' );
	}

	if ( is_singular() ) {
		$url = get_permalink();

		if ( $url ) {
			return $url;
		}
	}

	if ( is_front_page() ) {
		return home_url( '/' );
	}

	global $wp;

	if ( isset( $wp->request ) && '' !== $wp->request ) {
		return home_url( '/' . ltrim( $wp->request, '/' ) . '/' );
	}

	return home_url( '/' );
}

/**
 * Безопасный адрес возврата после входа.
 *
 * @param string $fallback Адрес по умолчанию.
 * @return string
 */
function edu_html_css_auth_redirect_target( $fallback = '' ) {
	$fallback = $fallback ? $fallback : home_url( '/' );
	$request  = isset( $_REQUEST['redirect_to'] ) ? wp_unslash( $_REQUEST['redirect_to'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$request  = is_string( $request ) ? trim( $request ) : '';

	if ( '' === $request ) {
		return $fallback;
	}

	return wp_validate_redirect( $request, $fallback );
}

/**
 * URL выхода с защитой одноразовым кодом.
 *
 * @return string
 */
function edu_html_css_get_logout_url() {
	$url = add_query_arg(
		array(
			'action'      => 'edu_auth_logout',
			'redirect_to' => edu_html_css_get_auth_url( 'login' ),
		),
		admin_url( 'admin-post.php' )
	);

	return wp_nonce_url( $url, 'edu_auth_logout' );
}

/**
 * ФИО пользователя.
 *
 * @param int $user_id ID пользователя.
 * @return string
 */
function edu_html_css_auth_user_name( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : (int) get_current_user_id();
	$name    = trim( (string) get_user_meta( $user_id, EDU_HTML_CSS_META_NAME, true ) );

	if ( '' === $name ) {
		$user = get_userdata( $user_id );

		if ( $user ) {
			$name = $user->display_name;
		}
	}

	return $name;
}

/**
 * Учебная группа пользователя.
 *
 * @param int $user_id ID пользователя.
 * @return string
 */
function edu_html_css_auth_user_group( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : (int) get_current_user_id();

	return trim( (string) get_user_meta( $user_id, EDU_HTML_CSS_META_GROUP, true ) );
}

/**
 * Название роли для интерфейса.
 *
 * @param WP_User|null $user Пользователь.
 * @return string
 */
function edu_html_css_auth_role_label( $user = null ) {
	$user = $user ? $user : wp_get_current_user();

	if ( ! $user || empty( $user->ID ) ) {
		return '';
	}

	if ( user_can( $user, 'manage_options' ) ) {
		return 'Учитель';
	}

	$roles = (array) $user->roles;

	if ( in_array( 'subscriber', $roles, true ) ) {
		return 'Ученик';
	}

	$role  = reset( $roles );
	$names = wp_roles()->get_names();

	if ( $role && isset( $names[ $role ] ) ) {
		return translate_user_role( $names[ $role ] );
	}

	return 'Пользователь';
}

/**
 * Инициалы для аватара.
 *
 * @param string $name Имя.
 * @return string
 */
function edu_html_css_auth_initials( $name ) {
	$name = trim( wp_strip_all_tags( (string) $name ) );

	if ( '' === $name ) {
		return '?';
	}

	$parts    = preg_split( '/\s+/u', $name );
	$initials = '';

	foreach ( array_slice( (array) $parts, 0, 2 ) as $part ) {
		if ( '' === $part ) {
			continue;
		}

		$letter    = function_exists( 'mb_substr' ) ? mb_substr( $part, 0, 1 ) : substr( $part, 0, 1 );
		$initials .= function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $letter ) : strtoupper( $letter );
	}

	return '' !== $initials ? $initials : '?';
}

/**
 * Разметка пунктов меню для гостя или авторизованного пользователя.
 *
 * @return string
 */
function edu_html_css_get_auth_menu_markup() {
	if ( is_user_logged_in() ) {
		$user     = wp_get_current_user();
		$name     = edu_html_css_auth_user_name( $user->ID );
		$group    = edu_html_css_auth_user_group( $user->ID );
		$role     = edu_html_css_auth_role_label( $user );
		$initials = edu_html_css_auth_initials( $name );
		$role_text = $role;

		if ( 'Ученик' === $role && '' !== $group ) {
			$role_text .= ' · ' . $group;
		}

		$html  = '<li class="menu-item site-nav__auth-item site-nav__auth-item--user">';
		$html .= '<a class="site-nav__user" href="' . esc_url( edu_html_css_get_auth_url( '' ) ) . '">';
		$html .= '<span class="site-nav__user-avatar" aria-hidden="true">' . esc_html( $initials ) . '</span>';
		$html .= '<span class="site-nav__user-info">';
		$html .= '<span class="site-nav__user-name">' . esc_html( $name ) . '</span>';
		$html .= '<span class="site-nav__user-role">' . esc_html( $role_text ) . '</span>';
		$html .= '</span>';
		$html .= '</a>';

		if ( current_user_can( 'manage_options' ) ) {
			$html .= '<a class="site-nav__auth-link site-nav__auth-link--admin" href="' . esc_url( admin_url() ) . '" aria-label="Перейти в панель управления">Панель</a>';
		}

		$html .= '<a class="site-nav__auth-link site-nav__auth-link--logout" href="' . esc_url( edu_html_css_get_logout_url() ) . '">Выйти</a>';
		$html .= '</li>';

		return $html;
	}

	$login_url    = edu_html_css_get_auth_url( 'login', edu_html_css_auth_current_url() );
	$register_url = edu_html_css_get_auth_url( 'register', edu_html_css_auth_current_url() );

	$html  = '<li class="menu-item site-nav__auth-item site-nav__auth-item--guest">';
	$html .= '<a class="site-nav__auth-link site-nav__auth-link--login" href="' . esc_url( $login_url ) . '">Войти</a>';
	$html .= '<a class="site-nav__auth-link site-nav__auth-link--register" href="' . esc_url( $register_url ) . '">Регистрация</a>';
	$html .= '</li>';

	return $html;
}

/**
 * Добавляет кнопки входа в главное меню.
 *
 * @param string   $items Разметка пунктов.
 * @param stdClass $args  Параметры меню.
 * @return string
 */
function edu_html_css_auth_menu_items( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	return $items . edu_html_css_get_auth_menu_markup();
}
add_filter( 'wp_nav_menu_items', 'edu_html_css_auth_menu_items', 10, 2 );

/**
 * Сообщение об ошибке по коду.
 *
 * @param string $code Код.
 * @return string
 */
function edu_html_css_auth_error_message( $code ) {
	$messages = array(
		'required'          => 'Заполните все обязательные поля.',
		'invalid_name'      => 'Укажите корректное ФИО (не более 190 символов).',
		'invalid_group'     => 'Укажите учебную группу (не более 100 символов).',
		'invalid_login'     => 'Логин должен содержать 3–60 латинских букв, цифр, точку, дефис или подчёркивание.',
		'invalid_email'     => 'Укажите корректный адрес электронной почты.',
		'login_exists'      => 'Пользователь с таким логином уже зарегистрирован.',
		'email_exists'      => 'Пользователь с таким email уже зарегистрирован.',
		'weak_password'     => 'Пароль должен содержать не менее 6 символов.',
		'password_mismatch' => 'Пароли не совпадают.',
		'login_failed'      => 'Неверный логин или пароль.',
		'too_many'          => 'Слишком много попыток входа. Попробуйте снова через 15 минут.',
		'spam'              => 'Запрос отклонён. Попробуйте ещё раз.',
		'session'           => 'Сессия истекла. Повторите попытку.',
		'generic'           => 'Не удалось выполнить действие. Попробуйте ещё раз.',
	);

	return isset( $messages[ $code ] ) ? $messages[ $code ] : $messages['generic'];
}

/**
 * Сообщение об успешном действии.
 *
 * @param string $code Код.
 * @return string
 */
function edu_html_css_auth_notice_message( $code ) {
	$messages = array(
		'registered' => 'Регистрация завершена. Вы вошли в личный кабинет ученика.',
		'logged_in'  => 'Вы успешно вошли в личный кабинет.',
		'logged_out' => 'Вы вышли из аккаунта.',
	);

	return isset( $messages[ $code ] ) ? $messages[ $code ] : '';
}

/**
 * Ключ ограничения попыток входа.
 *
 * @return string
 */
function edu_html_css_auth_throttle_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';

	return 'edu_auth_try_' . md5( $ip );
}

/**
 * Редирект на страницу входа с ошибкой.
 *
 * @param string $code Код ошибки.
 * @param string $mode login|register.
 * @param array  $data Данные для повторного заполнения формы.
 * @return void
 */
function edu_html_css_auth_error_redirect( $code, $mode = 'login', $data = array() ) {
	$args = array(
		'auth'           => in_array( $mode, array( 'login', 'register' ), true ) ? $mode : 'login',
		'edu_auth_error' => sanitize_key( $code ),
	);

	$requested = isset( $_POST['redirect_to'] ) ? wp_unslash( $_POST['redirect_to'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$requested = is_string( $requested ) ? trim( $requested ) : '';

	if ( '' !== $requested ) {
		$safe = wp_validate_redirect( $requested, '' );

		if ( $safe ) {
			$args['redirect_to'] = $safe;
		}
	}

	foreach ( $data as $key => $value ) {
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( '' !== $value ) {
			$args[ 'edu_auth_' . sanitize_key( $key ) ] = $value;
		}
	}

	wp_safe_redirect( add_query_arg( $args, edu_html_css_get_auth_url( $args['auth'] ) ) );
	exit;
}

/**
 * Если пользователь входил с главной, открывает личный кабинет с уведомлением.
 *
 * @param string $redirect Адрес возврата.
 * @return string
 */
function edu_html_css_auth_prepare_return( $redirect ) {
	$home = untrailingslashit( home_url( '/' ) );

	if ( untrailingslashit( $redirect ) === $home ) {
		return edu_html_css_get_auth_url( '' );
	}

	return $redirect;
}

/**
 * Редирект после успешного действия.
 *
 * @param string $notice   Код уведомления.
 * @param string $redirect Адрес возврата.
 * @return void
 */
function edu_html_css_auth_success_redirect( $notice, $redirect ) {
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );

	if ( $notice ) {
		$redirect = add_query_arg( 'edu_auth_notice', sanitize_key( $notice ), $redirect );
	}

	wp_safe_redirect( $redirect );
	exit;
}

/**
 * Обрабатывает вход.
 *
 * @return void
 */
function edu_html_css_handle_login() {
	if ( ! isset( $_POST['edu_auth_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['edu_auth_nonce'] ) ), 'edu_auth_login' ) ) {
		edu_html_css_auth_error_redirect( 'session', 'login' );
	}

	$redirect   = edu_html_css_auth_redirect_target( home_url( '/' ) );
	$identifier = isset( $_POST['identifier'] ) ? sanitize_text_field( wp_unslash( $_POST['identifier'] ) ) : '';
	$password   = isset( $_POST['password'] ) && is_string( $_POST['password'] ) ? wp_unslash( $_POST['password'] ) : '';
	$remember   = ! empty( $_POST['remember'] );

	if ( ! empty( $_POST['edu_auth_hp'] ) ) {
		edu_html_css_auth_error_redirect( 'spam', 'login' );
	}

	$throttle_key = edu_html_css_auth_throttle_key();
	$attempts     = (int) get_transient( $throttle_key );

	if ( $attempts >= 10 ) {
		edu_html_css_auth_error_redirect( 'too_many', 'login', array( 'login' => $identifier ) );
	}

	if ( '' === $identifier || '' === $password ) {
		edu_html_css_auth_error_redirect( 'required', 'login', array( 'login' => $identifier ) );
	}

	$user = false;

	if ( is_email( $identifier ) ) {
		$user = get_user_by( 'email', $identifier );
	}

	if ( ! $user ) {
		$user = get_user_by( 'login', $identifier );
	}

	if ( ! $user && ! is_email( $identifier ) ) {
		$user = get_user_by( 'email', $identifier );
	}

	if ( ! $user ) {
		set_transient( $throttle_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );
		edu_html_css_auth_error_redirect( 'login_failed', 'login', array( 'login' => $identifier ) );
	}

	$signon = wp_signon(
		array(
			'user_login'    => $user->user_login,
			'user_password' => $password,
			'remember'      => $remember,
		),
		is_ssl()
	);

	if ( is_wp_error( $signon ) ) {
		set_transient( $throttle_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );
		edu_html_css_auth_error_redirect( 'login_failed', 'login', array( 'login' => $identifier ) );
	}

	delete_transient( $throttle_key );

	edu_html_css_auth_success_redirect( 'logged_in', edu_html_css_auth_prepare_return( $redirect ) );
}
add_action( 'admin_post_nopriv_edu_auth_login', 'edu_html_css_handle_login' );
add_action( 'admin_post_edu_auth_login', 'edu_html_css_handle_login' );

/**
 * Обрабатывает регистрацию ученика.
 *
 * @return void
 */
function edu_html_css_handle_register() {
	if ( ! isset( $_POST['edu_auth_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['edu_auth_nonce'] ) ), 'edu_auth_register' ) ) {
		edu_html_css_auth_error_redirect( 'session', 'register' );
	}

	if ( ! apply_filters( 'edu_html_css_allow_registration', true ) ) {
		edu_html_css_auth_error_redirect( 'generic', 'register' );
	}

	$redirect  = edu_html_css_auth_redirect_target( home_url( '/' ) );
	$full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$group     = isset( $_POST['student_group'] ) ? sanitize_text_field( wp_unslash( $_POST['student_group'] ) ) : '';
	$login     = isset( $_POST['identifier'] ) ? sanitize_text_field( wp_unslash( $_POST['identifier'] ) ) : '';
	$password  = isset( $_POST['password'] ) && is_string( $_POST['password'] ) ? wp_unslash( $_POST['password'] ) : '';
	$password2 = isset( $_POST['password_confirm'] ) && is_string( $_POST['password_confirm'] ) ? wp_unslash( $_POST['password_confirm'] ) : '';
	$form_data = array(
		'name'  => $full_name,
		'group' => $group,
		'login' => $login,
	);

	if ( ! empty( $_POST['edu_auth_hp'] ) ) {
		edu_html_css_auth_error_redirect( 'spam', 'register', $form_data );
	}

	if ( '' === $full_name || '' === $group || '' === $login || '' === $password || '' === $password2 ) {
		edu_html_css_auth_error_redirect( 'required', 'register', $form_data );
	}

	$name_length  = function_exists( 'mb_strlen' ) ? mb_strlen( $full_name ) : strlen( $full_name );
	$group_length = function_exists( 'mb_strlen' ) ? mb_strlen( $group ) : strlen( $group );

	if ( $name_length > 190 ) {
		edu_html_css_auth_error_redirect( 'invalid_name', 'register', $form_data );
	}

	if ( $group_length > 100 ) {
		edu_html_css_auth_error_redirect( 'invalid_group', 'register', $form_data );
	}

	$password_length = function_exists( 'mb_strlen' ) ? mb_strlen( $password ) : strlen( $password );

	if ( $password_length < 6 ) {
		edu_html_css_auth_error_redirect( 'weak_password', 'register', $form_data );
	}

	if ( $password !== $password2 ) {
		edu_html_css_auth_error_redirect( 'password_mismatch', 'register', $form_data );
	}

	$email    = '';
	$username = '';

	if ( false !== strpos( $login, '@' ) && ! is_email( $login ) ) {
		edu_html_css_auth_error_redirect( 'invalid_email', 'register', $form_data );
	}

	if ( is_email( $login ) ) {
		if ( email_exists( $login ) ) {
			edu_html_css_auth_error_redirect( 'email_exists', 'register', $form_data );
		}

		$email = $login;
		$base  = sanitize_user( strtok( $login, '@' ), true );
		$base  = '' !== $base ? $base : 'student';

		$username = $base;
		$suffix   = 1;

		while ( username_exists( $username ) && $suffix < 1000 ) {
			$username = $base . $suffix;
			$suffix++;
		}
	} else {
		if ( ! preg_match( '/^[A-Za-z0-9._-]{3,60}$/', $login ) ) {
			edu_html_css_auth_error_redirect( 'invalid_login', 'register', $form_data );
		}

		if ( username_exists( $login ) ) {
			edu_html_css_auth_error_redirect( 'login_exists', 'register', $form_data );
		}

		$username = $login;
	}

	$user_id = wp_insert_user(
		array(
			'user_login'   => $username,
			'user_pass'    => $password,
			'user_email'   => $email,
			'display_name' => $full_name,
			'nickname'     => $full_name,
			'first_name'   => $full_name,
			'role'         => 'subscriber',
		)
	);

	if ( is_wp_error( $user_id ) ) {
		$error_code = $user_id->get_error_code();

		if ( in_array( $error_code, array( 'existing_user_login', 'existing_user_email', 'invalid_username', 'empty_user_login' ), true ) ) {
			edu_html_css_auth_error_redirect( 'login_exists', 'register', $form_data );
		}

		edu_html_css_auth_error_redirect( 'generic', 'register', $form_data );
	}

	update_user_meta( $user_id, EDU_HTML_CSS_META_NAME, $full_name );
	update_user_meta( $user_id, EDU_HTML_CSS_META_GROUP, $group );

	wp_set_current_user( (int) $user_id );
	wp_set_auth_cookie( (int) $user_id, true, is_ssl() );

	$user = get_userdata( (int) $user_id );

	if ( $user ) {
		do_action( 'wp_login', $user->user_login, $user );
	}

	edu_html_css_auth_success_redirect( 'registered', edu_html_css_auth_prepare_return( $redirect ) );
}
add_action( 'admin_post_nopriv_edu_auth_register', 'edu_html_css_handle_register' );
add_action( 'admin_post_edu_auth_register', 'edu_html_css_handle_register' );

/**
 * Обрабатывает выход.
 *
 * @return void
 */
function edu_html_css_handle_logout() {
	check_admin_referer( 'edu_auth_logout' );

	wp_logout();

	$redirect = isset( $_REQUEST['redirect_to'] ) ? wp_unslash( $_REQUEST['redirect_to'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );

	wp_safe_redirect( add_query_arg( 'edu_auth_notice', 'logged_out', $redirect ) );
	exit;
}
add_action( 'admin_post_edu_auth_logout', 'edu_html_css_handle_logout' );
add_action( 'admin_post_nopriv_edu_auth_logout', 'edu_html_css_handle_logout' );

/**
 * Поля профиля пользователя в админ-панели.
 *
 * @param WP_User $user Пользователь.
 * @return void
 */
function edu_html_css_auth_profile_fields( $user ) {
	if ( ! current_user_can( 'edit_user', $user->ID ) ) {
		return;
	}

	$name  = get_user_meta( $user->ID, EDU_HTML_CSS_META_NAME, true );
	$group = get_user_meta( $user->ID, EDU_HTML_CSS_META_GROUP, true );
	?>
	<h2>Учебные данные</h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="edu_student_name">ФИО</label></th>
			<td>
				<input type="text" name="edu_student_name" id="edu_student_name" value="<?php echo esc_attr( $name ); ?>" class="regular-text" maxlength="190">
				<p class="description">Подставляется в тренажёр при проверке знаний.</p>
			</td>
		</tr>
		<tr>
			<th><label for="edu_student_group">Учебная группа</label></th>
			<td>
				<input type="text" name="edu_student_group" id="edu_student_group" value="<?php echo esc_attr( $group ); ?>" class="regular-text" maxlength="100">
				<p class="description">Например: ИС-21.</p>
			</td>
		</tr>
	</table>
	<?php
}
add_action( 'show_user_profile', 'edu_html_css_auth_profile_fields' );
add_action( 'edit_user_profile', 'edu_html_css_auth_profile_fields' );

/**
 * Сохраняет учебные данные профиля.
 *
 * @param int $user_id ID пользователя.
 * @return void
 */
function edu_html_css_auth_save_profile_fields( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	if ( isset( $_POST['edu_student_name'] ) ) {
		update_user_meta( $user_id, EDU_HTML_CSS_META_NAME, sanitize_text_field( wp_unslash( $_POST['edu_student_name'] ) ) );
	}

	if ( isset( $_POST['edu_student_group'] ) ) {
		update_user_meta( $user_id, EDU_HTML_CSS_META_GROUP, sanitize_text_field( wp_unslash( $_POST['edu_student_group'] ) ) );
	}
}
add_action( 'personal_options_update', 'edu_html_css_auth_save_profile_fields' );
add_action( 'edit_user_profile_update', 'edu_html_css_auth_save_profile_fields' );

/**
 * Колонка «Учебная группа» в списке пользователей.
 *
 * @param array $columns Колонки.
 * @return array
 */
function edu_html_css_auth_users_columns( $columns ) {
	$columns['edu_student_group'] = 'Учебная группа';

	return $columns;
}
add_filter( 'manage_users_columns', 'edu_html_css_auth_users_columns' );

/**
 * Выводит значение колонки «Учебная группа».
 *
 * @param string $value   Значение.
 * @param string $column  Колонка.
 * @param int    $user_id ID пользователя.
 * @return string
 */
function edu_html_css_auth_users_column_value( $value, $column, $user_id ) {
	if ( 'edu_student_group' === $column ) {
		return esc_html( (string) get_user_meta( $user_id, EDU_HTML_CSS_META_GROUP, true ) );
	}

	return $value;
}
add_filter( 'manage_users_custom_column', 'edu_html_css_auth_users_column_value', 10, 3 );
