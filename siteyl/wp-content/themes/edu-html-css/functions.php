<?php
/**
 * Функции темы «Электронное учебное пособие по HTML и CSS».
 *
 * @package edu-html-css
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/curriculum.php';
require_once get_template_directory() . '/inc/content-setup.php';
require_once get_template_directory() . '/inc/help.php';
require_once get_template_directory() . '/inc/auth.php';
require_once get_template_directory() . '/inc/access.php';

/**
 * Базовая настройка темы.
 *
 * @return void
 */
function edu_html_css_setup() {
	load_theme_textdomain( 'edu-html-css', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 64,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => 'Основное меню',
			'footer'  => 'Меню в подвале',
		)
	);
}
add_action( 'after_setup_theme', 'edu_html_css_setup' );

/**
 * Подключение стилей и скриптов.
 *
 * @return void
 */
function edu_html_css_assets() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'edu-html-css-style',
		get_stylesheet_uri(),
		array(),
		file_exists( $theme_dir . '/style.css' ) ? filemtime( $theme_dir . '/style.css' ) : '1.0.0'
	);

	wp_enqueue_style(
		'edu-html-css-auth',
		$theme_uri . '/assets/css/auth.css',
		array( 'edu-html-css-style' ),
		file_exists( $theme_dir . '/assets/css/auth.css' ) ? filemtime( $theme_dir . '/assets/css/auth.css' ) : '1.0.0'
	);

	wp_enqueue_script(
		'edu-html-css-theme',
		$theme_uri . '/assets/js/theme.js',
		array(),
		file_exists( $theme_dir . '/assets/js/theme.js' ) ? filemtime( $theme_dir . '/assets/js/theme.js' ) : '1.0.0',
		true
	);

	if ( is_page_template( 'page-auth.php' ) || ( is_page() && (int) get_queried_object_id() === edu_html_css_get_auth_page_id() ) ) {
		wp_enqueue_script(
			'edu-html-css-auth',
			$theme_uri . '/assets/js/auth.js',
			array(),
			file_exists( $theme_dir . '/assets/js/auth.js' ) ? filemtime( $theme_dir . '/assets/js/auth.js' ) : '1.0.0',
			true
		);
	}

	if ( edu_html_css_is_help_request() ) {
		wp_enqueue_script(
			'edu-html-css-help',
			$theme_uri . '/assets/js/help.js',
			array(),
			file_exists( $theme_dir . '/assets/js/help.js' ) ? filemtime( $theme_dir . '/assets/js/help.js' ) : '1.0.0',
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'edu_html_css_assets' );

/**
 * Классы body.
 *
 * @param array $classes Классы.
 * @return array
 */
function edu_html_css_body_classes( $classes ) {
	$classes[] = 'edu-portal';

	if ( edu_html_css_is_help_request() ) {
		$classes[] = 'edu-help-page';
	}

	$context = edu_html_css_get_lesson_context();
	if ( $context ) {
		$classes[] = 'edu-lesson-page';
		$classes[] = 'edu-course-' . $context['course'];
	} elseif ( is_page() ) {
		$course = get_post_meta( get_the_ID(), '_edu_course', true );
		if ( $course ) {
			$classes[] = 'edu-course-' . sanitize_html_class( $course );
		}
	}

	return $classes;
}
add_filter( 'body_class', 'edu_html_css_body_classes' );

/**
 * Длина анонса.
 *
 * @return int
 */
function edu_html_css_excerpt_length() {
	return 26;
}
add_filter( 'excerpt_length', 'edu_html_css_excerpt_length' );

/**
 * Многоточие анонса.
 *
 * @return string
 */
function edu_html_css_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'edu_html_css_excerpt_more' );

/**
 * Контекст урока для текущей или указанной страницы.
 *
 * @param int|null $post_id ID страницы.
 * @return array|null
 */
function edu_html_css_get_lesson_context( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return null;
	}

	$course = get_post_meta( $post_id, '_edu_course', true );
	$number = (int) get_post_meta( $post_id, '_edu_lesson_num', true );

	if ( ! in_array( $course, array( 'html', 'css' ), true ) || $number < 1 ) {
		return null;
	}

	$course_data = edu_html_css_get_course( $course );
	$lesson      = edu_html_css_get_lesson( $course, $number );

	if ( ! $course_data || ! $lesson ) {
		return null;
	}

	$course_page_id = (int) get_post_meta( $post_id, '_edu_course_page_id', true );
	if ( ! $course_page_id ) {
		$course_page_id = edu_html_css_get_course_page_id( $course );
	}

	return array(
		'post_id'        => $post_id,
		'course'         => $course,
		'course_data'    => $course_data,
		'course_page_id' => $course_page_id,
		'course_url'     => $course_page_id ? get_permalink( $course_page_id ) : home_url( '/' ),
		'lesson_num'     => $number,
		'lesson'         => $lesson,
		'lesson_count'   => count( $course_data['lessons'] ),
	);
}

/**
 * URL страницы курса.
 *
 * @param string $course html|css.
 * @return string
 */
function edu_html_css_get_course_url( $course ) {
	$page_id = edu_html_css_get_course_page_id( $course );

	return $page_id ? get_permalink( $page_id ) : home_url( '/' );
}

/**
 * URL урока.
 *
 * @param string $course html|css.
 * @param int    $lesson_num Номер урока.
 * @return string
 */
function edu_html_css_get_lesson_url( $course, $lesson_num ) {
	$page_id = edu_html_css_get_lesson_page_id( $course, $lesson_num );

	return $page_id ? get_permalink( $page_id ) : edu_html_css_get_course_url( $course );
}

/**
 * Список уроков курса с ссылками.
 *
 * @param string $course html|css.
 * @return array
 */
function edu_html_css_get_course_lessons( $course ) {
	$course_data = edu_html_css_get_course( $course );
	$lessons     = array();

	if ( ! $course_data ) {
		return $lessons;
	}

	foreach ( $course_data['lessons'] as $index => $lesson ) {
		$number  = $index + 1;
		$page_id = edu_html_css_get_lesson_page_id( $course, $number );

		$lessons[] = array(
			'number'      => $number,
			'title'       => $lesson['title'],
			'description' => $lesson['description'],
			'url'         => $page_id ? get_permalink( $page_id ) : edu_html_css_get_course_url( $course ),
			'page_id'     => $page_id,
		);
	}

	return $lessons;
}

/**
 * Автоматически добавляет блок проверки знаний в конец урока.
 *
 * @param string $content Содержимое страницы.
 * @return string
 */
function edu_html_css_append_tutor( $content ) {
	if ( ! is_singular( 'page' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$context = edu_html_css_get_lesson_context();

	if ( ! $context || ! is_user_logged_in() || ! shortcode_exists( 'edu_tutor' ) ) {
		return $content;
	}

	if ( false !== strpos( $content, '[edu_tutor' ) ) {
		return $content;
	}

	$shortcode = sprintf(
		'[edu_tutor course="%s" lesson="%d"]',
		esc_attr( $context['course'] ),
		(int) $context['lesson_num']
	);

	return $content . '<div class="lesson-tutor-wrap">' . do_shortcode( $shortcode ) . '</div>';
}
add_filter( 'the_content', 'edu_html_css_append_tutor', 20 );

/**
 * Хлебные крошки.
 *
 * @return void
 */
function edu_html_css_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$context = edu_html_css_get_lesson_context();
	?>
	<nav class="breadcrumbs" aria-label="Хлебные крошки">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a>
		<span class="breadcrumbs__sep" aria-hidden="true">/</span>

		<?php if ( $context ) : ?>
			<a href="<?php echo esc_url( $context['course_url'] ); ?>"><?php echo esc_html( $context['course_data']['title'] ); ?></a>
			<span class="breadcrumbs__sep" aria-hidden="true">/</span>
			<span aria-current="page">Урок <?php echo esc_html( $context['lesson_num'] ); ?></span>
		<?php elseif ( is_page() ) : ?>
			<?php
			$ancestors = get_post_ancestors( get_the_ID() );
			if ( $ancestors ) {
				$ancestors = array_reverse( $ancestors );
				foreach ( $ancestors as $ancestor_id ) {
					?>
					<a href="<?php echo esc_url( get_permalink( $ancestor_id ) ); ?>"><?php echo esc_html( get_the_title( $ancestor_id ) ); ?></a>
					<span class="breadcrumbs__sep" aria-hidden="true">/</span>
					<?php
				}
			}
			?>
			<span aria-current="page"><?php echo esc_html( get_the_title() ); ?></span>
		<?php elseif ( is_singular() ) : ?>
			<span aria-current="page"><?php echo esc_html( get_the_title() ); ?></span>
		<?php elseif ( is_archive() ) : ?>
			<span aria-current="page"><?php echo esc_html( get_the_archive_title() ); ?></span>
		<?php elseif ( is_search() ) : ?>
			<span aria-current="page">Результаты поиска</span>
		<?php else : ?>
			<span aria-current="page">Страница</span>
		<?php endif; ?>
	</nav>
	<?php
}

/**
 * Навигация «предыдущий / следующий урок».
 *
 * @param array $context Контекст урока.
 * @return void
 */
function edu_html_css_lesson_navigation( $context ) {
	$prev_num = $context['lesson_num'] - 1;
	$next_num = $context['lesson_num'] + 1;
	$prev     = $prev_num >= 1 ? edu_html_css_get_lesson( $context['course'], $prev_num ) : null;
	$next     = $next_num <= $context['lesson_count'] ? edu_html_css_get_lesson( $context['course'], $next_num ) : null;
	?>
	<nav class="lesson-nav" aria-label="Навигация по урокам">
		<?php if ( $prev ) : ?>
			<a class="lesson-nav__item lesson-nav__item--prev" href="<?php echo esc_url( edu_html_css_get_lesson_url( $context['course'], $prev_num ) ); ?>">
				<span class="lesson-nav__label">← Предыдущий урок</span>
				<span class="lesson-nav__title"><?php echo esc_html( $prev['title'] ); ?></span>
			</a>
		<?php else : ?>
			<span class="lesson-nav__spacer" aria-hidden="true"></span>
		<?php endif; ?>

		<?php if ( $next ) : ?>
			<a class="lesson-nav__item lesson-nav__item--next" href="<?php echo esc_url( edu_html_css_get_lesson_url( $context['course'], $next_num ) ); ?>">
				<span class="lesson-nav__label">Следующий урок →</span>
				<span class="lesson-nav__title"><?php echo esc_html( $next['title'] ); ?></span>
			</a>
		<?php endif; ?>
	</nav>
	<?php
}

/**
 * Встроенные SVG-иконки.
 *
 * @param string $name Имя иконки.
 * @return string
 */
function edu_html_css_icon( $name ) {
	$icons = array(
		'book'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
		'code'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
		'check'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
		'database' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
		'arrow'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
		'layers'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
		'menu'     => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'close'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'graduation' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Меню по умолчанию, если меню ещё не назначено.
 *
 * @return void
 */
function edu_html_css_default_menu() {
	?>
	<ul class="site-nav__list">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a></li>
		<li><a href="<?php echo esc_url( edu_html_css_get_course_url( 'html' ) ); ?>">Курс HTML</a></li>
		<li><a href="<?php echo esc_url( edu_html_css_get_course_url( 'css' ) ); ?>">Курс CSS</a></li>
		<li><a href="<?php echo esc_url( edu_html_css_get_help_url() ); ?>">Справка</a></li>
		<?php echo edu_html_css_get_auth_menu_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</ul>
	<?php
}

/**
 * Уведомление администратора, если плагин тренажёра не активирован.
 *
 * @return void
 */
function edu_html_css_plugin_notice() {
	if ( ! current_user_can( 'manage_options' ) || shortcode_exists( 'edu_tutor' ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p><strong>Учебный портал:</strong> для проверки знаний активируйте плагин <em>Edu Tutor System</em> в разделе «Плагины».</p></div>';
}
add_action( 'admin_notices', 'edu_html_css_plugin_notice' );

/**
 * При активации темы создаём структуру портала.
 */
add_action( 'after_switch_theme', 'edu_html_css_ensure_content' );

/**
 * Досоздаём контент при обновлении темы или если он был удалён.
 *
 * @return void
 */
function edu_html_css_maybe_ensure_content() {
	if ( ! is_admin() || wp_doing_ajax() ) {
		return;
	}

	if ( get_option( 'edu_html_css_content_version' ) !== EDU_HTML_CSS_CONTENT_VERSION ) {
		edu_html_css_ensure_content();
	}
}
add_action( 'admin_init', 'edu_html_css_maybe_ensure_content' );
