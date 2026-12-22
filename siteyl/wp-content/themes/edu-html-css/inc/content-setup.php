<?php
/**
 * Создание демонстрационной структуры портала при активации темы.
 *
 * @package edu-html-css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Версия структуры контента. Позволяет безопасно дополнять демо-контент.
 */
define( 'EDU_HTML_CSS_CONTENT_VERSION', '3.3.0' );

/**
 * Создаёт или обновляет страницу.
 *
 * @param array $args Параметры страницы.
 * @return int ID страницы.
 */
function edu_html_css_ensure_page( $args ) {
	$defaults = array(
		'title'          => '',
		'slug'           => '',
		'content'        => '',
		'parent'         => 0,
		'menu_order'     => 0,
		'page_template'  => '',
		'update_content' => false,
		'meta'           => array(),
	);

	$args = wp_parse_args( $args, $defaults );
	$path = $args['slug'];

	if ( $args['parent'] ) {
		$parent = get_post( $args['parent'] );
		if ( $parent ) {
			$path = $parent->post_name . '/' . $args['slug'];
		}
	}

	$existing = get_page_by_path( $path, OBJECT, 'page' );

	if ( $existing ) {
		$page_id = (int) $existing->ID;

		$update = array(
			'ID'         => $page_id,
			'menu_order' => (int) $args['menu_order'],
		);

		if ( $args['update_content'] && '' !== trim( (string) $args['content'] ) ) {
			$update['post_content'] = $args['content'];
		}

		if ( $args['page_template'] ) {
			$update['page_template'] = $args['page_template'];
		}

		wp_update_post( $update );
	} else {
		$page_id = wp_insert_post(
			array(
				'post_title'    => $args['title'],
				'post_name'     => $args['slug'],
				'post_content'  => $args['content'],
				'post_status'   => 'publish',
				'post_type'     => 'page',
				'post_parent'   => (int) $args['parent'],
				'menu_order'    => (int) $args['menu_order'],
				'page_template' => $args['page_template'],
			),
			true
		);

		if ( is_wp_error( $page_id ) ) {
			return 0;
		}
	}

	foreach ( $args['meta'] as $key => $value ) {
		update_post_meta( $page_id, $key, $value );
	}

	if ( $args['page_template'] ) {
		update_post_meta( $page_id, '_wp_page_template', $args['page_template'] );
	}

	return (int) $page_id;
}

/**
 * Находит страницу курса по ключу.
 *
 * @param string $course html|css.
 * @return int
 */
function edu_html_css_get_course_page_id( $course ) {
	$course_data = edu_html_css_get_course( $course );

	if ( ! $course_data ) {
		return 0;
	}

	$page = get_page_by_path( $course_data['slug'], OBJECT, 'page' );

	return $page ? (int) $page->ID : 0;
}

/**
 * Находит страницу урока.
 *
 * @param string $course html|css.
 * @param int    $lesson_num Номер урока.
 * @return int
 */
function edu_html_css_get_lesson_page_id( $course, $lesson_num ) {
	$course_page_id = edu_html_css_get_course_page_id( $course );
	$course_data    = edu_html_css_get_course( $course );

	if ( ! $course_page_id || ! $course_data ) {
		return 0;
	}

	$slug = 'urok-' . (int) $lesson_num;
	$page = get_page_by_path( $course_data['slug'] . '/' . $slug, OBJECT, 'page' );

	if ( $page && (int) $page->post_parent === $course_page_id ) {
		return (int) $page->ID;
	}

	// Резервный поиск по мета-полю, если страница была перемещена.
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_edu_course',
			'meta_value'     => $course,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => '_edu_lesson_num',
					'value' => (int) $lesson_num,
					'type'  => 'NUMERIC',
				),
			),
		)
	);

	return ! empty( $pages ) ? (int) $pages[0] : 0;
}

/**
 * Пункт меню «Инструменты → Обновление контента портала».
 *
 * @return void
 */
function edu_html_css_content_admin_menu() {
	add_management_page(
		'Обновление контента портала',
		'Обновление контента',
		'manage_options',
		'edu-html-css-content',
		'edu_html_css_content_admin_page'
	);
}
add_action( 'admin_menu', 'edu_html_css_content_admin_menu' );

/**
 * Страница с кнопкой принудительного обновления уроков.
 *
 * @return void
 */
function edu_html_css_content_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$curriculum   = edu_html_css_get_curriculum();
	$html_count   = isset( $curriculum['html']['lessons'] ) ? count( $curriculum['html']['lessons'] ) : 0;
	$css_count    = isset( $curriculum['css']['lessons'] ) ? count( $curriculum['css']['lessons'] ) : 0;
	$version      = get_option( 'edu_html_css_content_version', '—' );
	$updated      = isset( $_GET['edu_updated'] ) ? sanitize_text_field( wp_unslash( $_GET['edu_updated'] ) ) : '';
	?>
	<div class="wrap">
		<h1>Обновление контента портала</h1>

		<?php if ( '1' === $updated ) : ?>
			<div class="notice notice-success is-dismissible"><p><strong>Готово.</strong> Страницы курсов и уроков обновлены в базе данных WordPress.</p></div>
		<?php elseif ( 'error' === $updated ) : ?>
			<div class="notice notice-error is-dismissible"><p><strong>Ошибка.</strong> Не удалось обновить контент. Проверьте права доступа и повторите попытку.</p></div>
		<?php endif; ?>

		<p>Кнопка заново собирает страницы курсов и все 24 урока из файлов темы и записывает актуальный теоретический материал в базу данных WordPress. Используйте её после обновления файлов уроков HTML или CSS.</p>

		<table class="widefat striped" style="max-width:720px;margin:16px 0 24px;">
			<tbody>
				<tr>
					<td><strong>Версия контента в базе</strong></td>
					<td><?php echo esc_html( $version ); ?></td>
				</tr>
				<tr>
					<td><strong>Версия контента в теме</strong></td>
					<td><?php echo esc_html( EDU_HTML_CSS_CONTENT_VERSION ); ?></td>
				</tr>
				<tr>
					<td><strong>Уроков HTML</strong></td>
					<td><?php echo esc_html( $html_count ); ?></td>
				</tr>
				<tr>
					<td><strong>Уроков CSS</strong></td>
					<td><?php echo esc_html( $css_count ); ?></td>
				</tr>
			</tbody>
		</table>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="edu_html_css_refresh_content">
			<?php wp_nonce_field( 'edu_html_css_refresh_content', 'edu_html_css_nonce' ); ?>
			<?php submit_button( 'Обновить контент уроков', 'primary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/**
 * Обработчик кнопки принудительного обновления контента.
 *
 * @return void
 */
function edu_html_css_handle_content_refresh() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Недостаточно прав для обновления контента.' );
	}

	check_admin_referer( 'edu_html_css_refresh_content', 'edu_html_css_nonce' );

	delete_option( 'edu_html_css_content_version' );
	edu_html_css_ensure_content();

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'        => 'edu-html-css-content',
				'edu_updated' => '1',
			),
			admin_url( 'tools.php' )
		)
	);
	exit;
}
add_action( 'admin_post_edu_html_css_refresh_content', 'edu_html_css_handle_content_refresh' );

/**
 * Создаёт главную, страницы курсов, 24 урока и главное меню.
 *
 * @return void
 */
function edu_html_css_ensure_content() {
	$curriculum      = edu_html_css_get_curriculum();
	$refresh_content = get_option( 'edu_html_css_content_version' ) !== EDU_HTML_CSS_CONTENT_VERSION;

	$front_id = edu_html_css_ensure_page(
		array(
			'title'      => 'Главная',
			'slug'       => 'glavnaya',
			'content'    => '',
			'menu_order' => 0,
			'meta'       => array(
				'_edu_page_type' => 'front',
			),
		)
	);

	if ( $front_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
	}

	$menu_items = array();

	foreach ( $curriculum as $course_key => $course_data ) {
		$course_page_id = edu_html_css_ensure_page(
			array(
				'title'         => $course_data['title'],
				'slug'          => $course_data['slug'],
				'content'       => '',
				'menu_order'    => 'html' === $course_key ? 1 : 2,
				'page_template' => 'page-course.php',
				'meta'          => array(
					'_edu_course'    => $course_key,
					'_edu_page_type' => 'course',
				),
			)
		);

		if ( ! $course_page_id ) {
			continue;
		}

		$menu_items[ $course_key ] = $course_page_id;

		foreach ( $course_data['lessons'] as $index => $lesson ) {
			$lesson_num = $index + 1;
			$lesson_id  = edu_html_css_ensure_page(
				array(
					'title'          => $lesson['title'],
					'slug'           => 'urok-' . $lesson_num,
					'content'        => edu_html_css_build_lesson_content( $lesson ),
					'parent'         => $course_page_id,
					'menu_order'     => $lesson_num,
					'update_content' => $refresh_content,
					'meta'           => array(
						'_edu_course'             => $course_key,
						'_edu_lesson_num'         => $lesson_num,
						'_edu_lesson_description' => $lesson['description'],
						'_edu_page_type'          => 'lesson',
					),
				)
			);

			if ( $lesson_id ) {
				update_post_meta( $lesson_id, '_edu_course_page_id', $course_page_id );
			}
		}
	}

	// Страница встроенной справки. Открывается по адресу /help/.
	$help_id = edu_html_css_ensure_page(
		array(
			'title'         => 'Справка',
			'slug'          => 'help',
			'content'       => '',
			'menu_order'    => 3,
			'page_template' => 'page-help.php',
			'meta'          => array(
				'_edu_page_type' => 'help',
			),
		)
	);

	// Страница входа и регистрации. Открывается по адресу /account/.
	$auth_id = edu_html_css_ensure_page(
		array(
			'title'         => 'Вход и регистрация',
			'slug'          => 'account',
			'content'       => '',
			'menu_order'    => 4,
			'page_template' => 'page-auth.php',
			'meta'          => array(
				'_edu_page_type' => 'auth',
			),
		)
	);

	if ( $auth_id ) {
		update_option( 'edu_html_css_auth_page_id', $auth_id );
	}

	// Официальное название портала.
	if ( ! get_option( 'edu_html_css_branding_set' ) ) {
		update_option( 'blogname', 'Электронное учебное пособие по HTML и CSS' );
		update_option( 'blogdescription', 'Учебный портал по веб-технологиям' );
		update_option( 'edu_html_css_branding_set', 1 );
	}

	// Главное меню.
	$menu_name = 'Основное меню';
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu->term_id;
	}

	if ( $menu_id && ! is_wp_error( $menu_id ) ) {
		$existing_items = wp_get_nav_menu_items( $menu_id );
		$existing_ids   = array();

		if ( $existing_items ) {
			foreach ( $existing_items as $item ) {
				if ( 'post_type' === $item->type && 'page' === $item->object ) {
					$existing_ids[] = (int) $item->object_id;
				}
			}
		}

		$ordered_items = array( $front_id, isset( $menu_items['html'] ) ? $menu_items['html'] : 0, isset( $menu_items['css'] ) ? $menu_items['css'] : 0, $help_id );

		foreach ( $ordered_items as $position => $page_id ) {
			if ( ! $page_id || in_array( (int) $page_id, $existing_ids, true ) ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => get_the_title( $page_id ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => (int) $page_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position + 1,
				)
			);
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = (int) $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	update_option( 'edu_html_css_content_version', EDU_HTML_CSS_CONTENT_VERSION );

	flush_rewrite_rules( false );
}
