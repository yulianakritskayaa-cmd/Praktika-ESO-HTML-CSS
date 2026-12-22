<?php
/**
 * Встроенная справочная система портала.
 *
 * Страница «Справка» создаётся автоматически при активации темы и обновлении
 * контента. Если запись была удалена, адрес /help/ всё равно открывает шаблон
 * page-help.php через резервный обработчик 404.
 *
 * @package edu-html-css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ID страницы справки.
 *
 * @return int
 */
function edu_html_css_get_help_page_id() {
	static $help_page_id = null;

	if ( null !== $help_page_id ) {
		return $help_page_id;
	}

	$page         = get_page_by_path( 'help', OBJECT, 'page' );
	$help_page_id = $page ? (int) $page->ID : 0;

	return $help_page_id;
}

/**
 * Проверяет, есть ли совместимый маршрут /help/ в корне сайта.
 *
 * @return bool
 */
function edu_html_css_has_help_route() {
	return file_exists( trailingslashit( ABSPATH ) . 'help/index.php' );
}

/**
 * Красивый адрес /help/ для страницы справки.
 *
 * Если маршрут доступен, ссылки ведут на /help/ даже при отключённых
 * постоянных ссылках. В остальных случаях используется обычный permalink.
 *
 * @param string $link    Ссылка страницы.
 * @param int    $post_id ID страницы.
 * @return string
 */
function edu_html_css_help_page_link( $link, $post_id ) {
	if ( (int) $post_id === edu_html_css_get_help_page_id() && edu_html_css_has_help_route() ) {
		return home_url( '/help/' );
	}

	return $link;
}
add_filter( 'page_link', 'edu_html_css_help_page_link', 10, 2 );

/**
 * URL страницы справки.
 *
 * @return string
 */
function edu_html_css_get_help_url() {
	$page_id = edu_html_css_get_help_page_id();

	return $page_id ? get_permalink( $page_id ) : home_url( '/help/' );
}

/**
 * Путь текущего запроса относительно адреса сайта.
 *
 * @return string
 */
function edu_html_css_get_request_path() {
	if ( isset( $GLOBALS['wp'] ) && ! empty( $GLOBALS['wp']->request ) ) {
		return trim( (string) $GLOBALS['wp']->request, '/' );
	}

	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return '';
	}

	$path      = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );

	if ( $home_path && '/' !== $home_path && 0 === strpos( $path, $home_path ) ) {
		$path = substr( $path, strlen( $home_path ) );
	}

	return trim( $path, '/' );
}

/**
 * Запрошен ли адрес /help/.
 *
 * @return bool
 */
function edu_html_css_is_help_path() {
	return 'help' === edu_html_css_get_request_path();
}

/**
 * Регистрирует служебный параметр маршрута /help/.
 *
 * @param array $vars Публичные query-переменные.
 * @return array
 */
function edu_html_css_help_query_vars( $vars ) {
	$vars[] = 'edu_help';

	return $vars;
}
add_filter( 'query_vars', 'edu_html_css_help_query_vars' );

/**
 * Открывается ли сейчас страница справки.
 *
 * @return bool
 */
function edu_html_css_is_help_request() {
	if ( is_page( 'help' ) || is_page_template( 'page-help.php' ) || get_query_var( 'edu_help' ) ) {
		return true;
	}

	if ( is_404() && edu_html_css_is_help_path() ) {
		return true;
	}

	return false;
}

/**
 * Резервный шаблон для /help/, если страница ещё не создана или удалена.
 *
 * @param string $template Шаблон WordPress.
 * @return string
 */
function edu_html_css_help_template_include( $template ) {
	if ( ! get_query_var( 'edu_help' ) && ( ! is_404() || ! edu_html_css_is_help_path() ) ) {
		return $template;
	}

	$help_template = locate_template( 'page-help.php' );

	if ( ! $help_template ) {
		return $template;
	}

	global $wp_query;

	$wp_query->is_404        = false;
	$wp_query->is_home       = false;
	$wp_query->is_front_page = false;
	status_header( 200 );

	return $help_template;
}
add_filter( 'template_include', 'edu_html_css_help_template_include' );

/**
 * Заголовок вкладки для резервного варианта /help/.
 *
 * @param array $parts Части заголовка.
 * @return array
 */
function edu_html_css_help_document_title( $parts ) {
	if ( edu_html_css_is_help_request() && ! is_page( 'help' ) ) {
		$parts['title'] = 'Справка';
	}

	return $parts;
}
add_filter( 'document_title_parts', 'edu_html_css_help_document_title' );

/**
 * Добавляет пункт «Справка» в основное меню, если его там ещё нет.
 *
 * Благодаря этому ссылка появляется и в обычной шапке, и в мобильном
 * бургер-меню, которое использует то же самое меню.
 *
 * @param string   $items Разметка пунктов меню.
 * @param stdClass $args  Аргументы wp_nav_menu().
 * @return string
 */
function edu_html_css_add_help_menu_item( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	$url = edu_html_css_get_help_url();

	if ( false !== strpos( $items, 'href="' . esc_url( $url ) . '"' ) ) {
		return $items;
	}

	$classes = 'menu-item menu-item-type-post_type menu-item-object-page menu-item-help';

	if ( edu_html_css_is_help_request() ) {
		$classes .= ' current_page_item current-menu-item';
	}

	$aria = edu_html_css_is_help_request() ? ' aria-current="page"' : '';

	return $items . '<li class="' . esc_attr( $classes ) . '"><a href="' . esc_url( $url ) . '"' . $aria . '>Справка</a></li>';
}
add_filter( 'wp_nav_menu_items', 'edu_html_css_add_help_menu_item', 10, 2 );

/**
 * Проверяет, относится ли пункт меню к странице справки.
 *
 * @param object $menu_item Пункт меню.
 * @return bool
 */
function edu_html_css_is_help_menu_item( $menu_item ) {
	return isset( $menu_item->object, $menu_item->object_id )
		&& 'page' === $menu_item->object
		&& (int) $menu_item->object_id === edu_html_css_get_help_page_id();
}

/**
 * Подсвечивает пункт «Справка» на резервном маршруте /help/.
 *
 * @param array    $classes Классы пункта меню.
 * @param object   $menu_item Пункт меню.
 * @param stdClass $args Аргументы меню.
 * @param int      $depth Уровень вложенности.
 * @return array
 */
function edu_html_css_help_menu_classes( $classes, $menu_item, $args, $depth ) {
	unset( $depth );

	if ( ! empty( $args->theme_location ) && 'primary' === $args->theme_location && edu_html_css_is_help_menu_item( $menu_item ) && edu_html_css_is_help_request() ) {
		$classes[] = 'current_page_item';
		$classes[] = 'current-menu-item';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'edu_html_css_help_menu_classes', 10, 4 );

/**
 * Добавляет aria-current на резервном маршруте /help/.
 *
 * @param array    $atts Атрибуты ссылки.
 * @param object   $menu_item Пункт меню.
 * @param stdClass $args Аргументы меню.
 * @param int      $depth Уровень вложенности.
 * @return array
 */
function edu_html_css_help_menu_link_atts( $atts, $menu_item, $args, $depth ) {
	unset( $depth );

	if ( ! empty( $args->theme_location ) && 'primary' === $args->theme_location && edu_html_css_is_help_menu_item( $menu_item ) && edu_html_css_is_help_request() ) {
		$atts['aria-current'] = 'page';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'edu_html_css_help_menu_link_atts', 10, 4 );
