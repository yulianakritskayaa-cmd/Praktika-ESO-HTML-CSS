<?php
/**
 * Ограничение доступа гостей к урокам и списку уроков курса.
 *
 * @package edu-html-css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Возвращает карточку с предложением войти или зарегистрироваться.
 *
 * Используется вместо содержимого урока и программы курса для гостей.
 *
 * @param array $args Параметры карточки: eyebrow, title, redirect.
 * @return string
 */
function edu_html_css_get_access_card( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'eyebrow'  => 'Учебные материалы',
			'title'    => '',
			'redirect' => '',
		)
	);

	$redirect     = $args['redirect'] ? $args['redirect'] : edu_html_css_auth_current_url();
	$login_url    = edu_html_css_get_auth_url( 'login', $redirect );
	$register_url = edu_html_css_get_auth_url( 'register', $redirect );
	$uid          = wp_unique_id( 'edu-access-' );

	$html  = '<section class="access-gate" aria-labelledby="' . esc_attr( $uid ) . '-title">';
	$html .= '<div class="container">';
	$html .= '<div class="access-gate__card">';
	$html .= '<span class="access-gate__icon" aria-hidden="true">' . edu_html_css_icon( 'graduation' ) . '</span>';
	$html .= '<p class="access-gate__eyebrow">' . esc_html( $args['eyebrow'] ) . '</p>';
	$html .= '<h1 class="access-gate__title" id="' . esc_attr( $uid ) . '-title">' . esc_html( $args['title'] ? $args['title'] : 'Материалы доступны после входа' ) . '</h1>';
	$html .= '<p class="access-gate__text">Для изучения уроков и прохождения проверочных заданий необходимо войти в систему или зарегистрироваться</p>';
	$html .= '<div class="access-gate__actions">';
	$html .= '<a class="button button--primary access-gate__button" href="' . esc_url( $login_url ) . '">Войти</a>';
	$html .= '<a class="button button--secondary access-gate__button" href="' . esc_url( $register_url ) . '">Зарегистрироваться</a>';
	$html .= '</div>';
	$html .= '<p class="access-gate__hint">После входа или регистрации вы автоматически вернётесь на эту страницу.</p>';
	$html .= '</div>';
	$html .= '</div>';
	$html .= '</section>';

	return $html;
}
