<?php
/**
 * Страница 404.
 *
 * @package edu-html-css
 */

get_header();
?>

<div class="container page-layout">
	<div class="page-card not-found">
		<p class="eyebrow">Ошибка 404</p>
		<h1 class="page-header__title">Страница не найдена</h1>
		<p class="not-found__text">Запрошенная страница не существует или была перемещена. Вернитесь на главную страницу или выберите учебный курс.</p>
		<div class="not-found__actions">
			<a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a>
			<a class="button button--secondary" href="<?php echo esc_url( edu_html_css_get_course_url( 'html' ) ); ?>">Курс HTML</a>
			<a class="button button--secondary" href="<?php echo esc_url( edu_html_css_get_course_url( 'css' ) ); ?>">Курс CSS</a>
		</div>
	</div>
</div>

<?php
get_footer();
